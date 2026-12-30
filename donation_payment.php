<?php
session_start();
require_once "connection.php";
require_once "cashfree_gateway.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: donation-details");
    exit;
}

$donationFunds = [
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

$donationFor = trim($_POST["donation_for"] ?? "");
$donationUrl = "donation-details";
if (in_array($donationFor, $donationFunds, true)) {
    $donationUrl .= "?donation_for=" . rawurlencode($donationFor);
}

$failDonation = function (string $message) use ($donationUrl): void {
    $_SESSION["donation_error"] = $message;
    header("Location: " . $donationUrl);
    exit;
};

$submittedToken = $_POST["csrf_token"] ?? "";
$sessionToken = $_SESSION["donation_csrf_token"] ?? "";
if (
    !is_string($submittedToken) ||
    !is_string($sessionToken) ||
    $sessionToken === "" ||
    !hash_equals($sessionToken, $submittedToken)
) {
    $failDonation("Your session expired. Please try submitting your donation again.");
}

$phone = trim($_POST["phone"] ?? "");
$donorName = trim($_POST["name"] ?? "");
$donorEmail = trim($_POST["email"] ?? "");
$donorAddress = trim($_POST["address"] ?? "");
$donorType = trim($_POST["donor_type"] ?? "");
$amountInput = trim((string) ($_POST["amount"] ?? ""));
 $idNoInput = trim($_POST["id_no"] ?? "");
 $idNo = null;
 if ($idNoInput !== "") {
     $normalizedIdNo = strtoupper(preg_replace('/[\s-]+/', '', $idNoInput));
     if (
         !preg_match('/^[0-9]{12}$/', $normalizedIdNo) &&
         !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $normalizedIdNo)
     ) {
         $failDonation("Please enter a valid 12-digit Aadhaar number or PAN number.");
     }
     $idNo = $normalizedIdNo;
 }

if (
    !preg_match('/^[6-9][0-9]{9}$/', $phone) ||
    !in_array($donorType, ["Individual", "Organization"], true) ||
    !preg_match('/^\d+(?:\.\d{1,2})?$/', $amountInput) ||
    !in_array($donationFor, $donationFunds, true)
) {
    $failDonation("Please check your donation details and try again.");
}

$amount = (float) $amountInput;
if ($amount < 1) {
    $failDonation("The minimum online donation amount is Rs. 1.");
}

$organizationName = null;
$organizationAddress = null;
if ($donorType === "Organization") {
    $organizationName = trim($_POST["organization_name"] ?? "");
    $organizationAddress = trim($_POST["organization_address"] ?? "");
    if ($organizationName === "" || $organizationAddress === "") {
        $failDonation("Organization name and address are required.");
    }
}

$newAccountPassword = null;
try {
    $stmt = $conn->prepare("
        SELECT volunteer_id, name, email, address
        FROM volunteer_applications
        WHERE mobile = ?
        LIMIT 1
    ");
    $stmt->execute([$phone]);
    $volunteer = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($volunteer) {
        $donorName = trim((string) $volunteer["name"]);
        $donorEmail = trim((string) $volunteer["email"]);
    }

    if (strlen($donorName) < 3 || !filter_var($donorEmail, FILTER_VALIDATE_EMAIL)) {
        $failDonation("Please provide a valid name and email address.");
    }

    if (!$volunteer) {
        if ($donorAddress === "") {
            $failDonation("Address is required to create a donor account.");
        }

        $emailCheck = $conn->prepare("
            SELECT id
            FROM volunteer_applications
            WHERE email = ?
            LIMIT 1
        ");
        $emailCheck->execute([$donorEmail]);
        if ($emailCheck->fetch(PDO::FETCH_ASSOC)) {
            $failDonation("This email is already registered. Please use the phone number on that account.");
        }

        do {
            $volunteerId = "SUWF" . date("Y") . random_int(100000, 999999);
            $checkId = $conn->prepare("
                SELECT id
                FROM volunteer_applications
                WHERE volunteer_id = ?
                LIMIT 1
            ");
            $checkId->execute([$volunteerId]);
        } while ($checkId->fetch(PDO::FETCH_ASSOC));

        $newAccountPassword = substr($phone, -6);
        $register = $conn->prepare("
            INSERT INTO volunteer_applications
                (volunteer_id, name, mobile, email, address, reason, password)
            VALUES
                (?, ?, ?, ?, ?, ?, ?)
        ");
        $register->execute([
            $volunteerId,
            $donorName,
            $phone,
            $donorEmail,
            $donorAddress,
            "Registered through online donation",
            $newAccountPassword,
        ]);
        $volunteer = [
            "volunteer_id" => $volunteerId,
            "address" => $donorAddress,
        ];

        $_SESSION["donation_success"] =
            "Account created successfully. Your temporary password is " .
            $newAccountPassword .
            ". Please save it and complete your donation.";
    }

    $config = cashfreeConfiguration();
    $orderId = "don_" . bin2hex(random_bytes(16));
    $formattedAmount = number_format($amount, 2, ".", "");
    $customerId = "vol_" . substr(hash("sha256", (string) $volunteer["volunteer_id"]), 0, 32);

    $cashfreeOrder = cashfreeApiRequest("POST", "/orders", [
        "order_id" => $orderId,
        "order_amount" => (float) $formattedAmount,
        "order_currency" => "INR",
        "customer_details" => [
            "customer_id" => $customerId,
            "customer_name" => substr($donorName, 0, 100),
            "customer_email" => $donorEmail,
            "customer_phone" => $phone,
        ],
        "order_meta" => [
            "return_url" => $config["site_url"] . "/donation_cashfree_return?order_id={order_id}",
            "notify_url" => $config["site_url"] . "/cashfree_webhook",
        ],
    ]);

    $paymentSessionId = $cashfreeOrder["payment_session_id"] ?? "";
    if (!is_string($paymentSessionId) || $paymentSessionId === "") {
        throw new RuntimeException("Cashfree did not return a payment session.");
    }

    $insert = $conn->prepare("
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
    $insert->execute([
        $volunteer["volunteer_id"],
        $donorName,
        $phone,
        $donorEmail,
        $idNo,
        $volunteer["address"] ?: $donorAddress,
        $donorType,
        $organizationName,
        $organizationAddress,
        $formattedAmount,
        $donationFor,
        $orderId,
    ]);

    if ($newAccountPassword !== null) {
        $donationId = $conn->lastInsertId();
        $_SESSION["donation_account_passwords"][$donationId] = $newAccountPassword;
    }

    unset($_SESSION["donation_success"]);
    $encodedSessionId = json_encode($paymentSessionId, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    $encodedMode = json_encode($config["environment"], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
} catch (Throwable $exception) {
    error_log("Cashfree donation initialization failed: " . $exception->getMessage());
    $failDonation("We could not start your payment. Please try again or contact the foundation.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Donation Payment | Sundarban Ummah Welfare Foundation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="card shadow-sm mx-auto text-center" style="max-width: 520px;">
            <div class="card-body p-4">
                <h1 class="h3 text-success mb-3">Continue to secure payment</h1>
                <p class="text-secondary">
                    Donation of <strong>Rs. <?= htmlspecialchars($formattedAmount, ENT_QUOTES, "UTF-8") ?></strong>
                    for <?= htmlspecialchars($donationFor, ENT_QUOTES, "UTF-8") ?>.
                </p>
                <?php if ($newAccountPassword !== null): ?>
                    <div class="alert alert-success text-start" role="alert">
                        Your donor account was created successfully. Your temporary password is
                        <strong><?= htmlspecialchars($newAccountPassword, ENT_QUOTES, "UTF-8") ?></strong>.
                        Save it, then complete your donation below.
                    </div>
                <?php endif; ?>
                <p id="checkoutStatus" class="text-secondary">Connecting to Cashfree checkout…</p>
                <button type="button" class="btn btn-success w-100" id="payNowButton">
                    Pay securely with Cashfree
                </button>
                <a class="btn btn-link mt-2" href="donation-details">Cancel and return</a>
            </div>
        </div>
    </main>
    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
    <script>
        const paymentSessionId = <?= $encodedSessionId ?>;
        const cashfreeMode = <?= $encodedMode ?>;
        const checkoutStatus = document.getElementById("checkoutStatus");
        const payNowButton = document.getElementById("payNowButton");
        let checkoutStarted = false;

        async function startCheckout() {
            if (checkoutStarted) return;
            checkoutStarted = true;
            payNowButton.disabled = true;
            checkoutStatus.textContent = "Opening Cashfree secure checkout…";

            try {
                const cashfree = await window.Cashfree({ mode: cashfreeMode });
                const result = await cashfree.checkout({
                    paymentSessionId,
                    redirectTarget: "_self"
                });

                if (result && result.error) {
                    throw new Error(result.error.message || "Checkout could not be opened.");
                }
            } catch (error) {
                checkoutStarted = false;
                payNowButton.disabled = false;
                checkoutStatus.textContent =
                    "Checkout could not be opened. Please try again or contact the foundation.";
            }
        }

        payNowButton.addEventListener("click", startCheckout);
        startCheckout();
    </script>
</body>
</html>
