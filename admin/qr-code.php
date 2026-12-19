<?php
include 'resources/header.php';
$message = '';
$messageType = 'success';

$uploadDirectory = '../uploads/qr-code/';
$displayDirectory = '../uploads/qr-code/';

// CREATE UPLOAD DIRECTORY IF NOT EXISTS
if (!is_dir($uploadDirectory)) {
    mkdir($uploadDirectory, 0755, true);
}

// CSRF TOKEN
if (empty($_SESSION['qr_csrf_token'])) {
    $_SESSION['qr_csrf_token'] = bin2hex(random_bytes(32));
}

// FETCH CURRENT QR CODE
$stmt = $conn->prepare("
    SELECT qr_image
    FROM payment_qr
    WHERE id = 1
    LIMIT 1
");

$stmt->execute();

$currentQR = $stmt->fetch(PDO::FETCH_ASSOC);

$currentQRImage = $currentQR['qr_image'] ?? null;

// HANDLE QR UPLOAD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            $_SESSION['qr_csrf_token'],
            $_POST['csrf_token']
        )
    ) {
        $message = 'Invalid security token. Please refresh the page.';
        $messageType = 'danger';

    } elseif (
        !isset($_FILES['qr_image']) ||
        $_FILES['qr_image']['error'] !== UPLOAD_ERR_OK
    ) {
        $message = 'Please select a valid QR code image.';
        $messageType = 'danger';

    } else {

        $file = $_FILES['qr_image'];

        // MAXIMUM SIZE: 5 MB
        if ($file['size'] > 5 * 1024 * 1024) {

            $message = 'QR image must be less than 5 MB.';
            $messageType = 'danger';

        } else {

            // VALIDATE IMAGE
            $imageInfo = getimagesize($file['tmp_name']);

            $allowedMimeTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            $mimeType = $imageInfo['mime'] ?? '';

            if (
                !$imageInfo ||
                !array_key_exists($mimeType, $allowedMimeTypes)
            ) {

                $message = 'Only JPG, PNG and WEBP images are allowed.';
                $messageType = 'danger';

            } else {

                // GENERATE UNIQUE IMAGE NAME
                $extension = $allowedMimeTypes[$mimeType];

                $newImageName = 'qr_' .
                    bin2hex(random_bytes(16)) .
                    '.' .
                    $extension;

                $newImagePath = $uploadDirectory . $newImageName;

                // MOVE UPLOADED IMAGE
                if (
                    move_uploaded_file(
                        $file['tmp_name'],
                        $newImagePath
                    )
                ) {

                    try {

                        // INSERT FIRST TIME OR UPDATE EXISTING QR
                        $updateStmt = $conn->prepare("
                            INSERT INTO payment_qr (id, qr_image)
                            VALUES (1, :qr_image)

                            ON DUPLICATE KEY UPDATE
                                qr_image = VALUES(qr_image)
                        ");

                        $updateStmt->execute([
                            ':qr_image' => $newImageName
                        ]);

                        // DELETE OLD IMAGE AFTER DATABASE UPDATE
                        if (
                            !empty($currentQRImage) &&
                            $currentQRImage !== 'default-qr.png' &&
                            $currentQRImage !== $newImageName
                        ) {

                            $oldImagePath =
                                $uploadDirectory . $currentQRImage;

                            if (is_file($oldImagePath)) {
                                unlink($oldImagePath);
                            }
                        }

                        $message = 'QR code uploaded successfully.';
                        $messageType = 'success';

                        $currentQRImage = $newImageName;

                    } catch (PDOException $e) {

                        // DELETE NEW IMAGE IF DATABASE UPDATE FAILS
                        if (is_file($newImagePath)) {
                            unlink($newImagePath);
                        }

                        error_log($e->getMessage());

                        $message = 'Unable to update QR code.';
                        $messageType = 'danger';
                    }

                } else {

                    $message = 'Unable to upload QR image.';
                    $messageType = 'danger';
                }
            }
        }
    }
}


?>
<main class="col-lg-10 col-md-
<!-- QR CODE MANAGEMENT -->
<div class="container-fluid py-4">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between
                align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-qr-code me-2"></i>
                QR Code Management
            </h3>

            <p class="text-secondary mb-0">
                Upload or replace your foundation's payment QR code.
            </p>
        </div>

    </div>

    <!-- ALERT -->
    <?php if (!empty($message)): ?>

        <div class="alert alert-<?= $messageType ?> alert-dismissible fade show"
             role="alert">

            <?= htmlspecialchars($message) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>

    <div class="row g-4">

        <!-- CURRENT QR CODE -->
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">

                    <h5 class="fw-bold mb-0">
                        Current QR Code
                    </h5>

                </div>

                <div class="card-body text-center">

                    <?php if (!empty($currentQRImage)): ?>

                        <img
                            src="<?= htmlspecialchars(
                                $displayDirectory . $currentQRImage
                            ) ?>?v=<?= time() ?>"
                            alt="Current Payment QR Code"
                            class="img-fluid rounded border p-2"
                            style="max-width: 280px;"
                        >

                        <div class="mt-3">

                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>
                                QR Code Available
                            </span>

                        </div>

                    <?php else: ?>

                        <div class="py-5">

                            <i class="bi bi-qr-code fs-1 text-secondary"></i>

                            <h6 class="mt-3">
                                No QR Code Uploaded
                            </h6>

                            <p class="text-secondary">
                                Upload your payment QR code.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <!-- UPLOAD / UPDATE QR CODE -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">

                    <h5 class="fw-bold mb-0">

                        <?= !empty($currentQRImage)
                            ? 'Update QR Code'
                            : 'Upload QR Code' ?>

                    </h5>

                </div>

                <div class="card-body">

                    <form method="POST"
                          enctype="multipart/form-data">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $_SESSION['qr_csrf_token']
                            ) ?>"
                        >

                        <!-- IMAGE INPUT -->
                        <div class="mb-4">

                            <label for="qr_image"
                                   class="form-label fw-semibold">

                                Select QR Code Image

                            </label>

                            <input
                                type="file"
                                name="qr_image"
                                id="qr_image"
                                class="form-control"
                                accept="image/png,image/jpeg,image/webp"
                                required
                            >

                            <div class="form-text">

                                Allowed formats: JPG, PNG, WEBP.
                                Maximum size: 5 MB.

                            </div>

                        </div>

                        <!-- IMAGE PREVIEW -->
                        <div class="mb-4 text-center">

                            <img
                                id="previewImage"
                                src=""
                                alt="QR Image Preview"
                                class="img-fluid rounded border p-2 d-none"
                                style="max-width: 250px;"
                            >

                        </div>

                        <!-- SUBMIT -->
                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >

                            <i class="bi bi-cloud-upload me-2"></i>

                            <?= !empty($currentQRImage)
                                ? 'Update QR Code'
                                : 'Upload QR Code' ?>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
</main>
<!-- IMAGE PREVIEW SCRIPT -->
<script>
document.getElementById('qr_image').addEventListener('change', function () {

    const file = this.files[0];
    const preview = document.getElementById('previewImage');

    if (file) {

        const reader = new FileReader();

        reader.onload = function (e) {

            preview.src = e.target.result;
            preview.classList.remove('d-none');

        };

        reader.readAsDataURL(file);

    } else {

        preview.src = '';
        preview.classList.add('d-none');

    }

});
</script>

<?php include 'resources/footer.php'; ?>
