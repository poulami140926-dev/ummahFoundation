<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==========================================
// DATABASE CONNECTION
// ==========================================

require_once '../connection.php';

// ==========================================
// CONFIGURATION
// ==========================================

$uploadDirectory = __DIR__ . '/uploads/blogs/';

$imagePath = null;
$imageName = null;


// ==========================================
// REDIRECT WITH FLASH MESSAGE
// ==========================================

function redirectWithMessage($message, $type = 'danger')
{
    $_SESSION['blog_message'] = $message;
    $_SESSION['blog_message_type'] = $type;

    header('Location: add-blog');
    exit;
}


// ==========================================
// GENERATE SLUG
// ==========================================

function generateSlug($title)
{
    $slug = strtolower(trim($title));

    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

    $slug = preg_replace('/-+/', '-', $slug);

    return trim($slug, '-');
}


// ==========================================
// REQUEST VALIDATION
// ==========================================

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: add-blog');
    exit;

}

// Validate submit button
if (!isset($_POST['add_blog'])) {

    header('Location: add-blog');
    exit;

}


// ==========================================
// DATABASE CONNECTION VALIDATION
// ==========================================

if (!isset($conn) || !$conn instanceof PDO) {

    error_log('Blog action error: PDO connection is unavailable.');

    redirectWithMessage(
        'Database connection failed. Please try again.'
    );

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

    redirectWithMessage(
        'Invalid CSRF token. Please refresh the page and try again.'
    );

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

    redirectWithMessage('Blog title is required.');

}

if (mb_strlen($title) > 255) {

    redirectWithMessage(
        'Blog title cannot exceed 255 characters.'
    );

}


// ==========================================
// VALIDATE DESCRIPTION
// ==========================================

if ($description === '') {

    redirectWithMessage('Blog description is required.');

}


// ==========================================
// VALIDATE IMAGE UPLOAD
// ==========================================

if (!isset($_FILES['image'])) {

    redirectWithMessage('Please select a blog image.');

}

if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {

    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE =>
            'Image exceeds the server upload limit.',

        UPLOAD_ERR_FORM_SIZE =>
            'Image exceeds the allowed upload size.',

        UPLOAD_ERR_PARTIAL =>
            'Image was only partially uploaded.',

        UPLOAD_ERR_NO_FILE =>
            'Please select a blog image.',

        UPLOAD_ERR_NO_TMP_DIR =>
            'Server temporary upload directory is missing.',

        UPLOAD_ERR_CANT_WRITE =>
            'Server could not write the uploaded image.',

        UPLOAD_ERR_EXTENSION =>
            'Image upload was stopped by a server extension.'
    ];

    $errorMessage = $uploadErrors[$_FILES['image']['error']]
        ?? 'Image upload failed.';

    redirectWithMessage($errorMessage);

}


// ==========================================
// CHECK IMAGE SIZE
// ==========================================

$fileSize = $_FILES['image']['size'];

if ($fileSize <= 0 || $fileSize > 5 * 1024 * 1024) {

    redirectWithMessage(
        'Image size must be greater than 0 and not exceed 5 MB.'
    );

}


// ==========================================
// PROCESS BLOG
// ==========================================

try {

    // --------------------------------------
    // VALIDATE IMAGE MIME TYPE
    // --------------------------------------

    $tmpName = $_FILES['image']['tmp_name'];

    if (!is_uploaded_file($tmpName)) {

        throw new Exception('Invalid uploaded image.');

    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);

    if ($fileInfo === false) {

        throw new Exception(
            'Unable to validate image file type.'
        );

    }

    $mimeType = finfo_file($fileInfo, $tmpName);

    finfo_close($fileInfo);

    if (!array_key_exists($mimeType, $allowedTypes)) {

        throw new Exception(
            'Only JPG, PNG, and WEBP images are allowed.'
        );

    }


    // --------------------------------------
    // VALIDATE IMAGE CONTENT
    // --------------------------------------

    if (getimagesize($tmpName) === false) {

        throw new Exception(
            'Uploaded file is not a valid image.'
        );

    }


    // --------------------------------------
    // CREATE UPLOAD DIRECTORY
    // --------------------------------------

    if (!is_dir($uploadDirectory)) {

        if (!mkdir($uploadDirectory, 0755, true)) {

            throw new Exception(
                'Unable to create blog upload directory.'
            );

        }

    }

    if (!is_writable($uploadDirectory)) {

        throw new Exception(
            'Blog upload directory is not writable.'
        );

    }


    // --------------------------------------
    // GENERATE IMAGE NAME
    // --------------------------------------

    $extension = $allowedTypes[$mimeType];

    $imageName = bin2hex(random_bytes(16)) . '.' . $extension;

    $imagePath = $uploadDirectory . $imageName;


    // --------------------------------------
    // UPLOAD IMAGE
    // --------------------------------------

    if (!move_uploaded_file($tmpName, $imagePath)) {

        throw new Exception(
            'Failed to upload blog image.'
        );

    }


    // --------------------------------------
    // GENERATE UNIQUE SLUG
    // --------------------------------------

    $baseSlug = generateSlug($title);

    if ($baseSlug === '') {

        $baseSlug = 'blog';

    }

    $slug = $baseSlug;

    $counter = 1;

    $slugStmt = $conn->prepare(
        "SELECT COUNT(*) FROM blogs WHERE slug = :slug"
    );

    while (true) {

        $slugStmt->execute([
            ':slug' => $slug
        ]);

        $slugExists = (int) $slugStmt->fetchColumn();

        if ($slugExists === 0) {

            break;

        }

        $slug = $baseSlug . '-' . $counter;

        $counter++;

    }


    // --------------------------------------
    // INSERT BLOG INTO DATABASE
    // --------------------------------------

    $insertSql = "
        INSERT INTO blogs
        (
            title,
            slug,
            image,
            description
        )
        VALUES
        (
            :title,
            :slug,
            :image,
            :description
        )
    ";

    $insertStmt = $conn->prepare($insertSql);

    $insertStmt->execute([

        ':title'       => $title,

        ':slug'        => $slug,

        ':image'       => $imageName,

        ':description' => $description

    ]);


    // --------------------------------------
    // SUCCESS
    // --------------------------------------

    $_SESSION['blog_message'] =
        'Blog added successfully!';

    $_SESSION['blog_message_type'] =
        'success';

    header('Location: add-blog');

    exit;


} catch (PDOException $e) {

    // --------------------------------------
    // DATABASE ERROR
    // --------------------------------------

    error_log(
        'Blog database error: ' . $e->getMessage()
    );

    // Remove uploaded image
    if (
        $imagePath !== null &&
        file_exists($imagePath)
    ) {

        unlink($imagePath);

    }

    redirectWithMessage(
        'Database error. Please check the blogs table and try again.'
    );


} catch (Throwable $e) {

    // --------------------------------------
    // GENERAL ERROR
    // --------------------------------------

    error_log(
        'Blog action error: ' . $e->getMessage()
    );

    // Remove uploaded image
    if (
        $imagePath !== null &&
        file_exists($imagePath)
    ) {

        unlink($imagePath);

    }

    redirectWithMessage(
        $e->getMessage()
    );

}
