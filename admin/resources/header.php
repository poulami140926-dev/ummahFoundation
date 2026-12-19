<?php if (session_status() === PHP_SESSION_NONE) {session_start();}
include('../connection.php'); 
// Check admin login
if (!isset($_SESSION['admin_id'])) {

    header('Location: login');

    exit;

}?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUWF | Admin Dashboard</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<style>
/* ==============================
   MOBILE SIDEBAR
============================== */

/* Hamburger button */
.mobile-menu-btn {
    display: none;
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1055;
    width: 45px;
    height: 45px;
    border: none;
    border-radius: 8px;
    background: #198754;
    color: #fff;
    font-size: 22px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    cursor: pointer;
}

/* Sidebar close button */
.sidebar-close-btn {
    display: none;
    border: none;
    background: transparent;
    font-size: 24px;
    color: #dc3545;
    cursor: pointer;
}

/* Overlay */
.sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    z-index: 1040;
}

/* Mobile styles */
@media (max-width: 767.98px) {

    /* Show hamburger */
    .mobile-menu-btn {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Sidebar becomes slide-in drawer */
    #adminSidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 280px;
        max-width: 85%;
        height: 100vh;
        min-height: 100vh !important;
        overflow-y: auto;
        z-index: 1050;
        transform: translateX(-100%);
        transition: transform 0.3s ease-in-out;
        box-shadow: 5px 0 20px rgba(0, 0, 0, 0.15);
    }

    /* Open sidebar */
    #adminSidebar.show {
        transform: translateX(0);
    }

    /* Show overlay */
    .sidebar-overlay.show {
        display: block;
    }

    /* Show close button */
    .sidebar-close-btn {
        display: inline-block;
    }

    /* Keep main content full width */
    main {
        width: 100%;
        max-width: 100%;
        flex: 0 0 100%;
    }

    /* Prevent background scrolling when menu open */
    body.sidebar-open {
        overflow: hidden;
    }
}
</style>
<body class="bg-light">
<!-- MOBILE HAMBURGER BUTTON -->
<button type="button"
        class="mobile-menu-btn"
        id="sidebarToggle"
        aria-label="Open menu">

    <i class="bi bi-list"></i>

</button>

<!-- SIDEBAR OVERLAY -->
	
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
<aside id="adminSidebar"
       class="col-lg-2 col-md-3 bg-white border-end min-vh-100 p-0">
	
            <div class="p-3 border-bottom">
                <div class="d-flex align-items-center justify-content-between gap-2">

    <img src="../img/logo.png"
         alt="SUWF Logo"
         height="45"
         class="rounded">

    <!-- MOBILE CLOSE BUTTON -->
    <button type="button"
            class="sidebar-close-btn"
            id="sidebarClose"
            aria-label="Close menu">

        <i class="bi bi-x-lg"></i>

    </button>

</div>
            </div>

            <div class="p-3">
                <small class="text-secondary fw-semibold">MAIN MENU</small>
<?php
$currentPage = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

function navClass($page, $currentPage)
{
    return $page === $currentPage
        ? 'nav-link active bg-success text-white rounded'
        : 'nav-link text-dark';
}
?>
                <nav class="nav flex-column mt-2 gap-1">

                    <a href="index"
                       class="nav-link <?= navClass('index', $currentPage) ?> ">
                        <i class="bi bi-grid me-2"></i> Dashboard
                    </a>

                    <a href="volunteers"
                       class="nav-link text-dark <?= navClass('volunteers', $currentPage) ?>">
                        <i class="bi bi-people me-2"></i> Volunteers
                    </a>

                    <a href="donations"
   class="nav-link text-dark <?= navClass('donations', $currentPage) ?>">
    <i class="bi bi-cash-coin me-2"></i> Donations
</a>

<a href="blogs"
   class="nav-link text-dark <?= navClass('blogs', $currentPage) ?>">
    <i class="bi bi-journal-richtext me-2"></i> Blogs
</a>

<a href="contact-messages"
   class="nav-link text-dark <?= navClass('contact-messages', $currentPage) ?>">
    <i class="bi bi-envelope-paper me-2"></i> Contact Messages
</a>
<a href="qr-code"
   class="nav-link text-dark <?= navClass('qr-code', $currentPage) ?>">

    <i class="bi bi-qr-code me-2"></i>

    Payment QR Code

</a>
<a href="logout" class="nav-link text-danger">
    <i class="bi bi-box-arrow-right me-2"></i> Logout
</a>

                </nav>

                <hr>

                
            </div>
        </aside>
