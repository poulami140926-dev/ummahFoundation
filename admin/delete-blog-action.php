<?php
if (session_status() === PHP_SESSION_NONE) { session_start();
}
require_once '../connection.php';


// ==========================================
// REDIRECT WITH FLASH MESSAGE
// ==========================================

function redirectBlogDelete($message, $type = 'danger')
{
    $_SESSION['blog_message'] = $message;
    $_SESSION['blog_message_type'] = $type;

    header('Location: blogs');
    exit;
}


// ==========================================
// VALIDATE REQUEST METHOD
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    redirectBlogDelete('Invalid request method.');

}


// ==========================================
// VALIDATE CSRF TOKEN
// ==========================================

$sessionToken = $_SESSION['csrf_token'] ?? '';

$formToken = $_POST['csrf_token'] ?? '';

if (
    empty($sessionToken) ||
    empty($formToken) ||
    !hash_equals($sessionToken, $formToken)
) {

    redirectBlogDelete(
        'Invalid CSRF token. Please refresh and try again.'
    );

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

    redirectBlogDelete('Invalid blog ID.');

}


// ==========================================
// DATABASE CONNECTION VALIDATION
// ==========================================

if (!isset($conn) || !$conn instanceof PDO) {

    error_log('Blog delete error: PDO connection unavailable.');

    redirectBlogDelete('Database connection failed.');

}


// ==========================================
// DELETE BLOG
// ==========================================

try {

    // --------------------------------------
    // STEP 1: FETCH BLOG DETAILS
    // --------------------------------------

    $selectStmt = $conn->prepare("
        SELECT id, title, image
        FROM blogs
        WHERE id = :id
    ");

    $selectStmt->execute([
        ':id' => $blogId
    ]);

    $blog = $selectStmt->fetch(PDO::FETCH_ASSOC);


    // --------------------------------------
    // STEP 2: CHECK BLOG EXISTS
    // --------------------------------------

    if (!$blog) {

        redirectBlogDelete('Blog not found.');

    }


    // --------------------------------------
    // STEP 3: DELETE DATABASE RECORD
    // --------------------------------------

    $deleteStmt = $conn->prepare("
        DELETE FROM blogs
        WHERE id = :id
    ");

    $deleteStmt->execute([
        ':id' => $blogId
    ]);


    // --------------------------------------
    // STEP 4: DELETE BLOG IMAGE
    // --------------------------------------

    if (!empty($blog['image'])) {

        $uploadDirectory = __DIR__ . '/uploads/blogs/';

        $imagePath = $uploadDirectory . basename($blog['image']);

        if (is_file($imagePath)) {

            if (!unlink($imagePath)) {

                error_log(
                    'Unable to delete blog image: ' . $imagePath
                );

            }

        }

    }


    // --------------------------------------
    // STEP 5: SUCCESS MESSAGE
    // --------------------------------------

    redirectBlogDelete(
        'Blog "' . $blog['title'] . '" deleted successfully!',
        'success'
    );


} catch (PDOException $e) {

    // --------------------------------------
    // DATABASE ERROR
    // --------------------------------------

    error_log(
        'Blog delete database error: ' . $e->getMessage()
    );

    redirectBlogDelete(
        'Database error. Unable to delete blog.'
    );


} catch (Throwable $e) {

    // --------------------------------------
    // GENERAL ERROR
    // --------------------------------------

    error_log(
        'Blog delete error: ' . $e->getMessage()
    );

    redirectBlogDelete(
        'An unexpected error occurred.'
    );

}
