

<?php

$pageTitle = $pageTitle ?? 'Admin Dashboard';
$activePage = $activePage ?? 'overview';

$adminName = $_SESSION['user_name'] ?? 'Administrator';

$adminCsrfToken = Csrf::token();

$adminProfileImage = null;

try {
    $adminUser = (new User())->findById(
        (int) ($_SESSION['user_id'] ?? 0)
    );

    if (
        $adminUser &&
        ($adminUser['role'] ?? '') === 'admin' &&
        !empty($adminUser['profile_image'])
    ) {
        $adminProfileImage = APP_URL . '/'
            . ltrim($adminUser['profile_image'], '/');
    }

    if ($adminUser && !empty($adminUser['name'])) {
        $adminName = $adminUser['name'];
    }

} catch (Throwable $e) {
    error_log('Admin header profile lookup error: ' . $e->getMessage());
}

$adminInitial = strtoupper(
    substr(trim($adminName), 0, 1)
);

if ($adminInitial === '') {
    $adminInitial = 'A';
}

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

        .admin-shell {
            min-height: 100vh;
            height: 100vh;
            height: 100dvh;
        }

        /* SIDEBAR */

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

        .admin-menu-label {
            flex-shrink: 0;

            padding: 0 12px;
            margin-bottom: 12px;

            color: #9CA9BB;

            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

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

        /* SIDEBAR LOGOUT */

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

        .admin-logout:hover {
            background: rgba(210, 18, 22, 0.18);
            color: #FFFFFF;
        }

        /* MAIN CONTENT */

        .admin-main {
            min-height: 100vh;
            height: 100vh;
            height: 100dvh;

            margin-left: 255px;

            overflow-y: auto;
            overflow-x: hidden;
        }

        /* TOPBAR */

       /* TOPBAR */
.admin-topbar {
    min-height: 78px;
    padding: 18px 32px;

    background: var(--clean-white);
    border-bottom: 1px solid var(--border-color);

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;

    position: sticky;
    top: 0;
    z-index: 100;
}

        .admin-topbar h1 {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
        }

        .admin-topbar small {
            color: var(--text-muted);
        }

        .admin-topbar-actions {
            display: flex;
            align-items: center;
            gap: 22px;
        }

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


/* ADMIN PROFILE PHOTO */

.admin-user {
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-user-photo-button {
    width: 40px;
    height: 40px;
    min-width: 40px;
    padding: 0;
    border: 2px solid #FCE7E6;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #FCE7E6;
    color: var(--safety-red);
    font-size: 16px;
    font-weight: 800;
    cursor: pointer;
}

.admin-user-photo-button img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    border-radius: 50%;
}

.admin-user-photo-button:hover {
    border-color: var(--safety-red);
}

.admin-user-name {
    color: var(--deep-navy);
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}

.admin-user-name:hover {
    color: var(--safety-red);
}

/* ADMIN PHOTO MODAL */

.admin-photo-modal .modal-content {
    border: 0;
    border-radius: 17px;
    overflow: hidden;
    font-family: 'DM Sans', sans-serif;
}

.admin-photo-modal .modal-header {
    padding: 19px 22px;
    border-bottom: 1px solid #F0EEEA;
}

.admin-photo-modal .modal-title {
    color: #0E1A30;
    font-size: 16px;
    font-weight: 800;
}

.admin-photo-modal .modal-body {
    padding: 25px 22px;
    text-align: center;
}

.admin-photo-preview {
    width: 125px;
    height: 125px;
    margin: 0 auto 15px;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #FCE7E6;
    color: #D21216;
    font-size: 40px;
    font-weight: 800;
}

.admin-photo-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.admin-photo-modal-name {
    margin-bottom: 5px;
    color: #0E1A30;
    font-size: 16px;
    font-weight: 800;
}

.admin-photo-modal-description {
    margin-bottom: 20px;
    color: #718096;
    font-size: 12px;
}

.admin-photo-modal-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.admin-photo-modal-actions .btn {
    min-width: 125px;
    border-radius: 9px;
    padding: 10px 14px;
    font-size: 12px;
    font-weight: 700;
}

.admin-photo-edit-button {
    background: #D21216;
    color: #FFFFFF;
    border-color: #D21216;
}

.admin-photo-edit-button:hover {
    background: #B90F13;
    color: #FFFFFF;
    border-color: #B90F13;
}

.admin-photo-delete-button {
    background: #FFFFFF;
    color: #D21216;
    border: 1px solid #E8E5DF;
}

.admin-photo-delete-button:hover {
    background: #FFF2F2;
    color: #B90F13;
    border-color: #D21216;
}

#adminPhotoModalFeedback {
    margin-top: 14px;
    font-size: 12px;
}

@media (max-width: 575px) {
    .admin-photo-modal-actions {
        flex-direction: column;
    }

    .admin-photo-modal-actions .btn {
        width: 100%;
    }
}

        /* NOTIFICATION BELL */

        .admin-notification-wrapper {
            position: relative;
        }

        .admin-notification-bell {
            width: 42px;
            height: 42px;

            border: 1px solid var(--border-color);
            border-radius: 11px;

            background: #FFFFFF;
            color: var(--deep-navy);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 19px;

            position: relative;

            transition: 0.2s ease;
        }

        .admin-notification-bell:hover,
        .admin-notification-bell.active {
            background: #FCE7E6;
            border-color: #F3C3C1;
            color: var(--safety-red);
        }

        .admin-notification-count {
            position: absolute;
            top: -6px;
            right: -6px;

            min-width: 19px;
            height: 19px;

            padding: 0 5px;

            border: 2px solid #FFFFFF;
            border-radius: 20px;

            background: var(--safety-red);
            color: #FFFFFF;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 10px;
            font-weight: 800;
        }

        .admin-notification-count:empty,
        .admin-notification-count.hidden {
            display: none;
        }

        /* NOTIFICATION POPUP */

        .admin-notification-popup {
            position: absolute;
            top: calc(100% + 15px);
            right: -10px;

            width: 370px;
            max-width: calc(100vw - 30px);
            max-height: 480px;

            display: none;
            flex-direction: column;

            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 14px;

            box-shadow: 0 14px 40px rgba(14, 26, 48, 0.16);

            overflow: hidden;
            z-index: 1200;
        }

        .admin-notification-popup.show {
            display: flex;
        }

        .admin-notification-header {
            padding: 17px 18px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            border-bottom: 1px solid var(--border-color);
        }

        .admin-notification-header h6 {
            margin: 0;

            color: var(--deep-navy);
            font-size: 15px;
            font-weight: 800;
        }

        .admin-notification-header span {
            color: var(--text-muted);
            font-size: 11px;
        }

        .admin-notification-list {
            overflow-y: auto;
            max-height: 350px;
        }

        .admin-notification-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;

            width: 100%;
            padding: 15px 17px;

            border: 0;
            border-bottom: 1px solid #F0EEE9;

            background: #FFFFFF;
            text-align: left;

            cursor: pointer;
            transition: background 0.2s ease;
        }

        .admin-notification-item:hover {
            background: #FAF8F5;
        }

        .admin-notification-item.unread {
            background: #FFF9F8;
        }

        .admin-notification-item.unread:hover {
            background: #FFF1EF;
        }

        .admin-notification-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;

            border-radius: 10px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #FCE7E6;
            color: var(--safety-red);

            font-size: 16px;
        }

        .admin-notification-details {
            min-width: 0;
            flex: 1;
        }

        .admin-notification-title {
            display: block;

            margin-bottom: 4px;

            color: var(--deep-navy);
            font-size: 12.5px;
            font-weight: 800;
        }

        .admin-notification-message {
            display: block;

            color: #667085;
            font-size: 11.5px;
            line-height: 1.5;

            overflow-wrap: anywhere;
        }

        .admin-notification-time {
            display: block;
            margin-top: 6px;

            color: #9AA3AF;
            font-size: 10.5px;
        }

        .admin-notification-unread-dot {
            width: 7px;
            height: 7px;
            flex-shrink: 0;

            margin-top: 5px;

            border-radius: 50%;
            background: var(--safety-red);
        }

        .admin-notification-delete {
            width: 27px;
            height: 27px;
            flex-shrink: 0;

            border: 0;
            border-radius: 7px;

            background: transparent;
            color: #A0A7B1;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-notification-delete:hover {
            background: #FCE7E6;
            color: var(--safety-red);
        }

        .admin-notification-empty {
            padding: 35px 20px;
            text-align: center;
            color: var(--text-muted);
        }

        .admin-notification-empty i {
            display: block;
            margin-bottom: 10px;

            color: #C5CBD3;
            font-size: 28px;
        }

        .admin-notification-empty p {
            margin: 0;
            font-size: 12px;
        }

        .admin-notification-footer {
            padding: 12px 16px;
            border-top: 1px solid var(--border-color);
            text-align: center;
        }

        .admin-notification-footer a {
            color: var(--safety-red);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .admin-notification-footer a:hover {
            color: #AD1014;
        }

        /* PAGE CONTENT */

        .admin-content {
            padding: 30px 32px;
        }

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

        /* LOGOUT MODAL */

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

        /* RESPONSIVE */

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

            .admin-topbar-actions {
                gap: 12px;
            }

        }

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

            .admin-notification-popup {
                position: fixed;
                top: 72px;
                right: 12px;
                width: 350px;
            }

        }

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

    <!-- ADMIN SIDEBAR -->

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

            <a href="<?= APP_URL ?>/admin/settings"
               class="admin-nav-link <?= $activePage === 'settings' ? 'active' : '' ?>"
               title="Admin Settings">
                <i class="bi bi-gear-fill"></i>
                <span>Admin Settings</span>
            </a>

        </nav>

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


    <!-- MAIN ADMIN CONTENT -->

    <main class="admin-main">

        <!-- TOPBAR -->

        <header class="admin-topbar">

            <div>
                <h1>
                    <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <small>Manage your Servora platform</small>
            </div>

            <div class="admin-topbar-actions">

                <!-- NOTIFICATION BELL -->

                <div class="admin-notification-wrapper" id="adminNotificationWrapper">

                    <button type="button"
                            class="admin-notification-bell"
                            id="adminNotificationBell"
                            aria-label="Notifications"
                            aria-expanded="false">

                        <i class="bi bi-bell-fill"></i>

                        <span class="admin-notification-count hidden"
                              id="adminNotificationCount"></span>

                    </button>


                    <!-- NOTIFICATION POPUP -->

                    <div class="admin-notification-popup"
                         id="adminNotificationPopup">

                        <div class="admin-notification-header">

                            <div>
                                <h6>Notifications</h6>
                                <span id="adminNotificationSubtitle">
                                    Your latest platform activity
                                </span>
                            </div>

                            <span id="adminNotificationHeaderCount"></span>

                        </div>

                        <div class="admin-notification-list"
                             id="adminNotificationList">

                            <div class="admin-notification-empty">
                                <i class="bi bi-bell"></i>
                                <p>Loading notifications...</p>
                            </div>

                        </div>

                        <div class="admin-notification-footer">

                            <a href="<?= APP_URL ?>/admin/notifications">
                                View all notifications
                            </a>

                        </div>

                    </div>

                </div>


                <!-- ADMIN PROFILE -->

               
<div class="admin-user">

    <!-- Clicking the photo opens photo actions. -->
    <button
        type="button"
        class="admin-user-photo-button"
        data-bs-toggle="modal"
        data-bs-target="#adminPhotoActionsModal"
        aria-label="Manage administrator profile photo"
    >

        <?php if ($adminProfileImage): ?>

            <img
                src="<?= htmlspecialchars($adminProfileImage, ENT_QUOTES, 'UTF-8') ?>"
                alt="Administrator profile photo"
                id="adminHeaderProfileImage"
            >

        <?php else: ?>

            <span id="adminHeaderProfileInitial">
                <?= htmlspecialchars($adminInitial, ENT_QUOTES, 'UTF-8') ?>
            </span>

        <?php endif; ?>

    </button>


    <!-- Clicking the name opens Admin Settings. -->
    <a
        href="<?= APP_URL ?>/admin/settings"
        class="admin-user-name"
    >
        <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?>
    </a>

</div>


            </div>

        </header>


<!-- ADMIN PROFILE PHOTO ACTIONS MODAL -->

<div
    class="modal fade admin-photo-modal"
    id="adminPhotoActionsModal"
    tabindex="-1"
    aria-labelledby="adminPhotoActionsTitle"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered modal-sm">

        <div class="modal-content">

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="adminPhotoActionsTitle"
                >
                    Profile Photo
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>


            <div class="modal-body">

                <div class="admin-photo-preview" id="adminPhotoModalPreview">

                    <?php if ($adminProfileImage): ?>

                        <img
                            src="<?= htmlspecialchars($adminProfileImage, ENT_QUOTES, 'UTF-8') ?>"
                            alt="Administrator profile photo"
                        >

                    <?php else: ?>

                        <?= htmlspecialchars($adminInitial, ENT_QUOTES, 'UTF-8') ?>

                    <?php endif; ?>

                </div>


                <div class="admin-photo-modal-name">
                    <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?>
                </div>


                <p class="admin-photo-modal-description">
                    Manage your administrator profile photo.
                </p>


                <input
                    type="file"
                    id="adminPhotoFileInput"
                    accept="image/jpeg,image/png,image/webp"
                    hidden
                >


                <div class="admin-photo-modal-actions">

                    <button
                        type="button"
                        class="btn admin-photo-edit-button"
                        id="adminPhotoEditButton"
                    >
                        <i class="bi bi-camera me-1"></i>
                        Edit Photo
                    </button>


                    <button
                        type="button"
                        class="btn admin-photo-delete-button"
                        id="adminPhotoDeleteButton"
                        <?= !$adminProfileImage ? 'hidden' : '' ?>
                    >
                        <i class="bi bi-trash3 me-1"></i>
                        Delete Photo
                    </button>

                </div>


                <div
                    id="adminPhotoModalFeedback"
                    role="status"
                    aria-live="polite"
                ></div>

            </div>

        </div>

    </div>

</div>

        <!-- PAGE CONTENT -->

        <div class="admin-content">


<!-- ADMIN LOGOUT CONFIRMATION MODAL -->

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

                    <button type="button"
                            class="admin-logout-cancel"
                            data-bs-dismiss="modal">
                        Stay logged in
                    </button>

                    <a href="<?= APP_URL ?>/logout"
                       class="admin-logout-confirm">
                        Yes, log out
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {


    /* =====================================================
       ADMIN PROFILE PHOTO ACTIONS
    ===================================================== */

    const adminPhotoInput =
        document.getElementById('adminPhotoFileInput');

    const adminPhotoEditButton =
        document.getElementById('adminPhotoEditButton');

    const adminPhotoDeleteButton =
        document.getElementById('adminPhotoDeleteButton');

    const adminPhotoPreview =
        document.getElementById('adminPhotoModalPreview');

    const adminPhotoFeedback =
        document.getElementById('adminPhotoModalFeedback');

    const adminHeaderPhotoButton =
        document.querySelector('.admin-user-photo-button');

    const adminPhotoCsrfToken =
        <?= json_encode($adminCsrfToken) ?>;

    const adminPhotoUploadUrl =
        <?= json_encode(APP_URL . '/admin/settings/profile/upload-image') ?>;

    const adminPhotoDeleteUrl =
        <?= json_encode(APP_URL . '/admin/settings/profile/delete-image') ?>;


    function updateAdminPhotoDisplays(imageUrl) {

        if (imageUrl) {

            adminPhotoPreview.innerHTML =
                '<img src="' + imageUrl + '" alt="Administrator profile photo">';

            if (adminHeaderPhotoButton) {
                adminHeaderPhotoButton.innerHTML =
                    '<img src="' + imageUrl + '" alt="Administrator profile photo" id="adminHeaderProfileImage">';
            }

            if (adminPhotoDeleteButton) {
                adminPhotoDeleteButton.hidden = false;
            }

        } else {

            const initial =
                <?= json_encode($adminInitial) ?>;

            adminPhotoPreview.textContent = initial;

            if (adminHeaderPhotoButton) {
                adminHeaderPhotoButton.textContent = initial;
            }

            if (adminPhotoDeleteButton) {
                adminPhotoDeleteButton.hidden = true;
            }

        }

    }


    if (adminPhotoEditButton && adminPhotoInput) {

        adminPhotoEditButton.addEventListener('click', function () {
            adminPhotoInput.click();
        });

    }


    if (adminPhotoInput) {

        adminPhotoInput.addEventListener('change', async function () {

            const file = adminPhotoInput.files[0];

            if (!file) {
                return;
            }

            if (file.size > 2 * 1024 * 1024) {

                adminPhotoFeedback.textContent =
                    'Image size must not exceed 2 MB.';

                adminPhotoFeedback.style.color = '#D21216';

                adminPhotoInput.value = '';

                return;
            }

            const formData = new FormData();

            formData.append('profile_image', file);
            formData.append('csrf_token', adminPhotoCsrfToken);

            adminPhotoEditButton.disabled = true;

            adminPhotoFeedback.textContent = 'Uploading photo...';
            adminPhotoFeedback.style.color = '#718096';

            try {

                const response = await fetch(adminPhotoUploadUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(
                        result.message || 'Unable to upload profile photo.'
                    );
                }

                updateAdminPhotoDisplays(result.image);

                adminPhotoFeedback.textContent =
                    result.message || 'Profile photo updated successfully.';

                adminPhotoFeedback.style.color = '#198754';

                adminPhotoInput.value = '';

            } catch (error) {

                adminPhotoFeedback.textContent = error.message;
                adminPhotoFeedback.style.color = '#D21216';

            } finally {

                adminPhotoEditButton.disabled = false;

            }

        });

    }


    if (adminPhotoDeleteButton) {

        adminPhotoDeleteButton.addEventListener('click', async function () {

            if (!confirm('Are you sure you want to delete your profile photo?')) {
                return;
            }

            const formData = new FormData();

            formData.append('csrf_token', adminPhotoCsrfToken);

            adminPhotoDeleteButton.disabled = true;

            adminPhotoFeedback.textContent = 'Deleting photo...';
            adminPhotoFeedback.style.color = '#718096';

            try {

                const response = await fetch(adminPhotoDeleteUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(
                        result.message || 'Unable to delete profile photo.'
                    );
                }

                updateAdminPhotoDisplays(null);

                adminPhotoFeedback.textContent =
                    result.message || 'Profile photo deleted successfully.';

                adminPhotoFeedback.style.color = '#198754';

            } catch (error) {

                adminPhotoFeedback.textContent = error.message;
                adminPhotoFeedback.style.color = '#D21216';

            } finally {

                adminPhotoDeleteButton.disabled = false;

            }

        });

    }

    /* =====================================================
       LOGOUT CONFIRMATION
    ===================================================== */

    const logoutLink = document.querySelector('[data-admin-logout]');
    const logoutModalElement = document.getElementById('adminLogoutModal');

    if (logoutLink && logoutModalElement) {

        logoutLink.addEventListener('click', function (event) {

            event.preventDefault();

            if (typeof bootstrap !== 'undefined') {

                const logoutModal =
                    bootstrap.Modal.getOrCreateInstance(logoutModalElement);

                logoutModal.show();

            } else if (confirm('Are you sure you want to log out of Servora?')) {

                window.location.href = logoutLink.href;

            }

        });

    }


    /* =====================================================
       ADMIN NOTIFICATION POPUP
    ===================================================== */

    const notificationWrapper =
        document.getElementById('adminNotificationWrapper');

    const notificationBell =
        document.getElementById('adminNotificationBell');

    const notificationPopup =
        document.getElementById('adminNotificationPopup');

    const notificationList =
        document.getElementById('adminNotificationList');

    const notificationCount =
        document.getElementById('adminNotificationCount');

    const notificationHeaderCount =
        document.getElementById('adminNotificationHeaderCount');

    const appUrl = <?= json_encode(rtrim(APP_URL, '/')) ?>;

    const csrfToken = <?= json_encode($adminCsrfToken) ?>;

    const feedUrl = appUrl + '/admin/notifications/feed';
    const readUrl = appUrl + '/admin/notifications/popup/read';
    const deleteUrl = appUrl + '/admin/notifications/popup/delete';

    let notificationItems = [];
    let notificationUnreadCount = 0;


    /* Notification destinations */

    const notificationDestinations = {
        'New Customer Registered': appUrl + '/admin/users',

        'New Provider Application': appUrl + '/admin/provider-applications',

        'Provider Application Resubmitted': appUrl + '/admin/provider-applications',

        'New Service Created': appUrl + '/admin/services',

        'New Help & Support Request': appUrl + '/admin/messages',

        'New Contact Us Message': appUrl + '/admin/messages'
    };


    /* Notification icons */

    const notificationIcons = {
        'New Customer Registered': 'bi-person-plus-fill',

        'New Provider Application': 'bi-person-check-fill',

        'Provider Application Resubmitted': 'bi-arrow-repeat',

        'New Service Created': 'bi-tools',

        'New Help & Support Request': 'bi-headset',

        'New Contact Us Message': 'bi-envelope-fill'
    };


    function escapeHtml(value) {

        return String(value ?? '').replace(/[&<>"']/g, function (character) {

            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[character];

        });

    }


    function formatNotificationTime(value) {

        if (!value) {
            return 'Recently';
        }

        const date = new Date(String(value).replace(' ', 'T'));

        if (Number.isNaN(date.getTime())) {
            return 'Recently';
        }

        return date.toLocaleString([], {
            day: 'numeric',
            month: 'short',
            hour: '2-digit',
            minute: '2-digit'
        });

    }


    function updateNotificationCount(count) {

        notificationUnreadCount = Number(count) || 0;

        if (notificationUnreadCount > 0) {

            notificationCount.textContent =
                notificationUnreadCount > 99 ? '99+' : notificationUnreadCount;

            notificationCount.classList.remove('hidden');

        } else {

            notificationCount.textContent = '';
            notificationCount.classList.add('hidden');

        }

        notificationHeaderCount.textContent =
            notificationUnreadCount > 0
                ? notificationUnreadCount + ' unread'
                : 'All caught up';

        document.getElementById('adminNotificationSubtitle').textContent =
            notificationUnreadCount > 0
                ? 'You have new platform activity'
                : 'Your latest platform activity';

    }


    function showNotificationEmpty(message) {

        notificationList.innerHTML = `
            <div class="admin-notification-empty">
                <i class="bi bi-bell-slash"></i>
                <p>${escapeHtml(message)}</p>
            </div>
        `;

    }


    function renderNotifications(notifications) {

        notificationItems = Array.isArray(notifications)
            ? notifications
            : [];

        if (notificationItems.length === 0) {

            showNotificationEmpty('No platform notifications yet.');
            return;

        }

        notificationList.innerHTML = notificationItems.map(function (item) {

            const title = escapeHtml(item.title);
            const message = escapeHtml(item.message);
            const time = escapeHtml(formatNotificationTime(item.created_at));

            const icon =
                notificationIcons[item.title] || 'bi-bell-fill';

            const unread = Number(item.is_read) === 0;

            return `
                <div class="admin-notification-item ${unread ? 'unread' : ''}"
                     data-notification-id="${Number(item.id)}"
                     data-notification-title="${title}"
                     role="button"
                     tabindex="0">

                    <div class="admin-notification-icon">
                        <i class="bi ${icon}"></i>
                    </div>

                    <div class="admin-notification-details">

                        <span class="admin-notification-title">
                            ${title}
                        </span>

                        <span class="admin-notification-message">
                            ${message}
                        </span>

                        <span class="admin-notification-time">
                            ${time}
                        </span>

                    </div>

                    ${unread ? '<span class="admin-notification-unread-dot"></span>' : ''}

                    <button type="button"
                            class="admin-notification-delete"
                            data-delete-notification="${Number(item.id)}"
                            aria-label="Delete notification"
                            title="Delete notification">

                        <i class="bi bi-x-lg"></i>

                    </button>

                </div>
            `;

        }).join('');

    }


    async function loadNotifications() {

        try {

            const response = await fetch(feedUrl, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to load notifications.');
            }

            const data = await response.json();

            if (!data.success) {
                throw new Error(data.message || 'Unable to load notifications.');
            }

            updateNotificationCount(data.unread_count);
            renderNotifications(data.notifications);

        } catch (error) {

            console.error('Admin notification error:', error);

            if (notificationItems.length === 0) {
                showNotificationEmpty('Unable to load notifications.');
            }

        }

    }


    async function postNotificationAction(url, notificationId) {

        const formData = new URLSearchParams();

        formData.append('notification_id', notificationId);
        formData.append('csrf_token', csrfToken);

        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData.toString()
        });

        if (!response.ok) {
            throw new Error('Notification action failed.');
        }

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'Notification action failed.');
        }

        updateNotificationCount(data.unread_count);

        return data;

    }


    async function openNotification(notificationId, title) {

        const destination = notificationDestinations[title];

        if (!destination) {
            console.error('No destination configured for notification:', title);
            return;
        }

        try {

            await postNotificationAction(readUrl, notificationId);

        } catch (error) {

            console.error('Could not mark notification as read:', error);

        }

        window.location.href = destination;

    }


    async function deleteNotification(notificationId, itemElement) {

        try {

            await postNotificationAction(deleteUrl, notificationId);

            itemElement.remove();

            notificationItems = notificationItems.filter(function (item) {
                return Number(item.id) !== Number(notificationId);
            });

            if (notificationItems.length === 0) {
                showNotificationEmpty('No platform notifications yet.');
            }

        } catch (error) {

            console.error('Could not delete notification:', error);
            alert('Unable to delete this notification. Please try again.');

        }

    }


    /* Open and close popup */

    notificationBell.addEventListener('click', function (event) {

        event.stopPropagation();

        const isOpen = notificationPopup.classList.toggle('show');

        notificationBell.classList.toggle('active', isOpen);
        notificationBell.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        if (isOpen) {
            loadNotifications();
        }

    });


    document.addEventListener('click', function (event) {

        if (
            notificationWrapper &&
            !notificationWrapper.contains(event.target)
        ) {

            notificationPopup.classList.remove('show');
            notificationBell.classList.remove('active');
            notificationBell.setAttribute('aria-expanded', 'false');

        }

    });


    /* Click notification or delete it */

    notificationList.addEventListener('click', function (event) {

        const deleteButton = event.target.closest('[data-delete-notification]');

        if (deleteButton) {

            event.stopPropagation();

            const notificationId =
                Number(deleteButton.dataset.deleteNotification);

            const itemElement =
                deleteButton.closest('.admin-notification-item');

            if (notificationId && itemElement) {
                deleteNotification(notificationId, itemElement);
            }

            return;

        }

        const notificationItem =
            event.target.closest('.admin-notification-item');

        if (!notificationItem) {
            return;
        }

        const notificationId =
            Number(notificationItem.dataset.notificationId);

        const title =
            notificationItem.dataset.notificationTitle;

        if (notificationId && title) {
            openNotification(notificationId, title);
        }

    });


    /* Keyboard accessibility */

    notificationList.addEventListener('keydown', function (event) {

        if (
            event.key !== 'Enter' &&
            event.key !== ' '
        ) {
            return;
        }

        const notificationItem =
            event.target.closest('.admin-notification-item');

        if (!notificationItem) {
            return;
        }

        event.preventDefault();

        const notificationId =
            Number(notificationItem.dataset.notificationId);

        const title =
            notificationItem.dataset.notificationTitle;

        if (notificationId && title) {
            openNotification(notificationId, title);
        }

    });


    /* Initial unread count and periodic refresh */

    loadNotifications();

    window.setInterval(function () {
        loadNotifications();
    }, 30000);

});

</script>
