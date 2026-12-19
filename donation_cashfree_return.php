<?php
session_start();
require_once "connection.php";
require_once "cashfree_gateway.php";

function renderCashfreeReturnMessage(string $message, string $orderId = ""): void
{
    $retryUrl = $orderId !== ""
        ? "donation_cashfree_return?order_id=" . rawurlencode($orderId)
        : "donation-details";
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Donation Payment Status | Sundarban Ummah Welfare Foundation</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <main class="container py-5">
            <div class="card shadow-sm mx-auto text-center" style="max-width: 520px;">
                <div class="card-body p-5">
                    <h1 class="h3 text-warning">Payment not confirmed</h1>
                    <p class="text-secondary mt-3"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
                    <a href="<?= htmlspecialchars($retryUrl, ENT_QUOTES, "UTF-8") ?>" class="btn btn-success mt-3">
                        <?= $orderId !== "" ? "Check payment again" : "Return to donations" ?>
                    </a>
                    <a href="donation-details" class="btn btn-link d-block mt-2">Make another donation</a>
                </div>
            </div>
        </main>
    </body>
    </html>
    <?php
}

$orderId = trim($_GET["order_id"] ?? "");
if (!preg_match('/^don_[a-f0-9]{32}$/', $orderId)) {
    http_response_code(400);
    renderCashfreeReturnMessage("The payment reference is invalid.");
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT id, amount, payment_status
        FROM donations
        WHERE transaction_id = ?
        LIMIT 1
    ");
    $stmt->execute([$orderId]);
    $donation = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$donation) {
        http_response_code(404);
        renderCashfreeReturnMessage("We could not find this donation. Please contact the foundation.", $orderId);
        exit;
    }

    if (in_array($donation["payment_status"], ["Verified", "Approved"], true)) {
        $_SESSION["donation_success_id"] = $donation["id"];
        header("Location: donation_success.php");
        exit;
    }

    $cashfreeOrder = cashfreeApiRequest("GET", "/orders/" . rawurlencode($orderId));
    $expectedAmount = number_format((float) $donation["amount"], 2, ".", "");
    $receivedAmount = number_format((float) ($cashfreeOrder["order_amount"] ?? 0), 2, ".", "");
    $paymentVerified = ($cashfreeOrder["order_status"] ?? "") === "PAID"
        && ($cashfreeOrder["order_currency"] ?? "") === "INR"
        && $receivedAmount === $expectedAmount;

    if (!$paymentVerified) {
        renderCashfreeReturnMessage(
            "Cashfree has not confirmed this payment yet. If you have just paid, wait briefly and check again.",
            $orderId
        );
        exit;
    }

    $update = $conn->prepare("
        UPDATE donations
        SET payment_status = 'Verified'
        WHERE transaction_id = ?
          AND payment_status = 'Pending'
    ");
    $update->execute([$orderId]);

    $stmt->execute([$orderId]);
    $donation = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$donation || !in_array($donation["payment_status"], ["Verified", "Approved"], true)) {
        throw new RuntimeException("The confirmed donation could not be updated.");
    }

    $_SESSION["donation_success_id"] = $donation["id"];
    header("Location: donation_success.php");
    exit;
} catch (Throwable $exception) {
    error_log("Cashfree return verification failed: " . $exception->getMessage());
    http_response_code(503);
    renderCashfreeReturnMessage(
        "We could not verify the payment right now. Please check again shortly or contact the foundation.",
        $orderId
    );
}
