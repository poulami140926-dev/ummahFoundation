<?php
include 'resources/header.php';

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $_SESSION['admin_message'] = 'Invalid security token.';
        $_SESSION['admin_message_type'] = 'danger';

        header('Location: contact-messages.php');
        exit;
    }

    $messageId = filter_input(INPUT_POST, 'message_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';

    $allowedStatuses = ['Unread', 'Read', 'Replied'];

    if ($messageId && in_array($status, $allowedStatuses, true)) {
        try {
            $stmt = $conn->prepare("
                UPDATE contact_messages
                SET status = ?
                WHERE id = ?
            ");

            $stmt->execute([$status, $messageId]);

            $_SESSION['admin_message'] = 'Message status updated successfully.';
            $_SESSION['admin_message_type'] = 'success';
        } catch (PDOException $e) {
            error_log($e->getMessage());

            $_SESSION['admin_message'] = 'Unable to update message status.';
            $_SESSION['admin_message_type'] = 'danger';
        }
    } else {
        $_SESSION['admin_message'] = 'Invalid message or status.';
        $_SESSION['admin_message_type'] = 'danger';
    }

    header('Location: contact-messages.php');
    exit;
}

// Search
$search = trim($_GET['search'] ?? '');

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($page && $page > 0) ? $page : 1;

$limit = 10;
$offset = ($page - 1) * $limit;

$where = '';
$params = [];

if ($search !== '') {
    $where = "
        WHERE full_name LIKE ?
        OR phone LIKE ?
        OR email LIKE ?
        OR subject LIKE ?
        OR message LIKE ?
    ";

    $searchValue = '%' . $search . '%';

    $params = [
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue
    ];
}

// Total messages
$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM contact_messages
    $where
");

$countStmt->execute($params);

$totalMessages = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalMessages / $limit));

// Fetch messages
$stmt = $conn->prepare("
    SELECT *
    FROM contact_messages
    $where
    ORDER BY created_at DESC
    LIMIT $limit OFFSET $offset
");

$stmt->execute($params);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dashboard counts
$totalCount = (int) $conn->query("
    SELECT COUNT(*) FROM contact_messages
")->fetchColumn();

$unreadCount = (int) $conn->query("
    SELECT COUNT(*)
    FROM contact_messages
    WHERE status = 'Unread'
")->fetchColumn();

$repliedCount = (int) $conn->query("
    SELECT COUNT(*)
    FROM contact_messages
    WHERE status = 'Replied'
")->fetchColumn();

// Flash message
$adminMessage = $_SESSION['admin_message'] ?? '';
$adminMessageType = $_SESSION['admin_message_type'] ?? 'success';

unset(
    $_SESSION['admin_message'],
    $_SESSION['admin_message_type']
);

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}


?>
<main class="col-lg-10 col-md-9">
    <div class="container-fluid py-4">

        <!-- PAGE HEADER -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Contact Messages</h3>
                <p class="text-muted mb-0">
                    Manage messages submitted through your website.
                </p>
            </div>

            <a href="dashboard.php" class="btn btn-outline-secondary mt-2 mt-md-0">
                <i class="bi bi-arrow-left me-1"></i>
                Dashboard
            </a>
        </div>

        <!-- ALERT -->
        <?php if ($adminMessage): ?>
            <div class="alert alert-<?= e($adminMessageType) ?> alert-dismissible fade show">
                <?= e($adminMessage) ?>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- STATISTICS -->
        <div class="row g-3 mb-4">

            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">Total Messages</p>
                                <h3 class="fw-bold mb-0">
                                    <?= $totalCount ?>
                                </h3>
                            </div>

                            <div class="bg-primary-subtle text-primary rounded p-3">
                                <i class="bi bi-envelope fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">Unread Messages</p>
                                <h3 class="fw-bold mb-0">
                                    <?= $unreadCount ?>
                                </h3>
                            </div>

                            <div class="bg-warning-subtle text-warning rounded p-3">
                                <i class="bi bi-envelope-exclamation fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">Replied Messages</p>
                                <h3 class="fw-bold mb-0">
                                    <?= $repliedCount ?>
                                </h3>
                            </div>

                            <div class="bg-success-subtle text-success rounded p-3">
                                <i class="bi bi-reply fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- MESSAGE TABLE -->
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <h5 class="fw-bold mb-0">
                        All Messages
                    </h5>

                    <form method="GET" class="d-flex gap-2">

                        <input
                            type="search"
                            name="search"
                            class="form-control"
                            placeholder="Search messages..."
                            value="<?= e($search) ?>">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                        </button>

                        <?php if ($search !== ''): ?>
                            <a href="contact-messages.php"
                                class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        <?php endif; ?>

                    </form>

                </div>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="px-3">#</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($messages)): ?>

                                <?php foreach ($messages as $index => $message): ?>

                                    <tr>

                                        <td class="px-3">
                                            <?= $offset + $index + 1 ?>
                                        </td>

                                        <td>
                                            <div class="fw-semibold">
                                                <?= e($message['full_name']) ?>
                                            </div>
                                        </td>

                                        <td>
                                            <div>
                                                <i class="bi bi-envelope text-muted me-1"></i>
                                                <?= e($message['email']) ?>
                                            </div>

                                            <?php if (!empty($message['phone'])): ?>
                                                <small class="text-muted">
                                                    <i class="bi bi-telephone me-1"></i>
                                                    <?= e($message['phone']) ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?= e($message['subject'] ?: 'No Subject') ?>
                                        </td>

                                        <td>
                                            <small>
                                                <?= date(
                                                    'd M Y',
                                                    strtotime($message['created_at'])
                                                ) ?>
                                            </small>

                                            <br>

                                            <small class="text-muted">
                                                <?= date(
                                                    'h:i A',
                                                    strtotime($message['created_at'])
                                                ) ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?php
                                            $badgeClass = match ($message['status']) {
                                                'Unread' => 'bg-warning text-dark',
                                                'Read' => 'bg-primary',
                                                'Replied' => 'bg-success',
                                                default => 'bg-secondary'
                                            };
                                            ?>

                                            <span class="badge <?= $badgeClass ?>">
                                                <?= e($message['status']) ?>
                                            </span>
                                        </td>

                                        <td class="text-center">

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#messageModal<?= (int) $message['id'] ?>">
                                                <i class="bi bi-eye me-1"></i>
                                                View
                                            </button>

                                        </td>

                                    </tr>

                                    <!-- MESSAGE VIEW MODAL -->
                                    <div
                                        class="modal fade"
                                        id="messageModal<?= (int) $message['id'] ?>"
                                        tabindex="-1"
                                        aria-hidden="true">

                                        <div class="modal-dialog modal-lg modal-dialog-centered">

                                            <div class="modal-content">

                                                <div class="modal-header">

                                                    <h5 class="modal-title fw-bold">
                                                        Contact Message Details
                                                    </h5>

                                                    <button
                                                        type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>

                                                </div>

                                                <div class="modal-body">

                                                    <div class="row g-3">

                                                        <div class="col-md-6">
                                                            <label class="form-label text-muted">
                                                                Full Name
                                                            </label>

                                                            <div class="fw-semibold">
                                                                <?= e($message['full_name']) ?>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label text-muted">
                                                                Email
                                                            </label>

                                                            <div>
                                                                <a href="mailto:<?= e($message['email']) ?>">
                                                                    <?= e($message['email']) ?>
                                                                </a>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label text-muted">
                                                                Phone
                                                            </label>

                                                            <div>
                                                                <?= e($message['phone'] ?: 'Not provided') ?>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label text-muted">
                                                                Subject
                                                            </label>

                                                            <div>
                                                                <?= e($message['subject'] ?: 'No Subject') ?>
                                                            </div>
                                                        </div>

                                                        <div class="col-12">
                                                            <label class="form-label text-muted">
                                                                Message
                                                            </label>

                                                            <div class="border rounded p-3 bg-light"
                                                                style="white-space: pre-wrap; overflow-wrap: anywhere;">
                                                                <?= e($message['message']) ?>
                                                            </div>
                                                        </div>

                                                        <div class="col-12">
                                                            <label class="form-label text-muted">
                                                                Submitted On
                                                            </label>

                                                            <div>
                                                                <?= date(
                                                                    'd M Y, h:i A',
                                                                    strtotime($message['created_at'])
                                                                ) ?>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="modal-footer">

                                                    <a
                                                        href="mailto:<?= e($message['email']) ?>?subject=<?= rawurlencode('Re: ' . ($message['subject'] ?: 'Contact Message')) ?>"
                                                        class="btn btn-outline-primary">
                                                        <i class="bi bi-reply me-1"></i>
                                                        Reply by Email
                                                    </a>

                                                    <form method="POST" class="d-flex gap-2">

                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= e($_SESSION['csrf_token']) ?>">

                                                        <input
                                                            type="hidden"
                                                            name="message_id"
                                                            value="<?= (int) $message['id'] ?>">

                                                        <input
                                                            type="hidden"
                                                            name="update_status"
                                                            value="1">

                                                        <select
                                                            name="status"
                                                            class="form-select"
                                                            required>
                                                            <option value="Unread"
                                                                <?= $message['status'] === 'Unread' ? 'selected' : '' ?>>
                                                                Unread
                                                            </option>

                                                            <option value="Read"
                                                                <?= $message['status'] === 'Read' ? 'selected' : '' ?>>
                                                                Read
                                                            </option>

                                                            <option value="Replied"
                                                                <?= $message['status'] === 'Replied' ? 'selected' : '' ?>>
                                                                Replied
                                                            </option>
                                                        </select>

                                                        <button
                                                            type="submit"
                                                            class="btn btn-success">
                                                            Update
                                                        </button>

                                                    </form>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center py-5">

                                        <i class="bi bi-inbox fs-1 text-muted"></i>

                                        <h6 class="mt-3 fw-semibold">
                                            No Messages Found
                                        </h6>

                                        <p class="text-muted mb-0">
                                            No contact messages match your search.
                                        </p>

                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>

                <div class="card-footer bg-white">

                    <nav aria-label="Messages pagination">

                        <ul class="pagination justify-content-center mb-0">

                            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">

                                <a
                                    class="page-link"
                                    href="?search=<?= urlencode($search) ?>&page=<?= max(1, $page - 1) ?>">
                                    Previous
                                </a>

                            </li>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                                <li class="page-item <?= $page === $i ? 'active' : '' ?>">

                                    <a
                                        class="page-link"
                                        href="?search=<?= urlencode($search) ?>&page=<?= $i ?>">
                                        <?= $i ?>
                                    </a>

                                </li>

                            <?php endfor; ?>

                            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">

                                <a
                                    class="page-link"
                                    href="?search=<?= urlencode($search) ?>&page=<?= min($totalPages, $page + 1) ?>">
                                    Next
                                </a>

                            </li>

                        </ul>

                    </nav>

                </div>

            <?php endif; ?>

        </div>

    </div>
</main>
<?php include 'resources/footer.php'; ?>