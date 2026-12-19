<?php
include "resources/header.php";
if (!isset($_SESSION["volunteer_id"])) {
    echo '<script>
        window.location.href = "login";
    </script>';
    exit;
}

$volunteerId = $_SESSION["volunteer_id"];

// FETCH DONATIONS FOR LOGGED-IN VOLUNTEER
$stmt = $conn->prepare("
    SELECT
        id,
        donor_name,
        donor_type,
        organization_name,
        amount,
        transaction_id,
        payment_status,
        created_at
    FROM donations
    WHERE volunteer_id = ?
    ORDER BY created_at DESC
");

$stmt->execute([$volunteerId]);

$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

?>

<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">My Donations</h2>

            <p class="text-secondary mb-0">
                View your donation history and payment receipts.
            </p>
        </div>

        <a href="donate" class="btn btn-success mt-3 mt-md-0">
            <i class="bi bi-heart-fill me-2"></i>
            Make a Donation
        </a>

    </div>


    <!-- DONATION TABLE -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Sl. No.</th>
                            <th>Donor Name</th>
                            <th>Donate As</th>
                            <th>Amount</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Payment Status</th>
                            <th>Receipt</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (!empty($donations)): ?>

                        <?php foreach ($donations as $index => $donation): ?>

                            <?php

                            $status = strtolower(
                                trim($donation["payment_status"])
                            );

                            if ($status === "verified" || $status === "approved") {

                                $badgeClass = "bg-success";
                                $statusText = "Approved";

                            } elseif ($status === "rejected") {

                                $badgeClass = "bg-danger";
                                $statusText = "Rejected";

                            } else {

                                $badgeClass = "bg-warning text-dark";
                                $statusText = "Pending";

                            }

                            ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        <?= e($donation["donor_name"]) ?>
                                    </div>

                                    <?php if ($donation["donor_type"] === "Organization"): ?>

                                        <small class="text-secondary">
                                            <?= e($donation["organization_name"]) ?>
                                        </small>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= e($donation["donor_type"]) ?>
                                </td>

                                <td class="fw-semibold text-success">
                                    Rs. <?= number_format(
                                        (float) $donation["amount"],
                                        2
                                    ) ?>
                                </td>

                                <td>
                                    <small>
                                        <?= e($donation["transaction_id"]) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= date(
                                        "d M Y",
                                        strtotime($donation["created_at"])
                                    ) ?>
                                </td>

                                <td>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= e($statusText) ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if (
                                        $status === "verified" ||
                                        $status === "approved"
                                    ): ?>

                                        <a
                                            href="donation_receipt?id=<?= urlencode($donation["id"]) ?>"
                                            class="btn btn-sm btn-outline-success"
                                        >
                                            <i class="bi bi-receipt me-1"></i>
                                            View Receipt
                                        </a>

                                    <?php else: ?>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            disabled
                                        >
                                            Not Available
                                        </button>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="8" class="text-center py-5">

                                <i
                                    class="bi bi-heart"
                                    style="font-size: 40px; color: #198754;"
                                ></i>

                                <h5 class="mt-3">
                                    No Donations Found
                                </h5>

                                <p class="text-secondary">
                                    You haven't made any donations yet.
                                </p>

                                <a href="donation-details" class="btn btn-success">
                                    Donate Now
                                </a>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include "resources/footer.php"; ?>
