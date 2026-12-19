<?php
if (session_status() === PHP_SESSION_NONE) { session_start();}
require_once "../connection.php";

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
| Admin can view any verified donation.
| Volunteer can view only their own verified donation.
*/

$isAdmin = (
    isset($_SESSION["admin_id"]) ||
    isset($_SESSION["admin_logged_in"]) ||
    (
        isset($_SESSION["role"]) &&
        strtolower((string) $_SESSION["role"]) === "admin"
    )
);

$isVolunteer = isset($_SESSION["volunteer_id"]);

if (!$isAdmin && !$isVolunteer) {
    header("Location: login");
    exit;
}

/*
|--------------------------------------------------------------------------
| GET DONATION ID
|--------------------------------------------------------------------------
*/

$donationId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$donationId || $donationId <= 0) {
    http_response_code(400);
    exit("Invalid receipt reference.");
}

/*
|--------------------------------------------------------------------------
| FETCH VERIFIED DONATION
|--------------------------------------------------------------------------
*/

if ($isAdmin) {

    $stmt = $conn->prepare("
        SELECT *
        FROM donations
        WHERE id = ?
          AND payment_status IN ('Verified', 'Approved')
        LIMIT 1
    ");

    $stmt->execute([$donationId]);

} else {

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
}

$donation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$donation) {
    http_response_code(404);
    exit("Receipt not available. Payment may be pending verification.");
}

/*
|--------------------------------------------------------------------------
| ESCAPE OUTPUT
|--------------------------------------------------------------------------
*/

function e($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

/*
|--------------------------------------------------------------------------
| RECEIPT DETAILS
|--------------------------------------------------------------------------
*/

$receiptNo = "SUWF-DON-" . str_pad(
    (string) $donation["id"],
    6,
    "0",
    STR_PAD_LEFT
);

$donationDate = !empty($donation["created_at"])
    ? date("d F Y", strtotime($donation["created_at"]))
    : "N/A";

$donationAmount = number_format(
    (float) $donation["amount"],
    2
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

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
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

        .receipt-shell {
            max-width: 850px;
            margin: 30px auto;
            padding: 0 15px;
        }

        .receipt-paper {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(15, 23, 42, .08);
        }

        /* HEADER */

        .receipt-header {
            padding: 30px 38px;
            background: linear-gradient(135deg, #064e3b, #047857);
            color: #fff;
        }

        .brand-mark {
            width: 75px;
            height: 75px;
            background: #fff;
            border-radius: 10px;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .receipt-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .foundation-title {
            font-size: 21px;
            font-weight: 800;
            line-height: 1.4;
            margin-bottom: 5px;
        }

        .foundation-subtitle {
            font-size: 12px;
            opacity: .85;
        }

        .receipt-badge {
            display: inline-block;
            margin-top: 12px;
            background: #fff;
            color: #047857;
            border-radius: 5px;
            padding: 7px 12px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* BODY */

        .receipt-body {
            padding: 32px 38px;
        }

        .receipt-label {
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 6px;
        }

        .receipt-value {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        .section-heading {
            font-size: 12px;
            font-weight: 800;
            color: #065f46;
            text-transform: uppercase;
            letter-spacing: .07em;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }

        /* AMOUNT */

        .amount-panel {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 22px;
        }

        .amount-value {
            color: #047857;
            font-size: 32px;
            font-weight: 800;
        }

        .amount-currency {
            color: #64748b;
            font-size: 11px;
            margin-top: 4px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 30px;
            padding: 8px 12px;
            background: #dcfce7;
            color: #166534;
            font-size: 11px;
            font-weight: 800;
        }

        /* FUND PANEL */

        .fund-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px;
        }

        .fund-value {
            color: #047857;
            font-size: 14px;
            font-weight: 700;
        }

        /* THANK YOU */

        .thank-you-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 20px;
            text-align: center;
        }

        .thank-you-title {
            color: #047857;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .thank-you-text {
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* FOOTER */

        .receipt-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 22px 38px;
        }

        .footer-foundation {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
        }

        .footer-note {
            font-size: 11px;
            color: #64748b;
            line-height: 1.7;
        }

        /* ACTIONS */

        .receipt-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .receipt-actions .btn {
            font-size: 13px;
        }

        /* MOBILE */

        @media (max-width: 576px) {

            .receipt-shell {
                margin: 15px auto;
            }

            .receipt-header {
                padding: 22px 18px;
            }

            .receipt-body {
                padding: 22px 18px;
            }

            .receipt-footer {
                padding: 20px 18px;
            }

            .brand-mark {
                width: 58px;
                height: 58px;
            }

            .foundation-title {
                font-size: 16px;
            }

            .foundation-subtitle {
                font-size: 10px;
            }

            .amount-value {
                font-size: 27px;
            }

            .receipt-actions {
                flex-wrap: wrap;
            }

            .receipt-actions .btn {
                flex: 1;
            }
        }

        /* PRINT */

        @media print {

            @page {
                size: A4;
                margin: 12mm;
            }

            body {
                background: #fff !important;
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
            .thank-you-box,
            .fund-panel {
                break-inside: avoid;
            }
        }

    </style>

</head>

<body>

<div class="receipt-shell">

    <!-- ACTION BUTTONS -->

    <div class="receipt-actions no-print">

        <?php if ($isAdmin): ?>

            <a
                href="donations"
                class="btn btn-outline-secondary"
            >
                <i class="bi bi-arrow-left me-2"></i>
                All Donations
            </a>

        <?php else: ?>

            

        <?php endif; ?>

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

                <div class="brand-mark">

                    <img
                        src="../img/logo.png"
                        alt="Sundarban Ummah Welfare Foundation Logo"
                        class="receipt-logo"
                    >

                </div>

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


        <!-- RECEIPT BODY -->

        <div class="receipt-body">

            <!-- RECEIPT NUMBER / DATE -->

            <div class="row g-3 align-items-start mb-4">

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


            <!-- AMOUNT -->

            <div class="amount-panel mb-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <div>

                        <div class="receipt-label">
                            Total Donation Amount
                        </div>

                        <div class="amount-value">
                            Rs. <?= e($donationAmount) ?>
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


            <!-- DONATION FUND -->

            <div class="fund-panel mb-4">

                <div class="receipt-label">
                    Donation Fund
                </div>

                <div class="fund-value">
                    <?= e($donation["donation_for"]) ?>
                </div>

            </div>


            <!-- DONOR INFORMATION -->

            <h2 class="section-heading">

                <i class="bi bi-person-circle me-2"></i>

                Donor Information

            </h2>

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <div class="receipt-label">
                        Donor Name
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["donor_name"]) ?>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="receipt-label">
                        Volunteer ID
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["volunteer_id"]) ?>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="receipt-label">
                        Phone Number
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["donor_phone"]) ?>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="receipt-label">
                        Email Address
                    </div>

                    <div class="receipt-value">
                        <?= !empty($donation["donor_email"])
                            ? e($donation["donor_email"])
                            : "Not Provided"
                        ?>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="receipt-label">
                        Donor Type
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["donor_type"]) ?>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="receipt-label">
                        Donor Address
                    </div>

                    <div class="receipt-value">

                        <?= !empty($donation["donor_address"])
                            ? nl2br(e($donation["donor_address"]))
                            : "Not Provided"
                        ?>

                    </div>

                </div>

                <?php if (($donation["donor_type"] ?? "") === "Organization"): ?>

                    <div class="col-md-6">

                        <div class="receipt-label">
                            Organization Name
                        </div>

                        <div class="receipt-value">
                            <?= !empty($donation["organization_name"])
                                ? e($donation["organization_name"])
                                : "Not Provided"
                            ?>
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="receipt-label">
                            Organization Address
                        </div>

                        <div class="receipt-value">

                            <?= !empty($donation["organization_address"])
                                ? nl2br(e($donation["organization_address"]))
                                : "Not Provided"
                            ?>

                        </div>

                    </div>

                <?php endif; ?>

            </div>


            <!-- PAYMENT INFORMATION -->

            <h2 class="section-heading">

                <i class="bi bi-credit-card me-2"></i>

                Payment Information

            </h2>

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <div class="receipt-label">
                        UTR / Transaction Number
                    </div>

                    <div class="receipt-value">
                        <?= e($donation["transaction_id"]) ?>
                    </div>

                </div>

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


            <!-- THANK YOU -->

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


        <!-- FOOTER -->

        <div class="receipt-footer text-center">

            <p class="footer-foundation mb-2">
                Sundarban Ummah Welfare Foundation
            </p>

            <p class="footer-note mb-0">
                This is a computer-generated donation receipt.
                No signature is required.
            </p>

            <p class="footer-note mt-2 mb-0">
                Receipt Reference: <?= e($receiptNo) ?>
            </p>

        </div>

    </div>

</div>

</body>
</html>
