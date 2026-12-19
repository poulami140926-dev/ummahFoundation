<?php session_start();
include('connection.php'); 
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />

    <title>Sundarban Ummah Welfare Foundation</title>

    <!-- FAVICON -->
    <link rel="icon" type="image/png" href="img/logo.png" />
    <link rel="apple-touch-icon" href="img/logo.png" />

    <!-- BOOTSTRAP -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet" />

    <!-- BOOTSTRAP ICONS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet" />

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <!-- TOP BAR -->
    <div class="topbar py-2">
        <div class="container d-flex justify-content-between">
            <span>
                <i class="bi bi-heart-fill text-warning me-2"></i>
                Serving communities with care and dignity
            </span>

            <span class="top-contact">
                <a href="mailto:info@sundarbanummahwelfarefoundations.in">info@sundarbanummahwelfarefoundations.in</a>
                |
                <a href="tel:+916297261776 ">+91 6297261776 </a>
            </span>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar sticky-top foundation-nav">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand" href="index">
                <img
                    class="brand-logo"
                    src="img/logo.png"
                    alt="Sundarban Ummah Welfare Foundation" />
            </a>

            <div class="d-flex align-items-center gap-2 ms-auto">
                <!-- GOOGLE TRANSLATE -->
                <div id="google_translate_element" class="translate-box"></div>

                <!-- USER -->
                
<a
    href="<?= isset($_SESSION['volunteer_id']) ? 'my-donations' : 'login' ?>"
    class="btn btn-outline-success login-btn d-none d-sm-inline-flex"
>
    <i class="bi bi-person"></i>
</a>


                <!-- DONATE -->
                <a href="donate" class="btn btn-success donate-btn"> Donate </a>

                <!-- MENU BUTTON -->
                <button
                    class="menu-toggle"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#siteMenu"
                    aria-controls="siteMenu"
                    aria-label="Open navigation menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- LEFT SIDE MENU -->
    <div
        class="offcanvas offcanvas-start foundation-drawer"
        tabindex="-1"
        id="siteMenu">
        <div class="drawer-header">
            <a href="index" class="drawer-brand">
                <img src="img/logo.png" alt="Sundarban Ummah Welfare Foundation" />
            </a>

            <button
                type="button"
                class="drawer-close"
                data-bs-dismiss="offcanvas"
                aria-label="Close menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="offcanvas-body p-0">
            <ul class="drawer-links">
                <li>
                    <a href="index" data-page="index"> Home </a>
                </li>

                <li>
                    <a href="about-us" data-page="about-us"> About Us </a>
                </li>

                <li>
                    <a href="activities" data-page="activities">
                        Activities
                    </a>
                </li>

                <li>
                    <a href="gallery" data-page="gallery"> Gallery </a>
                </li>

                <li>
                    <a href="get-involved" data-page="get-involved">
                        Get Involved
                    </a>
                </li>
<li class="d-sm-none">
    <a href="<?= isset($_SESSION['volunteer_id']) ? 'my-donations' : 'login' ?>">
        <?= isset($_SESSION['volunteer_id']) ? 'My Account' : 'Login' ?>
    </a>
</li>
                <li>
                    <a href="blogs" data-page="blogs"> Blogs </a>
                </li>

                <li>
                    <a href="notice" data-page="notice"> Notice </a>
                </li>

                <li>
                    <a href="contact" data-page="contact"> Contact </a>
                </li>
            </ul>

            <div class="drawer-bottom">
                <div class="small text-secondary mb-2">Connect with us</div>

                <a href="mailto:sundarbanummahfoundations@gmail.com">
                    <i class="bi bi-envelope me-2"></i>
                    sundarbanummahfoundations@gmail.com
                </a>
            </div>
        </div>
    </div>