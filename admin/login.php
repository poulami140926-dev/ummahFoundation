<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard');
    exit;
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = $_SESSION['login_error'] ?? '';

unset($_SESSION['login_error']);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Sundarban Ummah Welfare Foundation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

    <div class="card border-0 shadow rounded-4 w-100"
         style="max-width: 450px;">

        <div class="card-body p-4 p-md-5">

            <!-- LOGO / ICON -->
            <div class="text-center mb-4">

                <div class="bg-success-subtle text-success rounded-circle
                            d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 75px; height: 75px;">

                    <i class="bi bi-shield-lock fs-1"></i>

                </div>

                <h3 class="fw-bold">
                    Admin Login
                </h3>

                <p class="text-muted">
                    Sundarban Ummah Welfare Foundation
                </p>

            </div>

            <!-- ERROR MESSAGE -->
            <?php if ($error): ?>

                <div class="alert alert-danger alert-dismissible fade show">

                    <i class="bi bi-exclamation-circle me-2"></i>

                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            <?php endif; ?>

            <!-- LOGIN FORM -->
            <form action="login-action"
                  method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                <!-- EMAIL -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Email Address
                    </label>

                    <div class="input-group">

                        <span class="input-group-text bg-white">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter email address"
                               required
                               autocomplete="username">

                    </div>

                </div>

                <!-- PASSWORD -->
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <div class="input-group">

                        <span class="input-group-text bg-white">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Enter password"
                               required
                               autocomplete="current-password">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="togglePassword">

                            <i class="bi bi-eye"
                               id="eyeIcon"></i>

                        </button>

                    </div>

                </div>

                <!-- LOGIN BUTTON -->
                <button type="submit"
                        class="btn btn-success w-100 py-2 fw-semibold">

                    <i class="bi bi-box-arrow-in-right me-2"></i>

                    Login to Dashboard

                </button>

            </form>

            <!-- FOOTER -->
            <div class="text-center mt-4">

                <small class="text-muted">

                    &copy; <?= date('Y') ?>

                    Sundarban Ummah Welfare Foundation

                </small>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<script>

document.getElementById('togglePassword').addEventListener('click', function () {

    const password = document.getElementById('password');

    const eyeIcon = document.getElementById('eyeIcon');

    if (password.type === 'password') {

        password.type = 'text';

        eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');

    } else {

        password.type = 'password';

        eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');

    }

});

</script>

</body>
</html>
