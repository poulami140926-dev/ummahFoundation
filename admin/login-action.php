<?php
session_start();
require_once '../connection.php';

// Only POST requests are allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login');
    exit;
}

// CSRF validation
if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    $_SESSION['login_error'] = 'Invalid security token. Please try again.';
    header('Location: login');
    exit;
}

// Get form values
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate input
if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $password === ''
) {
    $_SESSION['login_error'] = 'Please enter valid email and password.';
    header('Location: login');
    exit;
}

try {

    // Find admin by email
    $stmt = $conn->prepare("
        SELECT id, name, email, password, status
        FROM admins
        WHERE email = ?
        LIMIT 1
    ");

    $stmt->execute([$email]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // MD5 password verification
    if (
        !$admin ||
        md5($password) !== $admin['password'] ||
        $admin['status'] !== 'active'
    ) {

        $_SESSION['login_error'] = 'Invalid email or password.';

        header('Location: login');
        exit;

    }

    // Regenerate session ID
    session_regenerate_id(true);

    // Create admin session
    $_SESSION['admin_id'] = $admin['id'];

    $_SESSION['admin_name'] = $admin['name'];

    $_SESSION['admin_email'] = $admin['email'];

    // Clear login error
    unset($_SESSION['login_error']);

    // Redirect to dashboard
    header('Location: index');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    $_SESSION['login_error'] = 'Something went wrong. Please try again.';

    header('Location: login');
    exit;

}
