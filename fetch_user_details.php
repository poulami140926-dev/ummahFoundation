<?php
require_once "connection.php";

header("Content-Type: application/json; charset=UTF-8");

$userId = trim($_GET["user_id"] ?? "");

if (empty($userId)) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Volunteer ID or phone number is required."
    ]);

    exit;
}

try {

    $stmt = $conn->prepare("
        SELECT
            volunteer_id,
            name,
            mobile,
            email,
            address
        FROM volunteer_applications
        WHERE volunteer_id = ?
           OR mobile = ?
        LIMIT 1
    ");

    $stmt->execute([
        $userId,
        $userId
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Account not found."
        ]);

        exit;
    }

    echo json_encode([
        "success" => true,
        "user_id" => $user["volunteer_id"],
        "name" => $user["name"],
        "phone" => $user["mobile"],
        "email" => $user["email"],
        "address" => $user["address"]
    ]);

    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database error. Please try again."
    ]);

    exit;
}
