<?php
include('resources/header.php');
if (isset($_SESSION["volunteer_id"])) {
    echo '<script>
        window.location.href = "my-donations";
    </script>';
    exit;
}
?>

<!-- VOLUNTEER LOGIN SECTION -->
<section class="application-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="kicker">Welcome Back</div>

            <h2 class="section-title display-6">
                Volunteer Login
            </h2>

            <p class="text-secondary">
                Login to your volunteer account and manage your donations.
            </p>
        </div>

        <div class="row justify-content-center">

            <div class="col-lg-6 col-md-8">

                <form
                    class="application-card"
                    action="login_action"
                    method="POST">

                    <?php if (isset($_SESSION["login_error"])): ?>

                        <div class="alert alert-danger">
                            <?= htmlspecialchars($_SESSION["login_error"], ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <?php unset($_SESSION["login_error"]); ?>

                    <?php endif; ?>

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-person-circle text-success me-2"></i>
                        Account Login
                    </h5>

                    <div class="row g-3">

                        <!-- VOLUNTEER ID -->
                        <div class="col-12">

                            <label class="form-label">
                                Volunteer ID / Phone Number *
                            </label>

                            <input
                                type="text"
                                name="login_id"
                                placeholder="Enter Volunteer ID or registered phone number"
                                class="form-control"
                                required />

                        </div>

                        <!-- PASSWORD -->
                        <div class="col-12">

                            <label class="form-label">
                                Password *
                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    class="form-control"
                                    name="password"
                                    id="loginPassword"
                                    placeholder="Enter your password"
                                    required />

                                <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                        </div>

                        <!-- SUBMIT -->
                        <div class="col-12 mt-4">

                            <button
                                type="submit"
                                class="submit-application-btn w-100">
                                Login to My Account
                                <i class="bi bi-arrow-right ms-2"></i>
                            </button>

                        </div>

                        <!-- REGISTER LINK -->
                        <div class="col-12 text-center mt-3">

                            <p class="text-secondary mb-0">
                                Don't have an account?

                                <a
                                    href="get-involved"
                                    class="text-success fw-semibold text-decoration-none">
                                    Register Now
                                </a>
                            </p>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const passwordInput = document.getElementById("loginPassword");
        const toggleButton = document.getElementById("togglePassword");

        toggleButton.addEventListener("click", function() {

            if (passwordInput.type === "password") {

                passwordInput.type = "text";

                toggleButton.innerHTML = '<i class="bi bi-eye-slash"></i>';

            } else {

                passwordInput.type = "password";

                toggleButton.innerHTML = '<i class="bi bi-eye"></i>';

            }

        });

    });
</script>
<?php include('resources/footer.php'); ?>