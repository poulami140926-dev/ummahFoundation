<?php
require_once "connection.php";

header("Content-Type: application/json; charset=UTF-8");

$phone = trim($_GET["user_id"] ?? "");

if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
    http_response_code(400);
    echo json_encode([
        "registered" => false,
        "message" => "A valid 10-digit mobile number is required."
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT name, email
        FROM volunteer_applications
        WHERE mobile = ?
        LIMIT 1
    ");
    $stmt->execute([$phone]);
    $volunteer = $stmt->fetch(PDO::FETCH_ASSOC);

    $response = ["registered" => (bool) $volunteer];
    if ($volunteer) {
        $response["name"] = $volunteer["name"];
        $response["email"] = $volunteer["email"];
    }

    echo json_encode($response);
} catch (PDOException $exception) {
    error_log("Donor phone lookup failed: " . $exception->getMessage());
    http_response_code(500);
    echo json_encode([
        "registered" => false,
        "message" => "Unable to check this phone number."
    ]);
}
