<?php include('resources/header.php'); ?>
    <!-- BLOG BANNER -->
    <section class="blog-banner">
      <div class="container text-center">
        <span class="blog-banner-label">
          <i class="bi bi-journal-richtext me-2"></i>
          News, Stories & Insights
        </span>

        <h1 class="mt-3">Our Blogs</h1>

        <p class="mb-0">
          Explore our latest stories, articles, experiences and updates about
          our humanitarian initiatives.
        </p>
      </div>
    </section>

    <!-- BREADCRUMB -->
    <section class="blog-breadcrumb">
      <div class="container">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="index">
                <i class="bi bi-house-door-fill me-1"></i>
                Home
              </a>
            </li>

            <li class="breadcrumb-item active">Blogs</li>
          </ol>
        </nav>
      </div>
    </section>

 
<?php
// PAGINATION
$blogsPerPage = 6;

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$page = max(1, $page);

$offset = ($page - 1) * $blogsPerPage;

// COUNT TOTAL PUBLISHED BLOGS
$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM blogs
");

$countStmt->execute();

$totalBlogs = (int) $countStmt->fetchColumn();

$totalPages = ceil($totalBlogs / $blogsPerPage);

// FETCH BLOGS
$stmt = $conn->prepare("
    SELECT
        *
    FROM blogs 
    ORDER BY created_at DESC
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $blogsPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- ALL BLOGS -->
<section class="py-5 bg-light">

    <div class="container">

        <!-- SECTION HEADER -->
        <div class="text-center mb-5">

            <div class="kicker">
                Explore Our Articles
            </div>

            <h2 class="section-title display-6">
                Latest Blogs & Articles
            </h2>

            <p class="text-secondary">
                Read stories, updates and insights from our foundation.
            </p>

        </div>

        <!-- BLOG GRID -->
        <div class="row g-4" id="blogGrid">

            <?php if (!empty($blogs)): ?>

                <?php foreach ($blogs as $blog): ?>

                    <div class="col-lg-4 col-md-6">

                        <article class="blog-card h-100">

                            <!-- BLOG IMAGE -->
                            <div class="blog-card-image">

                                <?php if (!empty($blog['image'])): ?>

                                    <img
                                        src="admin/uploads/blogs/<?= htmlspecialchars($blog['image']) ?>"
                                        alt="<?= htmlspecialchars($blog['title']) ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <img
                                        src="assets/images/blog-placeholder.jpg"
                                        alt="Blog Image"
                                        loading="lazy"
                                    >

                                <?php endif; ?>

                            </div>

                            <!-- BLOG CONTENT -->
                            <div class="blog-card-content">

                                <!-- BLOG DATE -->
                                <div class="blog-meta">

                                    <span>
                                        <i class="bi bi-calendar3"></i>

                                        <?= date(
                                            'd F Y',
                                            strtotime($blog['created_at'])
                                        ) ?>
                                    </span>

                                </div>

                                <!-- BLOG TITLE -->
                                <h4>
                                    <?= htmlspecialchars($blog['title']) ?>
                                </h4>

                                

                                <!-- READ MORE -->
                                <a
                                    href="blog-details?id=<?= (int) $blog['id'] ?>"
                                    class="blog-read-more"
                                >
                                    Read More

                                    <i class="bi bi-arrow-right ms-2"></i>
                                </a>

                            </div>

                        </article>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <!-- EMPTY MESSAGE -->
                <div class="col-12 text-center py-5">

                    <i class="bi bi-journal-x fs-1 d-block mb-3"></i>

                    <h5>No Blogs Available</h5>

                    <p class="text-secondary mb-0">
                        No articles have been published yet.
                    </p>

                </div>

            <?php endif; ?>

        </div>

        <!-- PAGINATION -->
        <?php if ($totalPages > 1): ?>

            <div class="blog-pagination mt-5">

                <nav aria-label="Blog pagination">

                    <ul class="pagination justify-content-center">

                        <!-- PREVIOUS -->
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">

                            <a
                                class="page-link"
                                href="?page=<?= $page - 1 ?>"
                                aria-label="Previous"
                            >
                                <i class="bi bi-chevron-left"></i>
                            </a>

                        </li>

                        <!-- PAGE NUMBERS -->
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">

                                <a
                                    class="page-link"
                                    href="?page=<?= $i ?>"
                                >
                                    <?= $i ?>
                                </a>

                            </li>

                        <?php endfor; ?>

                        <!-- NEXT -->
                        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">

                            <a
                                class="page-link"
                                href="?page=<?= $page + 1 ?>"
                                aria-label="Next"
                            >
                                <i class="bi bi-chevron-right"></i>
                            </a>

                        </li>

                    </ul>

                </nav>

            </div>

        <?php endif; ?>

    </div>

</section>
    <!-- CTA -->
    <section class="py-5">
      <div class="container">
        <div class="blog-cta text-center">
          <h2>Be a Part of Our Mission</h2>

          <p>
            Join us in promoting education, Dawah and humanitarian welfare.
            Together, we can build a better society.
          </p>

          <a href="get-involved" class="btn">
            Get Involved
            <i class="bi bi-arrow-right ms-2"></i>
          </a>
        </div>
      </div>
    </section>

<?php include('resources/footer.php'); ?>
