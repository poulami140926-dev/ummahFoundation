<?php
if (session_status() === PHP_SESSION_NONE) {session_start();
}

require_once '../connection.php';

// ==========================================
// REDIRECT WITH MESSAGE
// ==========================================

function redirectEditBlog($message, $type = 'danger')
{
    $_SESSION['blog_message'] = $message;
    $_SESSION['blog_message_type'] = $type;

    header('Location: blogs');
    exit;
}


// ==========================================
// GENERATE SLUG
// ==========================================

function generateEditSlug($title)
{
    $slug = strtolower(trim($title));

    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

    $slug = preg_replace('/-+/', '-', $slug);

    return trim($slug, '-');
}


// ==========================================
// REQUEST VALIDATION
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectEditBlog('Invalid request.');
}


// ==========================================
// CSRF VALIDATION
// ==========================================

$sessionToken = $_SESSION['csrf_token'] ?? '';

$formToken = $_POST['csrf_token'] ?? '';

if (
    empty($sessionToken) ||
    empty($formToken) ||
    !hash_equals($sessionToken, $formToken)
) {
    redirectEditBlog('Invalid CSRF token. Please try again.');
}


// ==========================================
// VALIDATE BLOG ID
// ==========================================

$blogId = filter_input(
    INPUT_POST,
    'blog_id',
    FILTER_VALIDATE_INT
);

if (!$blogId || $blogId <= 0) {
    redirectEditBlog('Invalid blog ID.');
}


// ==========================================
// GET FORM DATA
// ==========================================

$title = trim($_POST['title'] ?? '');

$description = trim($_POST['description'] ?? '');


// ==========================================
// VALIDATE TITLE
// ==========================================

if ($title === '') {
    redirectEditBlog('Blog title is required.');
}

if (mb_strlen($title) > 255) {
    redirectEditBlog('Blog title cannot exceed 255 characters.');
}


// ==========================================
// VALIDATE DESCRIPTION
// ==========================================

if ($description === '') {
    redirectEditBlog('Blog description is required.');
}


// ==========================================
// UPLOAD CONFIGURATION
// ==========================================

$uploadDirectory = __DIR__ . '/uploads/blogs/';

$newImageName = null;

$newImagePath = null;

$oldImageName = null;


try {

    // ======================================
    // FETCH EXISTING BLOG
    // ======================================

    $checkStmt = $conn->prepare("
        SELECT id, image
        FROM blogs
        WHERE id = :id
    ");

    $checkStmt->execute([
        ':id' => $blogId
    ]);

    $existingBlog = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$existingBlog) {
        redirectEditBlog('Blog not found.');
    }

    $oldImageName = $existingBlog['image'];


    // ======================================
    // PROCESS NEW IMAGE IF SELECTED
    // ======================================

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            redirectEditBlog('Image upload failed.');
        }

        // Validate image size
        $fileSize = $_FILES['image']['size'];

        if ($fileSize <= 0 || $fileSize > 5 * 1024 * 1024) {
            redirectEditBlog('Image must not exceed 5 MB.');
        }

        $tmpName = $_FILES['image']['tmp_name'];

        if (!is_uploaded_file($tmpName)) {
            throw new Exception('Invalid uploaded image.');
        }

        // Validate MIME type
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($fileInfo === false) {
            throw new Exception('Unable to validate image.');
        }

        $mimeType = finfo_file($fileInfo, $tmpName);

        finfo_close($fileInfo);

        if (!array_key_exists($mimeType, $allowedTypes)) {
            redirectEditBlog('Only JPG, PNG, and WEBP images are allowed.');
        }

        // Validate actual image
        if (getimagesize($tmpName) === false) {
            redirectEditBlog('Uploaded file is not a valid image.');
        }

        // Create upload directory
        if (!is_dir($uploadDirectory)) {

            if (!mkdir($uploadDirectory, 0755, true)) {
                throw new Exception('Unable to create upload directory.');
            }

        }

        if (!is_writable($uploadDirectory)) {
            throw new Exception('Upload directory is not writable.');
        }

        // Generate image name
        $extension = $allowedTypes[$mimeType];

        $newImageName = bin2hex(random_bytes(16)) . '.' . $extension;

        $newImagePath = $uploadDirectory . $newImageName;

        // Move uploaded image
        if (!move_uploaded_file($tmpName, $newImagePath)) {
            throw new Exception('Failed to upload new image.');
        }

    }


    // ======================================
    // GENERATE UNIQUE SLUG
    // ======================================

    $baseSlug = generateEditSlug($title);

    if ($baseSlug === '') {
        $baseSlug = 'blog';
    }

    $slug = $baseSlug;

    $counter = 1;

    $slugStmt = $conn->prepare("
        SELECT COUNT(*)
        FROM blogs
        WHERE slug = :slug
        AND id != :id
    ");

    while (true) {

        $slugStmt->execute([
            ':slug' => $slug,
            ':id'   => $blogId
        ]);

        $slugExists = (int) $slugStmt->fetchColumn();

        if ($slugExists === 0) {
            break;
        }

        $slug = $baseSlug . '-' . $counter;

        $counter++;
    }


    // ======================================
    // UPDATE BLOG
    // ======================================

    if ($newImageName !== null) {

        $updateSql = "
            UPDATE blogs
            SET
                title = :title,
                slug = :slug,
                image = :image,
                description = :description
            WHERE id = :id
        ";

    } else {

        $updateSql = "
            UPDATE blogs
            SET
                title = :title,
                slug = :slug,
                description = :description
            WHERE id = :id
        ";

    }

    $updateStmt = $conn->prepare($updateSql);

    $updateData = [
        ':title'       => $title,
        ':slug'        => $slug,
        ':description' => $description,
        ':id'           => $blogId
    ];

    if ($newImageName !== null) {
        $updateData[':image'] = $newImageName;
    }

    $updateStmt->execute($updateData);


    // ======================================
    // DELETE OLD IMAGE AFTER UPDATE
    // ======================================

    if (
        $newImageName !== null &&
        !empty($oldImageName)
    ) {

        $oldImagePath = $uploadDirectory . $oldImageName;

        if (is_file($oldImagePath)) {
            unlink($oldImagePath);
        }

    }


    // ======================================
    // SUCCESS
    // ======================================

    redirectEditBlog(
        'Blog updated successfully!',
        'success'
    );


} catch (PDOException $e) {

    error_log('Blog update database error: ' . $e->getMessage());

    // Remove new image if database update failed
    if (
        $newImagePath !== null &&
        is_file($newImagePath)
    ) {
        unlink($newImagePath);
    }

    redirectEditBlog(
        'Database error. Unable to update blog.'
    );


} catch (Throwable $e) {

    error_log('Blog update error: ' . $e->getMessage());

    // Remove new image if an error occurred
    if (
        $newImagePath !== null &&
        is_file($newImagePath)
    ) {
        unlink($newImagePath);
    }

    redirectEditBlog(
        'An unexpected error occurred while updating the blog.'
    );

}
