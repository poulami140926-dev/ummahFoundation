<?php
require_once 'resources/header.php'; // Flash message
$message = $_SESSION['blog_message'] ?? '';
$messageType = $_SESSION['blog_message_type'] ?? 'success';

unset($_SESSION['blog_message'], $_SESSION['blog_message_type']);

// Search
$search = trim($_GET['search'] ?? '');

// Pagination
$limit = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// Count blogs
$countSql = "SELECT COUNT(*) FROM blogs WHERE title LIKE :search";

$countStmt = $conn->prepare($countSql);
$countStmt->execute([
    ':search' => '%' . $search . '%'
]);

$totalBlogs = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalBlogs / $limit));

// Fetch blogs
$sql = "
    SELECT id, title, slug, image, description, created_at
    FROM blogs
    WHERE title LIKE :search
    ORDER BY id DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $conn->prepare($sql);

$stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

function blogEscape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<?php ?>
<main class="col-lg-10 col-md-9">
<div class="container-fluid py-4">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">Blog Management</h3>

            <p class="text-muted mb-0">
                Manage your foundation's blog articles.
            </p>
        </div>

        <a href="add-blog" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Add New Blog
        </a>

    </div>

    <!-- FLASH MESSAGE -->
    <?php if ($message !== ''): ?>

        <div class="alert alert-<?php echo blogEscape($messageType); ?> alert-dismissible fade show">

            <?php echo blogEscape($message); ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- BLOG CARD -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>
                    <h5 class="fw-bold mb-1">All Blogs</h5>

                    <small class="text-muted">
                        Total Blogs: <?php echo $totalBlogs; ?>
                    </small>
                </div>

                <!-- SEARCH -->
                <form method="GET" action="blogs" class="d-flex gap-2">

                    <input
                        type="search"
                        name="search"
                        class="form-control"
                        placeholder="Search blog title..."
                        value="<?php echo blogEscape($search); ?>"
                    >

                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-search"></i>
                    </button>

                    <?php if ($search !== ''): ?>

                        <a href="blogs" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>

                    <?php endif; ?>

                </form>

            </div>

        </div>


        <!-- TABLE -->
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th class="px-3">#</th>
                            <th>Image</th>
                            <th>Blog Details</th>
                            <th>Slug</th>
                            <th>Created Date</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (!empty($blogs)): ?>

                        <?php foreach ($blogs as $index => $blog): ?>

                            <tr>

                                <!-- SERIAL -->
                                <td class="px-3">
                                    <?php echo $offset + $index + 1; ?>
                                </td>


                                <!-- IMAGE -->
                                <td>

                                    <?php if (!empty($blog['image'])): ?>

                                        <img
                                            src="uploads/blogs/<?php echo rawurlencode($blog['image']); ?>"
                                            alt="Blog Image"
                                            width="75"
                                            height="60"
                                            class="rounded border"
                                            style="object-fit: cover;"
                                        >

                                    <?php else: ?>

                                        <div class="bg-light rounded text-muted d-flex align-items-center justify-content-center"
                                             style="width:75px;height:60px;">

                                            <i class="bi bi-image fs-4"></i>

                                        </div>

                                    <?php endif; ?>

                                </td>


                                <!-- TITLE & DESCRIPTION -->
                                <td style="min-width:220px;">

                                    <div class="fw-semibold">
                                        <?php echo blogEscape($blog['title']); ?>
                                    </div>

                                    <small class="text-muted">

                                        <?php
                                        $plainDescription = strip_tags(
                                            $blog['description'] ?? ''
                                        );

                                        echo blogEscape(
                                            mb_substr($plainDescription, 0, 100)
                                        );

                                        if (mb_strlen($plainDescription) > 100) {
                                            echo '...';
                                        }
                                        ?>

                                    </small>

                                </td>


                                <!-- SLUG -->
                                <td style="min-width:150px;">

                                    <span class="badge bg-light text-dark border">

                                        <?php echo blogEscape($blog['slug']); ?>

                                    </span>

                                </td>


                                <!-- DATE -->
                                <td>

                                    <?php

                                    if (!empty($blog['created_at'])) {

                                        echo date(
                                            'd M Y',
                                            strtotime($blog['created_at'])
                                        );

                                    } else {

                                        echo '-';

                                    }

                                    ?>

                                </td>


                                <!-- ACTIONS -->
                                <td class="text-center">

                                    <div class="d-flex justify-content-center gap-2">

                                        <!-- EDIT BUTTON -->
                                        <a
                                            href="edit-blog?id=<?php echo (int) $blog['id']; ?>"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit Blog"
                                        >

                                            <i class="bi bi-pencil-square"></i>

                                        </a>


                                        <!-- DELETE BUTTON -->
                                        <form
                                            method="POST"
                                            action="delete-blog-action"
                                            onsubmit="return confirm('Are you sure you want to delete this blog?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?php echo blogEscape($_SESSION['csrf_token']); ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="blog_id"
                                                value="<?php echo (int) $blog['id']; ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete Blog"
                                            >

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="text-center py-5">

                                <i class="bi bi-journal-x fs-1 text-muted"></i>

                                <h6 class="mt-3 fw-semibold">
                                    No Blogs Found
                                </h6>

                                <p class="text-muted mb-3">
                                    No blog articles match your search.
                                </p>

                                <a href="add-blog" class="btn btn-primary btn-sm">
                                    Add New Blog
                                </a>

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

                <nav aria-label="Blog pagination">

                    <ul class="pagination justify-content-end mb-0">

                        <!-- PREVIOUS -->
                        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">

                            <a
                                class="page-link"
                                href="blogs?search=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>"
                            >
                                Previous
                            </a>

                        </li>


                        <!-- PAGE NUMBERS -->
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <li class="page-item <?php echo $page === $i ? 'active' : ''; ?>">

                                <a
                                    class="page-link"
                                    href="blogs?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>"
                                >

                                    <?php echo $i; ?>

                                </a>

                            </li>

                        <?php endfor; ?>


                        <!-- NEXT -->
                        <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">

                            <a
                                class="page-link"
                                href="blogs?search=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>"
                            >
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
<?php require_once 'resources/footer.php'; ?>
