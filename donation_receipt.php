<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["volunteer_id"])) {
    header("Location: login");
    exit;
}

require_once "connection.php";

// GET RECEIPT ID
$donationId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$donationId || $donationId <= 0) {
    http_response_code(400);
    exit("Invalid receipt reference.");
}

// FETCH VERIFIED DONATION BELONGING TO LOGGED-IN VOLUNTEER
$stmt = $conn->prepare("
    SELECT *
    FROM donations
    WHERE id = ?
      AND volunteer_id = ?
      AND payment_status IN ('Verified', 'Approved')
    LIMIT 1
");

$stmt->execute([
    $donationId,
    $_SESSION["volunteer_id"]
]);

$donation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$donation) {
    http_response_code(404);
    exit("Receipt not available. Payment may be pending verification.");
}

// ESCAPE OUTPUT
function e($value): string
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// RECEIPT DETAILS
$receiptNo = "SUWF-DON-" . str_pad(
    (string)$donation["id"],
    6,
    "0",
    STR_PAD_LEFT
);

$donationDate = date(
    "d F Y",
    strtotime($donation["created_at"])
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Donation Receipt <?= e($receiptNo) ?> |
        Sundarban Ummah Welfare Foundation
    </title>

    <!-- BOOTSTRAP -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- BOOTSTRAP ICONS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* RECEIPT WRAPPER */

        .receipt-shell {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 15px;
        }

        /* RECEIPT PAPER */

        .receipt-paper {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.08);
        }

        /* HEADER */

        .receipt-header {
            padding: 34px 42px;
            background: linear-gradient(135deg, #064e3b, #047857);
            color: #ffffff;
        }

        .brand-mark {
            height: 75px;
            background: #ffffff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            flex-shrink: 0;
        }

        .receipt-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .foundation-title {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.4;
            margin-bottom: 5px;
        }

        .foundation-subtitle {
            font-size: 13px;
            opacity: 0.85;
        }

        .receipt-badge {
            display: inline-block;
            margin-top: 15px;
            background: #ffffff;
            color: #047857;
            border-radius: 5px;
            padding: 8px 14px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* BODY */

        .receipt-body {
            padding: 36px 42px;
        }

        .receipt-label {
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 7px;
        }

        .receipt-value {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        /* SECTION HEADING */

        .section-heading {
            font-size: 13px;
            font-weight: 800;
            color: #065f46;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 11px;
            margin-bottom: 22px;
        }

        /* AMOUNT PANEL */

        .amount-panel {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 24px;
        }

        .amount-value {
            color: #047857;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .amount-currency {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
        }

        /* VERIFIED STATUS */

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 30px;
            padding: 9px 14px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            font-weight: 800;
        }

        /* THANK YOU */

        .thank-you-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 22px;
            text-align: center;
        }

        .thank-you-title {
            color: #047857;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .thank-you-text {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* FOOTER */

        .receipt-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 24px 42px;
        }

        .footer-foundation {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
        }

        .footer-note {
            font-size: 12px;
            color: #64748b;
            line-height: 1.7;
        }

        /* ACTION BUTTONS */

        .receipt-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        /* MOBILE RESPONSIVE */

        @media (max-width: 576px) {

            .receipt-shell {
                margin: 18px auto;
            }

            .receipt-header {
                padding: 24px 20px;
            }

            .receipt-body {
                padding: 25px 20px;
            }

            .receipt-footer {
                padding: 22px 20px;
            }

            .brand-mark {
                width: 60px;
                height: 60px;
            }

            .foundation-title {
                font-size: 17px;
            }

            .foundation-subtitle {
                font-size: 11px;
            }

            .amount-value {
                font-size: 28px;
            }

            .receipt-actions {
                flex-wrap: wrap;
            }

            .receipt-actions .btn {
                flex: 1;
            }
        }

        /* PRINT DESIGN */

        @media print {

            @page {
                size: A4;
                margin: 12mm;
            }

            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .receipt-shell {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }

            .receipt-paper {
                border: 1px solid #d1d5db;
                border-radius: 0;
                box-shadow: none;
            }

            .no-print {
                display: none !important;
            }

            .receipt-header {
                padding: 25px;
            }

            .receipt-body {
                padding: 25px;
            }

            .receipt-footer {
                padding: 20px 25px;
            }

            .amount-panel,
            .thank-you-box {
                break-inside: avoid;
            }

        }

    </style>

</head>

<body>

<div class="receipt-shell">

    <!-- RECEIPT ACTIONS -->

    <div class="receipt-actions no-print">

        <a
            href="my-donations"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left me-2"></i>
            My Donations
        </a>

        <button
            type="button"
            onclick="window.print()"
            class="btn btn-success"
        >
            <i class="bi bi-printer me-2"></i>
            Print / Save PDF
        </button>

    </div>


    <!-- RECEIPT PAPER -->

    <div class="receipt-paper">


        <!-- HEADER -->

        <div class="receipt-header">

            <div class="d-flex align-items-center gap-3">

                <!-- FOUNDATION LOGO -->

                <div class="brand-mark">

                    <img
                        src="img/logo.png"
                        alt="Sundarban Ummah Welfare Foundation Logo"
                        class="receipt-logo"
                    >

                </div>


                <!-- FOUNDATION DETAILS -->

                <div>

                    <h1 class="foundation-title">
                        Sundarban Ummah Welfare Foundation
                    </h1>

                    <p class="foundation-subtitle mb-0">
                        Serving humanity with compassion and care
                    </p>

                    <span class="receipt-badge">
                        OFFICIAL DONATION RECEIPT
                    </span>

                </div>

            </div>

        </div>


        <!-- RECEIPT CONTENT -->

        <div class="receipt-body">


            <!-- RECEIPT NUMBER AND DATE -->

            <div class="row g-4 align-items-start mb-4">

                <div class="col-sm-7">

                    <div class="receipt-label">
                        Receipt Number
                    </div>

                    <div class="receipt-value">
                        <?= e($receiptNo) ?>
                    </div>

                </div>

                <div class="col-sm-5 text-sm-end">

                    <div class="receipt-label">
                        Donation Date
                    </div>

                    <div class="receipt-value">
                        <?= e($donationDate) ?>
                    </div>

                </div>

            </div>


            <!-- DONATION AMOUNT -->

            <div class="amount-panel mb-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <div>

                        <div class="receipt-label">
                            Total Donation Amount
                        </div>

                        <div class="amount-value">
                            Rs. <?= number_format(
                                (float)$donation["amount"],
                                2
                            ) ?>
                        </div>

                        

                    </div>

                    <div>

                        <span class="status-pill">

                            <i class="bi bi-check-circle-fill"></i>

                            Payment Verified

                        </span>

                    </div>

                </div>

            </div>


            <!-- DONOR INFORMATION -->

            <h2 class="section-heading">
                <i class="bi bi-person-circle me-2"></i>
                Donor Information
            </h2>

            <div class="row g-4 mb-4">


                <!-- DONOR NAME -->

                <div class="col-md-6">

                    <div class="receipt-label">
                        Donor Name
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["donor_name"]) ?>
                    </div>

                </div>


                <!-- VOLUNTEER ID -->

                <div class="col-md-6">

                    <div class="receipt-label">
                        Volunteer ID
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["volunteer_id"]) ?>
                    </div>

                </div>


                <!-- PHONE -->

                <div class="col-md-6">

                    <div class="receipt-label">
                        Phone Number
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["donor_phone"]) ?>
                    </div>

                </div>


                <!-- EMAIL -->

                <div class="col-md-6">

                    <div class="receipt-label">
                        Email Address
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["donor_email"]) ?>
                    </div>

                </div>


                <!-- DONOR TYPE -->

                <div class="col-md-6">

                    <div class="receipt-label">
                        Donation Type
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["donor_type"]) ?>
                    </div>

                </div>


                <!-- DONOR ADDRESS -->

                <div class="col-md-6">

                    <div class="receipt-label">
                        Donor Address
                    </div>

                    <div class="receipt-value">

                        <?php if (!empty($donation["donor_address"])): ?>

                            <?= nl2br(e($donation["donor_address"])) ?>

                        <?php else: ?>

                            Not Provided

                        <?php endif; ?>

                    </div>

                </div>


                <!-- ORGANIZATION DETAILS -->

                <?php if (($donation["donor_type"] ?? "") === "Organization"): ?>


                    <div class="col-md-6">

                        <div class="receipt-label">
                            Organization Name
                        </div>

                        <div class="receipt-value">
                            <?= e($donation["organization_name"]) ?>
                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="receipt-label">
                            Organization Address
                        </div>

                        <div class="receipt-value">
                            <?= nl2br(e($donation["organization_address"])) ?>
                        </div>

                    </div>


                <?php endif; ?>


            </div>


            <!-- PAYMENT INFORMATION -->

            <h2 class="section-heading">

                <i class="bi bi-credit-card me-2"></i>

                Payment Information

            </h2>

            <div class="row g-4 mb-4">


                <!-- TRANSACTION ID -->

                <div class="col-md-6">

                    <div class="receipt-label">
                        UTR / Transaction Number
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["transaction_id"]) ?>
                    </div>

                </div>


                <!-- PAYMENT STATUS -->

                <div class="col-md-6">

                    <div class="receipt-label">
                        Payment Status
                    </div>

                    <div class="receipt-value text-success">

                        <i class="bi bi-patch-check-fill me-1"></i>

                        Verified

                    </div>

                </div>


            </div>


            <!-- THANK YOU MESSAGE -->

            <div class="thank-you-box mt-4">

                <div class="thank-you-title">

                    <i class="bi bi-heart-fill me-2"></i>

                    Thank You for Your Generous Contribution!

                </div>

                <p class="thank-you-text">

                    Your support helps Sundarban Ummah Welfare Foundation
                    continue its humanitarian activities. We sincerely
                    appreciate your kindness and generosity.

                </p>

            </div>


        </div>


        <!-- RECEIPT FOOTER -->

        <div class="receipt-footer text-center">

            <p class="footer-foundation mb-2">

                Sundarban Ummah Welfare Foundation

            </p>

            <p class="footer-note mb-0">

                This is a computer-generated donation receipt.
                No signature is required.

            </p>

            <p class="footer-note mt-2 mb-0">

                Receipt Reference:
                <?= e($receiptNo) ?>

            </p>

        </div>


    </div>

</div>


</body>
</html>
