<?php
session_start();
require_once "connection.php";

// Only allow POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login");
    exit;
}

// Get login credentials
$loginId = trim($_POST["login_id"] ?? "");
$password = $_POST["password"] ?? "";

// Validate fields
if (empty($loginId) || empty($password)) {

    $_SESSION["login_error"] = "Please enter Volunteer ID / Phone Number and password.";

    header("Location: login");
    exit;
}

// Find volunteer using Volunteer ID OR registered mobile number
$stmt = $conn->prepare("
    SELECT
        *
    FROM volunteer_applications
    WHERE volunteer_id = ?
       OR mobile = ?
    LIMIT 1
");

$stmt->execute([
    $loginId,
    $loginId
]);

$volunteer = $stmt->fetch(PDO::FETCH_ASSOC);

// Check volunteer and password
if ($password != $volunteer["password"])
{

    $_SESSION["login_error"] = "Invalid Volunteer ID / Phone Number or password.";

    header("Location: login");
    exit;
}

// Regenerate session ID
session_regenerate_id(true);

// Store login information
$_SESSION["volunteer_id"] = $volunteer["volunteer_id"];
$_SESSION["volunteer_db_id"] = $volunteer["id"];
$_SESSION["volunteer_name"] = $volunteer["name"];
$_SESSION["volunteer_status"] = $volunteer["status"];

// Redirect to My Donations
header("Location: my-donations");
exit;

?>
