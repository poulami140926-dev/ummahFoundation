<?php
include('resources/header.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_volunteer'])) {

    $deleteId = (int) $_POST['delete_volunteer'];

    if ($deleteId > 0) {
        $deleteStmt = $conn->prepare(
            "DELETE FROM volunteer_applications WHERE id = ?"
        );

        $deleteStmt->execute([$deleteId]);

        echo "<script>
            alert('Volunteer deleted successfully!');
            window.location.href = 'volunteers';
        </script>";
        exit;
    }
}

// Search
$search = trim($_GET['search'] ?? '');

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Search condition
$where = "";
$params = [];

if ($search !== "") {
    $where = "WHERE volunteer_id LIKE :search
              OR name LIKE :search
              OR mobile LIKE :search
              OR email LIKE :search";

    $params[':search'] = '%' . $search . '%';
}

// Total volunteers count
$countSql = "SELECT COUNT(*) FROM volunteer_applications $where";
$countStmt = $conn->prepare($countSql);
$countStmt->execute($params);

$totalVolunteers = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalVolunteers / $limit));

// Prevent page exceeding total pages
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

// Fetch volunteers
$sql = "SELECT *
        FROM volunteer_applications
        $where
        ORDER BY id DESC
        LIMIT $limit OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$volunteers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pagination URL helper
function volunteerPageUrl($page, $search)
{
    return '?' . http_build_query([
        'page' => $page,
        'search' => $search
    ]);
}
?>
<!-- MAIN CONTENT -->
<main class="col-lg-10 col-md-9">
<div class="container-fluid py-4">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-people-fill text-success me-2"></i>
                All Volunteers
            </h4>

            <p class="text-secondary mb-0">
                Manage and view all registered volunteers.
            </p>
        </div>

        <div class="bg-white border rounded-3 px-3 py-2">
            <small class="text-secondary">Total Volunteers</small>
            <h5 class="fw-bold text-success mb-0">
                <?= number_format($totalVolunteers) ?>
            </h5>
        </div>

    </div>

    <!-- SEARCH CARD -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET" action="" class="row g-3 align-items-end">

                <div class="col-12 col-md-8 col-lg-9">

                    <label for="search" class="form-label fw-semibold">
                        Search Volunteers
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Search by ID, name, mobile or email..."
                            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </div>

                </div>

                <div class="col-12 col-md-4 col-lg-3 d-flex gap-2">

                    <button type="submit" class="btn btn-success flex-grow-1">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="volunteers"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>

                </div>

            </form>

        </div>
    </div>

    <!-- VOLUNTEERS TABLE -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 py-3">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>
                    <h6 class="fw-bold mb-1">Volunteer Records</h6>

                    <small class="text-secondary">
                        Showing
                        <?= $totalVolunteers > 0 ? $offset + 1 : 0 ?>
                        -
                        <?= min($offset + $limit, $totalVolunteers) ?>
                        of
                        <?= number_format($totalVolunteers) ?>
                        volunteers
                    </small>
                </div>

            </div>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th class="px-3">#</th>
                            <th>Volunteer</th>
                            <th>Volunteer ID</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Joined Date</th>
							<th class="text-center">Action</th>
                            
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (!empty($volunteers)): ?>

                        <?php foreach ($volunteers as $index => $volunteer): ?>

                            <?php
                            $status = strtolower(trim($volunteer['status'] ?? ''));

                            $statusClass = match ($status) {
                                'approved' => 'bg-success-subtle text-success',
                                'rejected' => 'bg-danger-subtle text-danger',
                                'pending'  => 'bg-warning-subtle text-warning-emphasis',
                                default    => 'bg-secondary-subtle text-secondary'
                            };
                            ?>

                            <tr>

                                <td class="px-3 text-secondary">
                                    <?= $offset + $index + 1 ?>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center"
                                             style="width:38px;height:38px;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>

                                        <div>
                                            <div class="fw-semibold">
                                                <?= htmlspecialchars($volunteer['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                            </div>

                                            <small class="text-secondary">
                                                Volunteer
                                            </small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars($volunteer['volunteer_id'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($volunteer['mobile'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($volunteer['email'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                

                                

                                <td>
                                    <?= !empty($volunteer['created_at'])
                                        ? date('d M Y', strtotime($volunteer['created_at']))
                                        : 'N/A' ?>
                                </td>

                               <td class="text-center">

    <form method="POST"
          action=""
          onsubmit="return confirm('Are you sure you want to permanently delete this volunteer?');">

        <input type="hidden"
               name="delete_volunteer"
               value="<?= (int) $volunteer['id'] ?>">

        <button type="submit"
                class="btn btn-sm btn-outline-danger"
                title="Delete Volunteer">

            <i class="bi bi-trash3-fill"></i>
            Delete

        </button>

    </form>

</td>
                                

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="text-center py-5">

                                <i class="bi bi-people text-secondary fs-1"></i>

                                <h6 class="fw-bold mt-3">
                                    No Volunteers Found
                                </h6>

                                <p class="text-secondary mb-0">
                                    No volunteer records match your search.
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

            <div class="card-footer bg-white border-0 py-3">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <small class="text-secondary">
                        Page <?= $page ?> of <?= $totalPages ?>
                    </small>

                    <nav aria-label="Volunteer pagination">

                        <ul class="pagination pagination-sm mb-0">

                            <!-- PREVIOUS -->
                            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">

                                <a class="page-link"
                                   href="<?= htmlspecialchars(volunteerPageUrl(max(1, $page - 1), $search), ENT_QUOTES, 'UTF-8') ?>">

                                    <i class="bi bi-chevron-left"></i>
                                    Previous

                                </a>

                            </li>

                            <!-- PAGE NUMBERS -->
                            <?php
                            $startPage = max(1, $page - 2);
                            $endPage = min($totalPages, $page + 2);
                            ?>

                            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>

                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">

                                    <a class="page-link"
                                       href="<?= htmlspecialchars(volunteerPageUrl($i, $search), ENT_QUOTES, 'UTF-8') ?>">

                                        <?= $i ?>

                                    </a>

                                </li>

                            <?php endfor; ?>

                            <!-- NEXT -->
                            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">

                                <a class="page-link"
                                   href="<?= htmlspecialchars(volunteerPageUrl(min($totalPages, $page + 1), $search), ENT_QUOTES, 'UTF-8') ?>">

                                    Next
                                    <i class="bi bi-chevron-right"></i>

                                </a>

                            </li>

                        </ul>

                    </nav>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>
                            </main>
<?php include('resources/footer.php'); ?>
