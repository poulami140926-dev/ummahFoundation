<?php
include('resources/header.php');

/*
|--------------------------------------------------------------------------
| Approve Donation
|--------------------------------------------------------------------------
*/
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['approve_donation'])
) {
    $donationId = (int) ($_POST['donation_id'] ?? 0);

    if ($donationId > 0) {
        try {
            $approveStmt = $conn->prepare("
                UPDATE donations
                SET payment_status = 'Verified'
                WHERE id = :id
                AND payment_status = 'Pending'
            ");

            $approveStmt->execute([':id' => $donationId]);

            $_SESSION['donation_message'] =
                $approveStmt->rowCount() > 0
                ? 'Donation successfully verified.'
                : 'Donation is already verified or not found.';

            $_SESSION['donation_message_type'] =
                $approveStmt->rowCount() > 0 ? 'success' : 'warning';
        } catch (PDOException $e) {
            error_log("Donation Approval Error: " . $e->getMessage());

            $_SESSION['donation_message'] = 'Failed to verify donation.';
            $_SESSION['donation_message_type'] = 'danger';
        }
    }

    header('Location: donations');
    exit;
}

/*
|--------------------------------------------------------------------------
| Pagination
|--------------------------------------------------------------------------
*/
$limit = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));

$countStmt = $conn->query("SELECT COUNT(*) FROM donations");
$totalDonations = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalDonations / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

/*
|--------------------------------------------------------------------------
| Fetch Donations
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT *
    FROM donations
    ORDER BY
        CASE
            WHEN payment_status = 'Pending' THEN 0
            WHEN payment_status = 'Verified' THEN 1
            WHEN payment_status = 'Rejected' THEN 2
            ELSE 3
        END,
        created_at DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $conn->prepare($sql);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);

function donationEscape($value)
{
    return htmlspecialchars(
        (string) ($value ?? 'N/A'),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<style>
    .donation-page {
        font-size: 13px;
    }

    .donation-page .page-title {
        font-size: 22px;
    }

    .donation-card {
        border-radius: 10px;
        overflow: hidden;
    }

    .donation-table {
        font-size: 12px;
        white-space: nowrap;
    }

    .donation-table th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .3px;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        padding: 9px 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .donation-table td {
        padding: 8px 10px;
        vertical-align: middle;
    }

    .donation-table tbody tr:hover {
        background: #f8fafc;
    }

    .donation-table .donor-name {
        font-weight: 600;
        color: #334155;
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .donation-table .fund-name {
        max-width: 160px;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #198754;
        font-weight: 600;
    }

    .donation-table .transaction-id {
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .donation-table .badge {
        font-size: 10px;
        padding: 5px 7px;
    }

    .donation-table .btn {
        font-size: 11px;
        padding: 4px 7px;
    }

    .donation-details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .detail-item {
        background: #f8fafc;
        padding: 10px;
        border-radius: 7px;
        overflow-wrap: anywhere;
    }

    .detail-item small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 3px;
    }

    .detail-item strong {
        font-size: 13px;
        color: #334155;
    }

    .donation-pagination .page-link {
        font-size: 12px;
        padding: 6px 10px;
    }

    @media (max-width: 576px) {
        .donation-page .page-title {
            font-size: 19px;
        }

        .donation-details-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="col-lg-10 col-md-9 donation-page">
    <div class="container-fluid py-3">

        <!-- PAGE HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h3 class="page-title fw-bold mb-1">
                    All Donations
                </h3>

                <small class="text-muted">
                    Manage and verify donation payments
                </small>
            </div>

            <span class="badge bg-warning text-dark px-3 py-2">
                Total: <?= number_format($totalDonations) ?>
            </span>

        </div>

        <!-- ALERT -->
        <?php if (!empty($_SESSION['donation_message'])): ?>

            <div class="alert alert-<?= donationEscape(
                                        $_SESSION['donation_message_type'] ?? 'info'
                                    ) ?> alert-dismissible fade show py-2 mb-3">

                <?= donationEscape($_SESSION['donation_message']) ?>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>

            </div>

            <?php
            unset(
                $_SESSION['donation_message'],
                $_SESSION['donation_message_type']
            );
            ?>

        <?php endif; ?>

        <!-- DONATION TABLE -->
        <div class="card donation-card border-0 shadow-sm">

            <div class="card-header bg-white py-2 px-3">
                <div class="d-flex justify-content-between align-items-center">

                    <span class="fw-bold">
                        <i class="bi bi-wallet2 text-success me-1"></i>
                        Donation Records
                    </span>

                    <small class="text-muted">
                        <?= $page ?> / <?= $totalPages ?>
                    </small>

                </div>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover mb-0 donation-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Donor</th>
                                <th>Volunteer ID</th>
                                <th>Donation Fund</th>
                                <th>Amount</th>
                                <th>Transaction ID</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($donations)): ?>

                                <?php foreach ($donations as $donation): ?>

                                    <?php
                                    $status = $donation['payment_status'] ?? 'Pending';

                                    $statusClass = match ($status) {
                                        'Pending' => 'bg-warning text-dark',
                                        'Verified' => 'bg-success',
                                        'Rejected' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };

                                    $modalId = 'donationModal' . (int) $donation['id'];
                                    ?>

                                    <tr>

                                        <!-- ID -->
                                        <td class="fw-bold text-success">
                                            #<?= (int) $donation['id'] ?>
                                        </td>

                                        <!-- DONOR -->
                                        <td>
                                            <div class="donor-name"
                                                title="<?= donationEscape($donation['donor_name']) ?>">
                                                <?= donationEscape($donation['donor_name']) ?>
                                            </div>

                                            <small class="text-muted">
                                                <?= donationEscape($donation['donor_phone']) ?>
                                            </small>

                                            <?php if (!empty(trim((string) ($donation['donor_id_no'] ?? '')))): ?>
                                                <small class="d-block text-muted">
                                                    ID: <?= donationEscape($donation['donor_id_no']) ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>

                                        <!-- VOLUNTEER -->
                                        <td class="fw-semibold">
                                            <?= donationEscape($donation['volunteer_id']) ?>
                                        </td>

                                        <!-- FUND -->
                                        <td>
                                            <div class="fund-name"
                                                title="<?= donationEscape($donation['donation_for']) ?>">
                                                <?= donationEscape($donation['donation_for']) ?>
                                            </div>
                                        </td>

                                        <!-- AMOUNT -->
                                        <td class="fw-bold text-success">
                                            ₹<?= number_format(
                                                    (float) $donation['amount'],
                                                    2
                                                ) ?>
                                        </td>

                                        <!-- TRANSACTION ID -->
                                        <td>
                                            <div class="transaction-id"
                                                title="<?= donationEscape($donation['transaction_id']) ?>">
                                                <?= donationEscape($donation['transaction_id']) ?>
                                            </div>
                                        </td>

                                        <!-- STATUS -->
                                        <td>
                                            <span class="badge <?= $statusClass ?>">
                                                <?= donationEscape($status) ?>
                                            </span>
                                        </td>

                                        <!-- DATE -->
                                        <td>
                                            <?php if (!empty($donation['created_at'])): ?>

                                                <div class="fw-semibold">
                                                    <?= date(
                                                        'd M Y',
                                                        strtotime($donation['created_at'])
                                                    ) ?>
                                                </div>

                                                <small class="text-muted">
                                                    <?= date(
                                                        'h:i A',
                                                        strtotime($donation['created_at'])
                                                    ) ?>
                                                </small>

                                            <?php else: ?>
                                                N/A
                                            <?php endif; ?>
                                        </td>

                                        <!-- ACTION -->

                                        <!-- ACTION -->
                                        <td class="text-center">

                                            <div class="d-flex gap-1 justify-content-center">

                                                <!-- VIEW DETAILS -->
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-primary btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#<?= $modalId ?>"
                                                    title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                <?php if ($status === 'Pending'): ?>

                                                    <!-- APPROVE BUTTON -->
                                                    <form
                                                        method="POST"
                                                        action="donations"
                                                        onsubmit="return confirm('Verify this donation?');">

                                                        <input
                                                            type="hidden"
                                                            name="donation_id"
                                                            value="<?= (int) $donation['id'] ?>">

                                                        <button
                                                            type="submit"
                                                            name="approve_donation"
                                                            value="1"
                                                            class="btn btn-success btn-sm"
                                                            title="Approve Donation">
                                                            <i class="bi bi-check-lg"></i>
                                                        </button>

                                                    </form>

                                                <?php elseif (in_array($status, ['Verified', 'Approved'], true)): ?>

                                                    <!-- INV / RECEIPT BUTTON -->
                                                    <a
                                                        href="donation-receipt?id=<?= (int) $donation['id'] ?>"
                                                        target="_blank"
                                                        class="btn btn-success btn-sm"
                                                        title="View Invoice / Receipt">
                                                        <i class="bi bi-receipt me-1"></i>
                                                        INV
                                                    </a>

                                                <?php elseif ($status === 'Rejected'): ?>

                                                    <span class="text-danger small fw-semibold">
                                                        <i class="bi bi-x-circle-fill"></i>
                                                        Rejected
                                                    </span>

                                                <?php endif; ?>

                                            </div>

                                        </td>


                                    </tr>

                                    <!-- DONATION DETAILS MODAL -->
                                    <div
                                        class="modal fade"
                                        id="<?= $modalId ?>"
                                        tabindex="-1"
                                        aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered modal-lg">

                                            <div class="modal-content border-0 shadow">

                                                <div class="modal-header py-2">

                                                    <div>
                                                        <h6 class="modal-title fw-bold">
                                                            Donation #<?= (int) $donation['id'] ?>
                                                        </h6>

                                                        <small class="text-muted">
                                                            Complete donation information
                                                        </small>
                                                    </div>

                                                    <button
                                                        type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>

                                                </div>

                                                <div class="modal-body p-3">

                                                    <div class="donation-details-grid">

                                                        <div class="detail-item">
                                                            <small>Volunteer ID</small>
                                                            <strong>
                                                                <?= donationEscape($donation['volunteer_id']) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Donor Name</small>
                                                            <strong>
                                                                <?= donationEscape($donation['donor_name']) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Phone</small>
                                                            <strong>
                                                                <?= donationEscape($donation['donor_phone']) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Email</small>
                                                            <strong>
                                                                <?= donationEscape($donation['donor_email']) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Aadhaar / PAN Number</small>
                                                            <strong>
                                                                <?= donationEscape($donation['donor_id_no'] ?? 'Not provided') ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Donor Type</small>
                                                            <strong>
                                                                <?= donationEscape($donation['donor_type']) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Donation Fund</small>
                                                            <strong class="text-success">
                                                                <?= donationEscape($donation['donation_for']) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Amount</small>
                                                            <strong class="text-success">
                                                                ₹<?= number_format(
                                                                        (float) $donation['amount'],
                                                                        2
                                                                    ) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Transaction ID</small>
                                                            <strong>
                                                                <?= donationEscape($donation['transaction_id']) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Payment Status</small>
                                                            <strong>
                                                                <span class="badge <?= $statusClass ?>">
                                                                    <?= donationEscape($status) ?>
                                                                </span>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Created At</small>
                                                            <strong>
                                                                <?= !empty($donation['created_at'])
                                                                    ? date(
                                                                        'd M Y, h:i A',
                                                                        strtotime($donation['created_at'])
                                                                    )
                                                                    : 'N/A'
                                                                ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Donor Address</small>
                                                            <strong>
                                                                <?= nl2br(donationEscape(
                                                                    $donation['donor_address'] ?? 'N/A'
                                                                )) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Organization Name</small>
                                                            <strong>
                                                                <?= donationEscape(
                                                                    $donation['organization_name'] ?? 'N/A'
                                                                ) ?>
                                                            </strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <small>Organization Address</small>
                                                            <strong>
                                                                <?= nl2br(donationEscape(
                                                                    $donation['organization_address'] ?? 'N/A'
                                                                )) ?>
                                                            </strong>
                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="modal-footer py-2">

                                                    <?php if ($status === 'Pending'): ?>

                                                        <form
                                                            method="POST"
                                                            action="donations"
                                                            onsubmit="return confirm('Verify this donation?');">

                                                            <input
                                                                type="hidden"
                                                                name="donation_id"
                                                                value="<?= (int) $donation['id'] ?>">

                                                            <button
                                                                type="submit"
                                                                name="approve_donation"
                                                                value="1"
                                                                class="btn btn-success btn-sm">
                                                                <i class="bi bi-check-circle me-1"></i>
                                                                Verify Donation
                                                            </button>

                                                        </form>

                                                    <?php endif; ?>

                                                    <button
                                                        type="button"
                                                        class="btn btn-secondary btn-sm"
                                                        data-bs-dismiss="modal">
                                                        Close
                                                    </button>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9" class="text-center py-4">

                                        <i class="bi bi-wallet2 fs-2 text-muted"></i>

                                        <div class="fw-semibold mt-2">
                                            No Donations Found
                                        </div>

                                        <small class="text-muted">
                                            Donation records will appear here.
                                        </small>

                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- COMPACT PAGINATION -->
        <?php if ($totalPages > 1): ?>

            <div class="d-flex justify-content-between align-items-center mt-3">

                <small class="text-muted">
                    Page <?= $page ?> of <?= $totalPages ?>
                </small>

                <nav class="donation-pagination">

                    <ul class="pagination pagination-sm mb-0">

                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a
                                class="page-link"
                                href="?page=<?= max(1, $page - 1) ?>">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>

                        <li class="page-item active">
                            <span class="page-link">
                                <?= $page ?>
                            </span>
                        </li>

                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                            <a
                                class="page-link"
                                href="?page=<?= min($totalPages, $page + 1) ?>">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>

                    </ul>

                </nav>

            </div>

        <?php endif; ?>

    </div>
</main>

<?php include('resources/footer.php'); ?>