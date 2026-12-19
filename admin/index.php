<?php
include 'resources/header.php';
// Helper
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Dashboard statistics
$totalDonations = (int) $conn->query("
    SELECT COUNT(*) FROM donations
")->fetchColumn();

$approvedDonations = (int) $conn->query("
    SELECT COUNT(*)
    FROM donations
    WHERE payment_status IN ('Verified', 'Approved')
")->fetchColumn();

$pendingDonations = (int) $conn->query("
    SELECT COUNT(*)
    FROM donations
    WHERE payment_status = 'Pending'
")->fetchColumn();

$totalBlogs = (int) $conn->query("
    SELECT COUNT(*) FROM blogs
")->fetchColumn();

$totalMessages = (int) $conn->query("
    SELECT COUNT(*) FROM contact_messages
")->fetchColumn();

$unreadMessages = (int) $conn->query("
    SELECT COUNT(*)
    FROM contact_messages
    WHERE status = 'Unread'
")->fetchColumn();

$totalVolunteers = (int) $conn->query("
    SELECT COUNT(*) FROM volunteer_applications
")->fetchColumn();

$approvedVolunteers = (int) $conn->query("
    SELECT COUNT(*)
    FROM volunteer_applications
    WHERE status = 'approved'
")->fetchColumn();

// Recent contact messages
$recentMessages = $conn->query("
    SELECT id, full_name, email, subject, status, created_at
    FROM contact_messages
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Recent donations
$recentDonations = $conn->query("
    SELECT id, volunteer_id, payment_status, created_at
    FROM donations
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);


?>
<main class="col-lg-10 col-md-9">
    <div class="container-fluid py-4">

        <!-- HEADER -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

            <div>
                <h3 class="fw-bold mb-1">Admin Dashboard</h3>

                <p class="text-muted mb-0">
                    Welcome to Sundarban Ummah Welfare Foundation administration.
                </p>
            </div>

            <div class="text-muted">
                <i class="bi bi-calendar3 me-2"></i>
                <?= date('d M Y') ?>
            </div>

        </div>

        <!-- STATISTICS -->
        <div class="row g-3 mb-4">

            <!-- Donations -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-2">Total Donations</p>

                                <h3 class="fw-bold mb-1">
                                    <?= $totalDonations ?>
                                </h3>

                                <small class="text-success">
                                    <?= $approvedDonations ?> verified
                                </small>
                            </div>

                            <div class="rounded-3 bg-success-subtle text-success p-3">
                                <i class="bi bi-cash-coin fs-3"></i>
                            </div>

                        </div>

                        <a href="donations"
                            class="small text-decoration-none d-inline-block mt-3">
                            View donations
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>
            </div>

            <!-- Pending Donations -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-2">Pending Donations</p>

                                <h3 class="fw-bold mb-1">
                                    <?= $pendingDonations ?>
                                </h3>

                                <small class="text-warning">
                                    Awaiting verification
                                </small>
                            </div>

                            <div class="rounded-3 bg-warning-subtle text-warning p-3">
                                <i class="bi bi-hourglass-split fs-3"></i>
                            </div>

                        </div>

                        <a href="donations"
                            class="small text-decoration-none d-inline-block mt-3">
                            Review donations
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>
            </div>

            <!-- Volunteers -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-2">Total Volunteers</p>

                                <h3 class="fw-bold mb-1">
                                    <?= $totalVolunteers ?>
                                </h3>

                                <small class="text-success">
                                    <?= $approvedVolunteers ?> approved
                                </small>
                            </div>

                            <div class="rounded-3 bg-primary-subtle text-primary p-3">
                                <i class="bi bi-people fs-3"></i>
                            </div>

                        </div>

                        <a href="volunteers"
                            class="small text-decoration-none d-inline-block mt-3">
                            View volunteers
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>
            </div>

            <!-- Contact Messages -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-2">Contact Messages</p>

                                <h3 class="fw-bold mb-1">
                                    <?= $totalMessages ?>
                                </h3>

                                <small class="text-danger">
                                    <?= $unreadMessages ?> unread
                                </small>
                            </div>

                            <div class="rounded-3 bg-danger-subtle text-danger p-3">
                                <i class="bi bi-envelope-paper fs-3"></i>
                            </div>

                        </div>

                        <a href="contact-messages"
                            class="small text-decoration-none d-inline-block mt-3">
                            View messages
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>
            </div>

        </div>

        <!-- QUICK ACTIONS -->
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-lightning-charge text-warning me-2"></i>
                    Quick Actions
                </h5>

                <div class="row g-3">

                    <div class="col-6 col-md-3">
                        <a href="donations"
                            class="btn btn-outline-success w-100 py-3">

                            <i class="bi bi-cash-coin fs-4 d-block mb-2"></i>

                            Manage Donations
                        </a>
                    </div>

                    <div class="col-6 col-md-3">
                        <a href="blogs"
                            class="btn btn-outline-primary w-100 py-3">

                            <i class="bi bi-journal-richtext fs-4 d-block mb-2"></i>

                            Manage Blogs
                        </a>
                    </div>

                    <div class="col-6 col-md-3">
                        <a href="contact-messages"
                            class="btn btn-outline-danger w-100 py-3">

                            <i class="bi bi-envelope-paper fs-4 d-block mb-2"></i>

                            Contact Messages
                        </a>
                    </div>

                    <div class="col-6 col-md-3">
                        <a href="volunteers"
                            class="btn btn-outline-dark w-100 py-3">

                            <i class="bi bi-people fs-4 d-block mb-2"></i>

                            Manage Volunteers
                        </a>
                    </div>

                </div>

            </div>

        </div>

        <!-- RECENT DATA -->
        <div class="row g-4">

            <!-- RECENT CONTACT MESSAGES -->
            <div class="col-12 col-xl-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white py-3">

                        <div class="d-flex justify-content-between align-items-center">

                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-envelope text-primary me-2"></i>
                                Recent Messages
                            </h5>

                            <a href="contact-messages"
                                class="btn btn-sm btn-outline-primary">
                                View All
                            </a>

                        </div>

                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3">Name</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if ($recentMessages): ?>

                                        <?php foreach ($recentMessages as $message): ?>

                                            <tr>

                                                <td class="px-3">
                                                    <div class="fw-semibold">
                                                        <?= e($message['full_name']) ?>
                                                    </div>

                                                    <small class="text-muted">
                                                        <?= e($message['email']) ?>
                                                    </small>
                                                </td>

                                                <td>
                                                    <?= e($message['subject'] ?: 'No Subject') ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    $statusClass = match ($message['status']) {
                                                        'Unread' => 'bg-warning text-dark',
                                                        'Read' => 'bg-primary',
                                                        'Replied' => 'bg-success',
                                                        default => 'bg-secondary'
                                                    };
                                                    ?>

                                                    <span class="badge <?= $statusClass ?>">
                                                        <?= e($message['status']) ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <small>
                                                        <?= date(
                                                            'd M Y',
                                                            strtotime($message['created_at'])
                                                        ) ?>
                                                    </small>
                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="4"
                                                class="text-center text-muted py-4">
                                                No messages available.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RECENT DONATIONS -->
            <div class="col-12 col-xl-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white py-3">

                        <div class="d-flex justify-content-between align-items-center">

                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-heart text-danger me-2"></i>
                                Recent Donations
                            </h5>

                            <a href="donations"
                                class="btn btn-sm btn-outline-primary">
                                View All
                            </a>

                        </div>

                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3">Donation ID</th>
                                        <th>Volunteer ID</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if ($recentDonations): ?>

                                        <?php foreach ($recentDonations as $donation): ?>

                                            <tr>

                                                <td class="px-3 fw-semibold">
                                                    #<?= (int) $donation['id'] ?>
                                                </td>

                                                <td>
                                                    <?= e($donation['volunteer_id'] ?: 'N/A') ?>
                                                </td>

                                                <td>

                                                    <?php
                                                    $donationStatusClass = match ($donation['payment_status']) {
                                                        'Pending' => 'bg-warning text-dark',
                                                        'Verified', 'Approved' => 'bg-success',
                                                        'Rejected' => 'bg-danger',
                                                        default => 'bg-secondary'
                                                    };
                                                    ?>

                                                    <span class="badge <?= $donationStatusClass ?>">
                                                        <?= e($donation['payment_status']) ?>
                                                    </span>

                                                </td>

                                                <td>
                                                    <small>
                                                        <?= date(
                                                            'd M Y',
                                                            strtotime($donation['created_at'])
                                                        ) ?>
                                                    </small>
                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="4"
                                                class="text-center text-muted py-4">
                                                No donations available.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- BLOG SUMMARY -->
        <div class="card border-0 shadow-sm mt-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-3 bg-info-subtle text-info p-3">
                            <i class="bi bi-journal-richtext fs-3"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">
                                Blog Management
                            </h5>

                            <p class="text-muted mb-0">
                                <?= $totalBlogs ?> blog posts published or available.
                            </p>
                        </div>

                    </div>

                    <a href="blogs" class="btn btn-primary">
                        Manage Blogs
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>
</main>
<?php include 'resources/footer.php'; ?>