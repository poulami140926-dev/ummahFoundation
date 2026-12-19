<?php
session_start();
if (!isset($_SESSION["donation_success_id"])) {
    header("Location: relief-donation");
    exit;
}

$donationId = $_SESSION["donation_success_id"];

unset($_SESSION["donation_success_id"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Donation Payment Successful | Sundarban Ummah Welfare Foundation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm mx-auto text-center"
         style="max-width: 500px;">

        <div class="card-body p-5">

            <div class="text-success mb-3">
                <i class="bi bi-check-circle-fill"
                   style="font-size: 60px;"></i>
            </div>

            <h2 class="text-success">Donation Payment Successful!</h2>

            <p class="text-secondary mt-3">
                Thank you for supporting Sundarban Ummah Welfare Foundation.
            </p>

            <p>
                Cashfree has confirmed your payment.
            </p>

            <p class="fw-bold">
                Donation Reference: #<?= htmlspecialchars($donationId) ?>
            </p>

            <p class="text-success">
                Payment Status: Confirmed
            </p>

            <a href="index" class="btn btn-success mt-3">
                Back to Home
            </a>

        </div>

    </div>

</div>

</body>
</html>
