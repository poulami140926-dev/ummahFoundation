<?php
session_start();
require_once "connection.php";
// print_r($_SESSION);
// exit;
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index");
    exit;
}

// CHECK SESSION DONATION DATA
if (
    !isset($_SESSION["donation_data"]) ||
    !is_array($_SESSION["donation_data"])
) {
    header("Location: index");
    exit;
}

$donation = $_SESSION["donation_data"];

$transactionId = trim($_POST["transaction_id"] ?? "");
 $idNoInput = trim($_POST["id_no"] ?? "");
 $idNo = null;
 if ($idNoInput !== "") {
    $normalizedIdNo = strtoupper(preg_replace('/[\s-]+/', '', $idNoInput));
    if (
        !preg_match('/^[0-9]{12}$/', $normalizedIdNo) &&
        !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $normalizedIdNo)
    ) {
        die("Please enter a valid 12-digit Aadhaar number or PAN number.");
    }
    $idNo = $normalizedIdNo;
 }

if ($transactionId === "") {
    die("UTR / Transaction number is required.");
}

if (strlen($transactionId) > 150) {
    die("Invalid transaction number.");
}

// VALIDATE DONATION FOR
$donationFor = trim($donation["donation_for"] ?? "");

 
$allowedFunds = [
    "Masjid Complex & Islamic Center Fund",
    "Education Fund",
    "Emergency Relief Fund",
    "Zakat Fund",
    "Sadaqah Jariyah Fund",
    "General Fund",
    "Iftar Fund",
    "Self-Reliance Fund",
    "Medical & Healthcare Fund",
    "Qurbani for All"
];
if (!in_array($donationFor, $allowedFunds, true)) {
    die("Invalid donation fund selected.");
}

try {

    // CHECK DUPLICATE TRANSACTION
    $check = $conn->prepare("
        SELECT id
        FROM donations
        WHERE transaction_id = ?
        LIMIT 1
    ");

    $check->execute([$transactionId]);

    if ($check->fetch(PDO::FETCH_ASSOC)) {
        die("This transaction number has already been submitted.");
    }

    // INSERT DONATION
    $stmt = $conn->prepare("
        INSERT INTO donations (
            volunteer_id,
            donor_name,
            donor_phone,
            donor_email,
            donor_id_no,
            donor_address,
            donor_type,
            organization_name,
            organization_address,
            amount,
            donation_for,
            transaction_id,
            payment_status,
            created_at
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW()
        )
    ");

    $stmt->execute([
        $donation["volunteer_id"],
        $donation["name"],
        $donation["phone"],
        $donation["email"] ?? null,
        $idNo,
        $donation["address"] ?? null,
        $donation["donor_type"],
        $donation["organization_name"] ?? null,
        $donation["organization_address"] ?? null,
        $donation["amount"],
        $donationFor,
        $transactionId
    ]);

    // GET INSERTED DONATION ID
    $donationId = $conn->lastInsertId();

    // CLEAR SESSION AFTER SUCCESSFUL INSERT
    unset($_SESSION["donation_data"]);

    $_SESSION["donation_success_id"] = $donationId;

    // REDIRECT TO SUCCESS PAGE
    header("Location: donation_success.php");
    exit;

} catch (PDOException $e) {

    error_log("Donation Error: " . $e->getMessage());

    die("Unable to submit donation details. Please try again.");
}