<?php
include('resources/header.php');
$blogId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$blogId || $blogId <= 0) {
    header('Location: blogs');
    exit;
}

// FETCH BLOG DETAILS
$stmt = $conn->prepare("
    SELECT
        *
    FROM blogs
    WHERE id = :id 
    LIMIT 1
");

$stmt->execute([
    ':id' => $blogId
]);

$blog = $stmt->fetch(PDO::FETCH_ASSOC);

// REDIRECT IF BLOG NOT FOUND
if (!$blog) {
    header('Location: blogs');
    exit;
}

// BLOG VALUES
$blogTitle = $blog['title'] ?? '';
$blogDescription = $blog['description'] ?? '';
$blogImage = $blog['image'] ?? '';
$blogContent = $blog['content'] ?? '';

$blogDate = !empty($blog['created_at'])
    ? date('F d, Y', strtotime($blog['created_at']))
    : '';

// SHARE URL
$protocol = (
    !empty($_SERVER['HTTPS']) &&
    $_SERVER['HTTPS'] !== 'off'
) ? 'https://' : 'http://';

$currentUrl = $protocol .
    $_SERVER['HTTP_HOST'] .
    $_SERVER['REQUEST_URI'];

$encodedUrl = urlencode($currentUrl);
$encodedTitle = urlencode($blogTitle);

// RELATED BLOGS
$relatedStmt = $conn->prepare("
    SELECT
        *
    FROM blogs
    WHERE id != :id
    ORDER BY created_at DESC
    LIMIT 3
");

$relatedStmt->execute([
    ':id' => $blogId
]);

$relatedBlogs = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php  ?>

<!-- BLOG BANNER -->
<section class="blog-banner">

    <div class="container">

        <nav aria-label="breadcrumb">

            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    <a href="index">Home</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="blogs">Blogs</a>
                </li>

                <li class="breadcrumb-item active">
                    Blog Details
                </li>

            </ol>

        </nav>

        <span class="badge bg-light text-dark mb-3 px-3 py-2">
            Foundation Article
        </span>

        <h1>
            <?= htmlspecialchars($blogTitle) ?>
        </h1>

        <div class="mt-4 text-white-50">

            <i class="bi bi-calendar3 me-2"></i>

            <?= htmlspecialchars($blogDate) ?>

            <span class="mx-3">|</span>

            <i class="bi bi-person me-2"></i>

            Ummah Foundation

        </div>

    </div>

</section>

<!-- BLOG ARTICLE -->
<section class="blog-section">

    <div class="container">

        <article class="blog-article">

            <!-- BLOG META -->
            <div class="blog-meta">

                <span>
                    <i class="bi bi-calendar3"></i>

                    <?= htmlspecialchars($blogDate) ?>
                </span>

                <span>
                    <i class="bi bi-person-circle"></i>

                    Ummah Foundation
                </span>

                <span>
                    <i class="bi bi-bookmark"></i>

                    Foundation Article
                </span>

            </div>

            <!-- FEATURED IMAGE -->
            <?php if (!empty($blogImage)): ?>

                <img
                    class="blog-featured-img"
                    src="admin/uploads/blogs/<?= htmlspecialchars($blogImage) ?>"
                    alt="<?= htmlspecialchars($blogTitle) ?>"
                >

            <?php endif; ?>

            <!-- BLOG DESCRIPTION -->
            <?php if (!empty($blogDescription)): ?>

                <p class="lead">
                    <?= $blogDescription ?>
                </p>

            <?php endif; ?>

            

            <!-- SHARE ARTICLE -->
            <div class="share-section">

                <div>
                    <strong class="text-dark">
                        Share This Article
                    </strong>
                </div>

                <div class="share-icons">

                    <!-- FACEBOOK -->
                    <a
                        href="https://www.facebook.com/sharer/sharer.php?u=<?= $encodedUrl ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Facebook"
                    >
                        <i class="bi bi-facebook"></i>
                    </a>

                    <!-- WHATSAPP -->
                    <a
                        href="https://api.whatsapp.com/send?text=<?= $encodedTitle ?>%20<?= $encodedUrl ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp"
                    >
                        <i class="bi bi-whatsapp"></i>
                    </a>

                    <!-- X -->
                    <a
                        href="https://twitter.com/intent/tweet?text=<?= $encodedTitle ?>&url=<?= $encodedUrl ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="X"
                    >
                        <i class="bi bi-twitter-x"></i>
                    </a>

                    <!-- EMAIL -->
                    <a
                        href="mailto:?subject=<?= $encodedTitle ?>&body=<?= $encodedUrl ?>"
                        aria-label="Email"
                    >
                        <i class="bi bi-envelope-fill"></i>
                    </a>

                </div>

            </div>

        </article>

    </div>

</section>

<!-- RELATED BLOGS -->
<section class="related-section">

    <div class="container">

        <div class="text-center">

            <span
                class="text-uppercase fw-bold"
                style="color: var(--teal)"
            >
                Read More
            </span>

            <h2 class="section-heading">
                Related Articles
            </h2>

        </div>

        <div class="row g-4">

            <?php if (!empty($relatedBlogs)): ?>

                <?php foreach ($relatedBlogs as $related): ?>

                    <div class="col-lg-4 col-md-6">

                        <div class="related-card h-100">

                            <!-- RELATED IMAGE -->
                            <?php if (!empty($related['image'])): ?>

                                <img
                                    src="admin/uploads/blogs/<?= htmlspecialchars($related['image']) ?>"
                                    alt="<?= htmlspecialchars($related['title']) ?>"
                                    loading="lazy"
                                >

                            <?php endif; ?>

                            <!-- RELATED CONTENT -->
                            <div class="card-body">

                                <small class="text-secondary">

                                    <?= date(
                                        'F d, Y',
                                        strtotime($related['created_at'])
                                    ) ?>

                                </small>

                                <h5 class="mt-2">

                                    <?= htmlspecialchars($related['title']) ?>

                                </h5>

                                 

                                <a
                                    href="blog-details?id=<?= (int) $related['id'] ?>"
                                >
                                    Read Article

                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center">

                    <p class="text-secondary">
                        No related articles available.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php include('resources/footer.php'); ?>
