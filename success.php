<?php
session_start();

if (!isset($_SESSION["volunteer_success_id"])) {
    header("Location: volunteer-application.php");
    exit;
}

$volunteerId = $_SESSION["volunteer_success_id"];

unset($_SESSION["volunteer_success_id"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Application Successful | Sundarban Ummah Welfare Foundation</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    />

    <style>
        body {
            background: #f1f8f4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: #dcfce7;
            color: #15803d;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 20px;
        }

        .volunteer-id {
            background: #f0fdf4;
            border: 1px dashed #16a34a;
            padding: 18px;
            border-radius: 12px;
            font-size: 22px;
            font-weight: 700;
            color: #166534;
            margin: 25px 0;
        }

        .login-btn {
            background: #15803d;
            color: #ffffff;
            border: none;
            padding: 13px 30px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .login-btn:hover {
            background: #166534;
            color: #ffffff;
        }
    </style>

</head>

<body>

    <div class="success-card">

        <div class="success-icon">
            <i class="bi bi-check-lg"></i>
        </div>

        <h2 class="fw-bold text-success">
            Application Submitted!
        </h2>

        <p class="text-secondary mt-3">
            Thank you for joining Sundarban Ummah Welfare Foundation.
            Your volunteer application has been submitted successfully.
        </p>

        <div class="volunteer-id">

            <small class="d-block text-secondary mb-2">
                Your Volunteer ID
            </small>

            <?= htmlspecialchars($volunteerId, ENT_QUOTES, 'UTF-8') ?>

        </div>

        <p class="small text-secondary">
            Please save your Volunteer ID for future login.
            Your application is currently pending approval.
        </p>

        <a href="login" class="login-btn mt-3">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Login Now
        </a>

        <div class="mt-4">

            <a href="index.php" class="text-decoration-none text-secondary small">
                Back to Home
            </a>

        </div>

    </div>

</body>

</html>
