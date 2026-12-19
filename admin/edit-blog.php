<?php
require_once 'resources/header.php';// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get blog ID
$blogId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$blogId || $blogId <= 0) {
    $_SESSION['blog_message'] = 'Invalid blog ID.';
    $_SESSION['blog_message_type'] = 'danger';

    header('Location: blogs');
    exit;
}

// Fetch blog
$stmt = $conn->prepare("
    SELECT id, title, slug, image, description, created_at
    FROM blogs
    WHERE id = :id
");

$stmt->execute([
    ':id' => $blogId
]);

$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    $_SESSION['blog_message'] = 'Blog not found.';
    $_SESSION['blog_message_type'] = 'danger';

    header('Location: blogs');
    exit;
}

// Escape output
function editBlogEscape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Flash message
$message = $_SESSION['blog_message'] ?? '';
$messageType = $_SESSION['blog_message_type'] ?? 'danger';

unset(
    $_SESSION['blog_message'],
    $_SESSION['blog_message_type']
);

?>

<?php  ?>
<main class="col-lg-10 col-md-9">

<div class="container-fluid py-4">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Edit Blog
            </h3>

            <p class="text-muted mb-0">
                Update your blog article details.
            </p>

        </div>

        <a href="blogs" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Blogs

        </a>

    </div>


    <!-- FLASH MESSAGE -->
    <?php if ($message !== ''): ?>

        <div class="alert alert-<?php echo editBlogEscape($messageType); ?> alert-dismissible fade show">

            <?php echo editBlogEscape($message); ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- EDIT BLOG CARD -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="fw-bold mb-0">

                <i class="bi bi-pencil-square text-primary me-2"></i>

                Blog Information

            </h5>

        </div>


        <div class="card-body p-4">

            <form
                method="POST"
                action="edit-blog-action"
                enctype="multipart/form-data"
                id="editBlogForm"
            >

                <!-- BLOG ID -->
                <input
                    type="hidden"
                    name="blog_id"
                    value="<?php echo (int) $blog['id']; ?>"
                >


                <!-- CSRF TOKEN -->
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo editBlogEscape($_SESSION['csrf_token']); ?>"
                >


                <div class="row g-4">

                    <!-- TITLE -->
                    <div class="col-12">

                        <label class="form-label fw-semibold">

                            Blog Title

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="title"
                            id="blogTitle"
                            class="form-control form-control-lg"
                            value="<?php echo editBlogEscape($blog['title']); ?>"
                            placeholder="Enter blog title"
                            maxlength="255"
                            required
                        >

                    </div>


                    <!-- SLUG -->
                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Blog Slug
                        </label>

                        <input
                            type="text"
                            id="blogSlug"
                            class="form-control"
                            value="<?php echo editBlogEscape($blog['slug']); ?>"
                            readonly
                        >

                        <small class="text-muted">
                            The slug will be generated automatically when you save.
                        </small>

                    </div>


                    <!-- DESCRIPTION -->
                    <div class="col-12">

                        <label class="form-label fw-semibold">

                            Blog Description

                            <span class="text-danger">*</span>

                        </label>

                        <!-- Quill Editor -->
                        <div id="descriptionEditor" style="height:300px;"></div>

                        <!-- Hidden description field -->
                        <textarea
                            name="description"
                            id="description"
                            class="d-none"
                            required
                        ><?php echo editBlogEscape($blog['description']); ?></textarea>

                    </div>


                    <!-- CURRENT IMAGE -->
                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Current Blog Image
                        </label>

                        <div class="mb-3">

                            <?php if (!empty($blog['image'])): ?>

                                <img
                                    src="uploads/blogs/<?php echo rawurlencode($blog['image']); ?>"
                                    alt="Current Blog Image"
                                    id="currentImage"
                                    class="img-thumbnail"
                                    style="max-width:250px;max-height:180px;object-fit:cover;"
                                >

                            <?php else: ?>

                                <div class="text-muted">
                                    No image available.
                                </div>

                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- NEW IMAGE -->
                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Replace Blog Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="blogImage"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <small class="text-muted">
                            JPG, PNG, WEBP. Maximum size: 5 MB.
                            Leave empty to keep the current image.
                        </small>

                        <!-- New Image Preview -->
                        <div class="mt-3">

                            <img
                                id="imagePreview"
                                src=""
                                alt="New Image Preview"
                                class="img-thumbnail d-none"
                                style="max-width:250px;max-height:180px;object-fit:cover;"
                            >

                        </div>

                    </div>


                    <!-- CREATED DATE -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Created Date
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="<?php
                                echo !empty($blog['created_at'])
                                    ? date('d M Y', strtotime($blog['created_at']))
                                    : '-';
                            ?>"
                            readonly
                        >

                    </div>


                    <!-- BUTTONS -->
                    <div class="col-12">

                        <hr>

                        <div class="d-flex flex-wrap gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary px-4"
                                id="updateBlogBtn"
                            >

                                <i class="bi bi-check-circle me-1"></i>

                                Update Blog

                            </button>

                            <a
                                href="blogs"
                                class="btn btn-outline-secondary px-4"
                            >

                                Cancel

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>
                            </main>

<!-- QUILL CSS -->
<link
    href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css"
    rel="stylesheet"
>


<!-- QUILL JS -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>


<script>

// ==========================================
// QUILL EDITOR
// ==========================================

const quill = new Quill('#descriptionEditor', {
    theme: 'snow',
    placeholder: 'Write your blog description...',
    modules: {
        toolbar: [
            [{ header: [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['blockquote', 'link'],
            [{ align: [] }],
            ['clean']
        ]
    }
});


// Load existing description
const existingDescription = document.getElementById('description').value;

quill.root.innerHTML = existingDescription;


// ==========================================
// SLUG PREVIEW
// ==========================================

const titleInput = document.getElementById('blogTitle');

const slugInput = document.getElementById('blogSlug');

titleInput.addEventListener('input', function () {

    let slug = this.value
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');

    slugInput.value = slug;

});


// ==========================================
// IMAGE PREVIEW
// ==========================================

const imageInput = document.getElementById('blogImage');

const imagePreview = document.getElementById('imagePreview');

imageInput.addEventListener('change', function () {

    const file = this.files[0];

    if (!file) {

        imagePreview.src = '';

        imagePreview.classList.add('d-none');

        return;
    }

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!allowedTypes.includes(file.type)) {

        alert('Only JPG, PNG, and WEBP images are allowed.');

        this.value = '';

        imagePreview.classList.add('d-none');

        return;
    }

    if (file.size > 5 * 1024 * 1024) {

        alert('Image size cannot exceed 5 MB.');

        this.value = '';

        imagePreview.classList.add('d-none');

        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {

        imagePreview.src = event.target.result;

        imagePreview.classList.remove('d-none');

    };

    reader.readAsDataURL(file);

});


// ==========================================
// FORM SUBMISSION
// ==========================================

document.getElementById('editBlogForm').addEventListener('submit', function (event) {

    const description = quill.root.innerHTML;

    const plainText = quill.getText().trim();

    if (plainText.length === 0) {

        alert('Blog description is required.');

        event.preventDefault();

        return;
    }

    document.getElementById('description').value = description;

});

</script>


<?php require_once 'resources/footer.php'; ?>
