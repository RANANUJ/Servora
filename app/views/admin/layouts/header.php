
<?php

$pageTitle = $pageTitle ?? 'Admin Dashboard';
$activePage = $activePage ?? 'overview';
$adminName = $_SESSION['user_name'] ?? 'Administrator';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Servora Admin
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        :root {
            --safety-red: #D21216;
            --deep-navy: #0E1A30;
            --soft-coral: #EF988F;
            --clean-white: #FFFFFF;
            --page-bg: #F4F2EE;
            --text-dark: #17243A;
            --text-muted: #718096;
            --border-color: #E8E5DF;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--page-bg);
            color: var(--text-dark);
        }

        body {
            overflow: hidden;
        }

        /* =====================================================
           MAIN DASHBOARD STRUCTURE
        ===================================================== */

        .admin-shell {
            min-height: 100vh;
            height: 100vh;
            height: 100dvh;
        }

        /* =====================================================
           ADMIN SIDEBAR
           Logo and logout remain fixed.
           Only the navigation menu scrolls.
        ===================================================== */

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;

            width: 255px;
            height: 100vh;
            height: 100dvh;

            display: flex;
            flex-direction: column;

            padding: 22px 18px;

            background: var(--deep-navy);
            color: var(--clean-white);

            overflow: hidden;
        }

        /* Sidebar logo */

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 10px;

            flex-shrink: 0;

            padding: 0 10px;
            margin-bottom: 25px;

            color: var(--clean-white);
            text-decoration: none;

            font-size: 25px;
            font-weight: 800;
        }

        .admin-brand > i {
            flex-shrink: 0;
        }

        .admin-brand span {
            color: var(--safety-red);
        }

        /* Admin menu heading */

        .admin-menu-label {
            flex-shrink: 0;

            padding: 0 12px;
            margin-bottom: 12px;

            color: #9CA9BB;

            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        /* Navigation scroll area */

        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;

            flex: 1 1 auto;
            min-height: 0;
            width: 100%;

            overflow-y: auto;
            overflow-x: hidden;

            padding-bottom: 10px;

            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .admin-nav::-webkit-scrollbar {
            display: none;
            width: 0;
        }

        /* Navigation links */

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 13px;

            flex-shrink: 0;

            min-height: 48px;
            padding: 9px 12px;

            border-radius: 9px;

            color: #D6DCE6;
            text-decoration: none;

            font-size: 12.5px;
            font-weight: 600;

            transition: background 0.2s ease, color 0.2s ease;
        }

        .admin-nav-link i {
            flex-shrink: 0;
            font-size: 18px;
        }

        .admin-nav-link span {
            min-width: 0;
        }

        .admin-nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--clean-white);
        }

        .admin-nav-link.active {
            background: var(--safety-red);
            color: var(--clean-white);
        }

        /* =====================================================
           FIXED LOGOUT AREA
        ===================================================== */

        .admin-sidebar-bottom {
            flex: 0 0 auto;
            flex-shrink: 0;

            width: 100%;

            margin-top: auto;
            padding-top: 12px;

            border-top: 1px solid rgba(255, 255, 255, 0.12);

            background: var(--deep-navy);
        }

        .admin-logout {
            display: flex;
            align-items: center;
            gap: 13px;

            min-height: 48px;
            padding: 12px 14px;

            border-radius: 9px;

            color: #F2B5B5;
            text-decoration: none;

            font-size: 14px;
            font-weight: 600;

            transition: background 0.2s ease, color 0.2s ease;
        }

        .admin-logout i {
            flex-shrink: 0;
        }

        .admin-logout:hover {
            background: rgba(210, 18, 22, 0.18);
            color: #FFFFFF;
        }

        /* =====================================================
           MAIN CONTENT
        ===================================================== */

        .admin-main {
            min-height: 100vh;
            height: 100vh;
            height: 100dvh;

            margin-left: 255px;

            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Topbar */

        .admin-topbar {
            min-height: 78px;

            padding: 18px 32px;

            background: var(--clean-white);
            border-bottom: 1px solid var(--border-color);

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .admin-topbar h1 {
            margin: 0;

            font-size: 21px;
            font-weight: 800;
        }

        .admin-topbar small {
            color: var(--text-muted);
        }

        /* Admin user information */

        .admin-user {
            display: flex;
            align-items: center;
            gap: 10px;

            font-size: 14px;
            font-weight: 700;
        }

        .admin-user-icon {
            width: 38px;
            height: 38px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #FCE7E6;
            color: var(--safety-red);

            font-size: 17px;
        }

        /* Page content */

        .admin-content {
            padding: 30px 32px;
        }

        /* =====================================================
           SHARED DASHBOARD STYLES
        ===================================================== */

        .admin-card {
            background: var(--clean-white);
            border: 1px solid var(--border-color);
            border-radius: 13px;
            padding: 22px;
        }

        .admin-section-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .admin-muted {
            color: var(--text-muted);
            font-size: 13px;
        }

        /* =====================================================
           LOGOUT CONFIRMATION POPUP
        ===================================================== */

        .admin-logout-modal .modal-content {
            border: none;
            border-radius: 18px;
            overflow: hidden;

            box-shadow: 0 15px 50px rgba(14, 26, 48, 0.18);
        }

        .admin-logout-modal .modal-body {
            padding: 32px 26px;
        }

        .admin-logout-icon {
            width: 65px;
            height: 65px;

            border-radius: 50%;

            background: #FCE7E6;
            color: var(--safety-red);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 27px;

            margin: 0 auto 18px;
        }

        .admin-logout-modal h5 {
            color: var(--deep-navy);
            font-size: 19px;
            font-weight: 800;
        }

        .admin-logout-modal p {
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .admin-logout-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .admin-logout-cancel,
        .admin-logout-confirm {
            flex: 1;

            padding: 11px 12px;

            border-radius: 9px;

            font-size: 13px;
            font-weight: 700;

            text-decoration: none;
            text-align: center;

            transition: 0.2s ease;
        }

        .admin-logout-cancel {
            background: #F4F2EE;
            border: 1px solid var(--border-color);
            color: var(--deep-navy);
        }

        .admin-logout-cancel:hover {
            background: #EAE7E0;
            color: var(--deep-navy);
        }

        .admin-logout-confirm {
            background: var(--safety-red);
            border: 1px solid var(--safety-red);
            color: #FFFFFF;
        }

        .admin-logout-confirm:hover {
            background: #AD1014;
            border-color: #AD1014;
            color: #FFFFFF;
        }

        /* =====================================================
           COMPACT SIDEBAR ON SMALLER SCREENS
        ===================================================== */

        @media (max-width: 768px) {

            .admin-sidebar {
                width: 76px;

                padding: 18px 10px;

                align-items: center;
            }

            .admin-brand {
                justify-content: center;

                width: 100%;

                padding: 0;
                margin-bottom: 25px;

                font-size: 20px;
            }

            .admin-brand .brand-text,
            .admin-menu-label,
            .admin-nav-link span,
            .admin-logout span {
                display: none;
            }

            .admin-nav,
            .admin-sidebar-bottom {
                width: 100%;
            }

            .admin-nav-link,
            .admin-logout {
                justify-content: center;
                padding: 13px 5px;
            }

            .admin-nav-link i,
            .admin-logout i {
                font-size: 20px;
            }

            .admin-main {
                margin-left: 76px;
            }

            .admin-topbar {
                padding: 16px 18px;
            }

            .admin-content {
                padding: 22px 18px;
            }
        }

        /* =====================================================
           VERY SMALL SCREENS
        ===================================================== */

        @media (max-width: 480px) {

            .admin-topbar h1 {
                font-size: 17px;
            }

            .admin-user-name {
                display: none;
            }

            .admin-logout-actions {
                flex-direction: column;
            }

            .admin-content {
                padding: 16px 12px;
            }

        }

        /* =====================================================
           SHORT SCREEN HEIGHT
           Keep logo and logout visible.
           Allow menu to use remaining height.
        ===================================================== */

        @media (max-height: 650px) {

            .admin-sidebar {
                padding-top: 12px;
                padding-bottom: 12px;
            }

            .admin-brand {
                margin-bottom: 12px;
                font-size: 22px;
            }

            .admin-menu-label {
                margin-bottom: 7px;
            }

            .admin-nav {
                gap: 3px;
            }

            .admin-nav-link {
                min-height: 40px;
                padding-top: 7px;
                padding-bottom: 7px;
            }

            .admin-sidebar-bottom {
                padding-top: 7px;
            }

            .admin-logout {
                min-height: 40px;
                padding-top: 8px;
                padding-bottom: 8px;
            }

        }

    </style>

</head>

<body>

<div class="admin-shell">

    <!-- Admin Sidebar -->

    <aside class="admin-sidebar">

        <a href="<?= APP_URL ?>/admin/dashboard" class="admin-brand">

            <i class="bi bi-geo-alt-fill"></i>

            <span class="brand-text">servora<span>.</span></span>

        </a>

        <div class="admin-menu-label">
            ADMIN MENU
        </div>

        <nav class="admin-nav">

            <a href="<?= APP_URL ?>/admin/dashboard"
               class="admin-nav-link <?= $activePage === 'overview' ? 'active' : '' ?>"
               title="Overview">

                <i class="bi bi-grid-1x2-fill"></i>
                <span>Overview</span>

            </a>

            <a href="<?= APP_URL ?>/admin/provider-applications"
               class="admin-nav-link <?= $activePage === 'applications' ? 'active' : '' ?>"
               title="Provider Applications">

                <i class="bi bi-person-check-fill"></i>
                <span>Provider Applications</span>

            </a>

            <a href="<?= APP_URL ?>/admin/users"
               class="admin-nav-link <?= $activePage === 'users' ? 'active' : '' ?>"
               title="User Management">

                <i class="bi bi-people-fill"></i>
                <span>User Management</span>

            </a>

            <a href="<?= APP_URL ?>/admin/providers"
               class="admin-nav-link <?= $activePage === 'providers' ? 'active' : '' ?>"
               title="Provider Management">

                <i class="bi bi-briefcase-fill"></i>
                <span>Provider Management</span>

            </a>

            <a href="<?= APP_URL ?>/admin/categories"
               class="admin-nav-link <?= $activePage === 'categories' ? 'active' : '' ?>"
               title="Category Management">

                <i class="bi bi-grid-fill"></i>
                <span>Category Management</span>

            </a>

            <a href="<?= APP_URL ?>/admin/services"
               class="admin-nav-link <?= $activePage === 'services' ? 'active' : '' ?>"
               title="Service Management">

                <i class="bi bi-tools"></i>
                <span>Service Management</span>

            </a>

            <a href="<?= APP_URL ?>/admin/bookings"
               class="admin-nav-link <?= $activePage === 'bookings' ? 'active' : '' ?>"
               title="Booking Management">

                <i class="bi bi-calendar-check-fill"></i>
                <span>Booking Management</span>

            </a>

            <a href="<?= APP_URL ?>/admin/reviews"
               class="admin-nav-link <?= $activePage === 'reviews' ? 'active' : '' ?>"
               title="Review Management">

                <i class="bi bi-star-fill"></i>
                <span>Review Management</span>

            </a>

            <a href="<?= APP_URL ?>/admin/messages"
               class="admin-nav-link <?= $activePage === 'messages' ? 'active' : '' ?>"
               title="Contact Messages">

                <i class="bi bi-envelope-fill"></i>
                <span>Contact Messages</span>

            </a>

            <a href="<?= APP_URL ?>/admin/reports"
               class="admin-nav-link <?= $activePage === 'reports' ? 'active' : '' ?>"
               title="Reports & Analytics">

                <i class="bi bi-bar-chart-fill"></i>
                <span>Reports &amp; Analytics</span>

            </a>

            <a href="<?= APP_URL ?>/admin/notifications"
               class="admin-nav-link <?= $activePage === 'notifications' ? 'active' : '' ?>"
               title="Notifications">

                <i class="bi bi-bell-fill"></i>
                <span>Notifications</span>

            </a>

            <a href="<?= APP_URL ?>/admin/settings"
               class="admin-nav-link <?= $activePage === 'settings' ? 'active' : '' ?>"
               title="Admin Settings">

                <i class="bi bi-gear-fill"></i>
                <span>Admin Settings</span>

            </a>

        </nav>

        <!-- Sidebar Logout -->

        <div class="admin-sidebar-bottom">

            <a href="<?= APP_URL ?>/logout"
               class="admin-logout"
               title="Logout"
               data-admin-logout>

                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>

            </a>

        </div>

    </aside>


    <!-- Main Admin Content -->

    <main class="admin-main">

        <!-- Topbar -->

        <header class="admin-topbar">

            <div>

                <h1>
                    <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <small>
                    Manage your Servora platform
                </small>

            </div>

            <div class="admin-user">

                <div class="admin-user-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <span class="admin-user-name">
                    <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?>
                </span>

            </div>

        </header>


        <!-- Page Content -->

        <div class="admin-content">


<!-- Admin Logout Confirmation Modal -->

<div class="modal fade admin-logout-modal"
     id="adminLogoutModal"
     tabindex="-1"
     aria-labelledby="adminLogoutModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-sm">

        <div class="modal-content">

            <div class="modal-body text-center">

                <div class="admin-logout-icon">

                    <i class="bi bi-box-arrow-right"></i>

                </div>

                <h5 id="adminLogoutModalLabel" class="mb-2">
                    Log out of Servora?
                </h5>

                <p class="mb-4">
                    Are you sure you want to log out of your account?
                </p>

                <div class="admin-logout-actions">

                    <!-- Cancel logout -->

                    <button type="button"
                            class="admin-logout-cancel"
                            data-bs-dismiss="modal">

                        Stay logged in

                    </button>

                    <!-- Confirm logout -->

                    <a href="<?= APP_URL ?>/logout"
                       class="admin-logout-confirm">

                        Yes, log out

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Logout Confirmation JavaScript -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const logoutLink = document.querySelector('[data-admin-logout]');

    const logoutModalElement = document.getElementById('adminLogoutModal');

    if (!logoutLink || !logoutModalElement) {
        return;
    }

    logoutLink.addEventListener('click', function (event) {

        event.preventDefault();

        if (typeof bootstrap !== 'undefined') {

            const logoutModal =
                bootstrap.Modal.getOrCreateInstance(logoutModalElement);

            logoutModal.show();

        } else {

            if (confirm('Are you sure you want to log out of Servora?')) {
                window.location.href = logoutLink.href;
            }

        }

    });

});

</script>
