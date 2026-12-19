<?php
include('resources/header.php');

$message = '';
$messageType = '';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Flash message
if (!empty($_SESSION['blog_message'])) {
    $message = $_SESSION['blog_message'];
    $messageType = $_SESSION['blog_message_type'] ?? 'success';

    unset(
        $_SESSION['blog_message'],
        $_SESSION['blog_message_type']
    );
}

?>

<!-- MAIN CONTENT -->
<main class="col-lg-10 col-md-9">

    <div class="container-fluid py-4">

        <!-- PAGE HEADER -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

            <div>
                <h3 class="fw-bold mb-1">
                    Add New Blog
                </h3>

                <p class="text-muted mb-0">
                    Create and publish a new blog post.
                </p>
            </div>

            <a href="blogs" class="btn btn-outline-success">
                <i class="bi bi-journal-text me-2"></i>
                All Blogs
            </a>

        </div>

        <!-- ALERT MESSAGE -->
        <?php if ($message !== ''): ?>

            <div class="alert alert-<?= htmlspecialchars($messageType) ?> alert-dismissible fade show"
                 role="alert">

                <i class="bi bi-info-circle me-2"></i>

                <?= htmlspecialchars($message) ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>

            </div>

        <?php endif; ?>


        <!-- BLOG FORM CARD -->
        <div class="card border-0 shadow-sm">

            <!-- CARD HEADER -->
            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">

                    <i class="bi bi-pencil-square text-success me-2"></i>

                    Blog Information

                </h5>

            </div>


            <!-- CARD BODY -->
            <div class="card-body">

                <!-- FORM -->
                <form method="POST"
                      action="add-blog-action"
                      enctype="multipart/form-data"
                      id="blogForm">

                    <!-- CSRF TOKEN -->
                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">


                    <!-- BLOG TITLE -->
                    <div class="mb-4">

                        <label for="title" class="form-label fw-semibold">

                            Blog Title

                            <span class="text-danger">*</span>

                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control"
                               placeholder="Enter blog title"
                               required
                               maxlength="255"
                               value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">

                    </div>


                    <!-- URL SLUG -->
                    <div class="mb-4">

                        <label for="slug" class="form-label fw-semibold">

                            URL Slug

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="bi bi-link-45deg"></i>

                            </span>

                            <input type="text"
                                   id="slug"
                                   class="form-control bg-light"
                                   placeholder="auto-generated-slug"
                                   readonly>

                        </div>

                        <small class="text-muted">

                            Automatically generated from the blog title.

                        </small>

                    </div>


                    <!-- BLOG IMAGE -->
                    <div class="mb-4">

                        <label for="image" class="form-label fw-semibold">

                            Blog Image

                            <span class="text-danger">*</span>

                        </label>

                        <input type="file"
                               name="image"
                               id="image"
                               class="form-control"
                               accept="image/jpeg,image/png,image/webp"
                               required>

                        <small class="text-muted">

                            Allowed formats: JPG, PNG, WEBP.
                            Maximum size: 5 MB.

                        </small>


                        <!-- IMAGE PREVIEW -->
                        <div class="mt-3">

                            <img id="imagePreview"
                                 src=""
                                 alt="Blog Image Preview"
                                 class="img-thumbnail d-none"
                                 style="max-height: 220px; max-width: 100%;">

                        </div>

                    </div>


                    <!-- BLOG DESCRIPTION -->
                    <div class="mb-4">

                        <label class="form-label fw-semibold">

                            Blog Description

                            <span class="text-danger">*</span>

                        </label>


                        <!-- QUILL EDITOR -->
                        <div id="editor"
                             class="bg-white"
                             style="min-height: 350px;">
                        </div>


                        <!-- HIDDEN TEXTAREA -->
                        <textarea name="description"
                                  id="description"
                                  class="d-none"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>


                        <!-- DESCRIPTION ERROR -->
                        <div id="descriptionError"
                             class="text-danger small mt-2 d-none">

                            Please enter the blog description.

                        </div>

                    </div>


                    <!-- FORM BUTTONS -->
                    <div class="d-flex flex-column flex-sm-row gap-2">

                        <!-- SAVE BLOG -->
                        <button type="submit"
                                name="add_blog"
                                value="1"
                                class="btn btn-success px-4">

                            <i class="bi bi-check-circle me-2"></i>

                            Save Blog

                        </button>


                        <!-- CANCEL -->
                        <a href="dashboard"
                           class="btn btn-outline-secondary px-4">

                            <i class="bi bi-x-circle me-2"></i>

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</main>


<!-- QUILL EDITOR CSS -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css"
      rel="stylesheet">


<!-- QUILL EDITOR JS -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>


<script>

document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // AUTO GENERATE SLUG
    // ==========================================

    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    function createSlug(value) {

        return value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');

    }

    titleInput.addEventListener('input', function () {

        slugInput.value = createSlug(this.value);

    });


    // ==========================================
    // IMAGE PREVIEW
    // ==========================================

    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (file) {

            // Validate file type
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                alert('Only JPG, PNG, and WEBP images are allowed.');

                imageInput.value = '';

                imagePreview.src = '';

                imagePreview.classList.add('d-none');

                return;

            }

            // Validate file size
            if (file.size > 5 * 1024 * 1024) {

                alert('Image size must not exceed 5 MB.');

                imageInput.value = '';

                imagePreview.src = '';

                imagePreview.classList.add('d-none');

                return;

            }

            // Show preview
            imagePreview.src = URL.createObjectURL(file);

            imagePreview.classList.remove('d-none');

        } else {

            imagePreview.src = '';

            imagePreview.classList.add('d-none');

        }

    });


    // ==========================================
    // INITIALIZE QUILL EDITOR
    // ==========================================

    const quill = new Quill('#editor', {

        theme: 'snow',

        placeholder: 'Write your blog description here...',

        modules: {

            toolbar: [

                [{ header: [1, 2, 3, false] }],

                ['bold', 'italic', 'underline', 'strike'],

                [{ color: [] }, { background: [] }],

                [{ align: [] }],

                [{ list: 'ordered' }, { list: 'bullet' }],

                ['blockquote', 'link'],

                ['clean']

            ]

        }

    });


    // ==========================================
    // LOAD EXISTING DESCRIPTION
    // ==========================================

    const descriptionTextarea =
        document.getElementById('description');

    if (descriptionTextarea.value.trim() !== '') {

        quill.root.innerHTML = descriptionTextarea.value;

    }


    // ==========================================
    // FORM VALIDATION
    // ==========================================

    const blogForm = document.getElementById('blogForm');

    const descriptionError =
        document.getElementById('descriptionError');

    blogForm.addEventListener('submit', function (event) {

        // Get Quill content
        const description = quill.root.innerHTML.trim();

        const plainText = quill.getText().trim();

        // Sync editor content with hidden textarea
        descriptionTextarea.value = description;


        // Validate description
        if (plainText.length === 0) {

            event.preventDefault();

            descriptionError.classList.remove('d-none');

            quill.focus();

            return false;

        }


        // Hide error
        descriptionError.classList.add('d-none');

    });


    // ==========================================
    // HIDE DESCRIPTION ERROR WHILE TYPING
    // ==========================================

    quill.on('text-change', function () {

        if (quill.getText().trim().length > 0) {

            descriptionError.classList.add('d-none');

        }

    });

});

</script>


<?php include('resources/footer.php'); ?>
