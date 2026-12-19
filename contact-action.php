<?php
if (session_status() === PHP_SESSION_NONE) {session_start();}

require_once 'connection.php';


// ==========================================
// REDIRECT WITH FLASH MESSAGE
// ==========================================

function redirectContact($message, $type = 'danger')
{
    $_SESSION['contact_message'] = $message;
    $_SESSION['contact_message_type'] = $type;

    header('Location: contact.php');
    exit;
}


// ==========================================
// VALIDATE REQUEST METHOD
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectContact('Invalid request.');
}


// ==========================================
// VALIDATE SUBMIT BUTTON
// ==========================================

if (!isset($_POST['submit_contact'])) {
    redirectContact('Please submit the contact form.');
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
    redirectContact(
        'Invalid security token. Please refresh the page and try again.'
    );
}


// ==========================================
// GET FORM DATA
// ==========================================

$fullName = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');


// ==========================================
// VALIDATE NAME
// ==========================================

if ($fullName === '') {
    redirectContact('Full name is required.');
}

if (mb_strlen($fullName) > 150) {
    redirectContact('Name cannot exceed 150 characters.');
}


// ==========================================
// VALIDATE PHONE
// ==========================================

if (
    $phone !== '' &&
    !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)
) {
    redirectContact('Please enter a valid phone number.');
}


// ==========================================
// VALIDATE EMAIL
// ==========================================

if ($email === '') {
    redirectContact('Email address is required.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectContact('Please enter a valid email address.');
}

if (mb_strlen($email) > 150) {
    redirectContact('Email address is too long.');
}


// ==========================================
// VALIDATE SUBJECT
// ==========================================

if (mb_strlen($subject) > 255) {
    redirectContact('Subject cannot exceed 255 characters.');
}


// ==========================================
// VALIDATE MESSAGE
// ==========================================

if ($message === '') {
    redirectContact('Your message is required.');
}


// ==========================================
// DATABASE INSERT
// ==========================================

try {

    if (!isset($conn) || !$conn instanceof PDO) {
        throw new Exception('Database connection unavailable.');
    }

    $sql = "
        INSERT INTO contact_messages
        (
            full_name,
            phone,
            email,
            subject,
            message
        )
        VALUES
        (
            :full_name,
            :phone,
            :email,
            :subject,
            :message
        )
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':full_name' => $fullName,
        ':phone'     => $phone !== '' ? $phone : null,
        ':email'     => $email,
        ':subject'   => $subject !== '' ? $subject : null,
        ':message'   => $message
    ]);


    // ======================================
    // SUCCESS
    // ======================================

    redirectContact(
        'Thank you for contacting us! Your message has been submitted successfully.',
        'success'
    );


} catch (PDOException $e) {

    error_log(
        'Contact form database error: ' . $e->getMessage()
    );

    redirectContact(
        'Unable to submit your message right now. Please try again later.'
    );


} catch (Throwable $e) {

    error_log(
        'Contact form error: ' . $e->getMessage()
    );

    redirectContact(
        'An unexpected error occurred. Please try again.'
    );

}
