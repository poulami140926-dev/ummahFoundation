<?php
require_once "connection.php";
require_once "cashfree_gateway.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit;
}

$rawBody = file_get_contents("php://input");
$signature = $_SERVER["HTTP_X_WEBHOOK_SIGNATURE"] ?? "";
$timestamp = $_SERVER["HTTP_X_WEBHOOK_TIMESTAMP"] ?? "";

try {
    $config = cashfreeConfiguration();
    $expectedSignature = base64_encode(
        hash_hmac("sha256", $timestamp . $rawBody, $config["secret_key"], true)
    );

    if (
        $timestamp === "" ||
        $signature === "" ||
        !hash_equals($expectedSignature, $signature)
    ) {
        http_response_code(401);
        exit;
    }

    $event = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
    if (
        ($event["type"] ?? "") !== "PAYMENT_SUCCESS_WEBHOOK" ||
        ($event["data"]["payment"]["payment_status"] ?? "") !== "SUCCESS"
    ) {
        http_response_code(200);
        exit;
    }

    $order = $event["data"]["order"] ?? [];
    $orderId = $order["order_id"] ?? "";
    $orderAmount = number_format((float) ($order["order_amount"] ?? 0), 2, ".", "");
    $orderCurrency = $order["order_currency"] ?? "";

    if (!is_string($orderId) || !preg_match('/^don_[a-f0-9]{32}$/', $orderId)) {
        http_response_code(400);
        exit;
    }

    $stmt = $conn->prepare("
        SELECT amount, payment_status
        FROM donations
        WHERE transaction_id = ?
        LIMIT 1
    ");
    $stmt->execute([$orderId]);
    $donation = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$donation) {
        http_response_code(404);
        exit;
    }

    if (
        $orderCurrency !== "INR" ||
        $orderAmount !== number_format((float) $donation["amount"], 2, ".", "")
    ) {
        error_log("Cashfree webhook amount mismatch for order " . $orderId . ".");
        http_response_code(400);
        exit;
    }

    if ($donation["payment_status"] === "Pending") {
        $update = $conn->prepare("
            UPDATE donations
            SET payment_status = 'Verified'
            WHERE transaction_id = ?
              AND payment_status = 'Pending'
        ");
        $update->execute([$orderId]);
    }

    http_response_code(200);
    echo "OK";
} catch (Throwable $exception) {
    error_log("Cashfree webhook processing failed: " . $exception->getMessage());
    http_response_code(500);
}
