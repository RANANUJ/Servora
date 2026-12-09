
<?php

$user = $user ?? [];

$customerName = trim($user['name'] ?? 'Customer');

$customerInitial = strtoupper(substr($customerName, 0, 1));

$profileImage = !empty($user['profile_image'])
    ? APP_URL . '/' . ltrim($user['profile_image'], '/')
    : null;

$unreadNotifications = (int) ($unreadNotifications ?? 0);

$totalBookings = (int) ($totalBookings ?? count($bookings ?? []));

$activePage = $activePage ?? 'overview';

$pageTitle = $pageTitle ?? 'Overview';

$notificationCsrfToken = Csrf::token();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Manage your Servora bookings, reviews and account.">

    <meta
        name="csrf-token"
        content="<?= htmlspecialchars($notificationCsrfToken, ENT_QUOTES, 'UTF-8') ?>"
    >

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Servora
    </title>


    <!-- GOOGLE FONTS -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- BOOTSTRAP CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- BOOTSTRAP ICONS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >


    <!-- CUSTOMER DASHBOARD CSS -->

    <link
        rel="stylesheet"
        href="<?= APP_URL ?>/assets/css/customer-dashboard.css"
    >

</head>


<body class="customer-dashboard-body">


<div class="customer-dashboard-shell">


    <!-- =========================================
         CUSTOMER SIDEBAR
    ========================================== -->

    <aside class="customer-sidebar" id="customerSidebar">

        <a
            class="customer-sidebar-brand"
            href="<?= APP_URL ?>/dashboard"
            aria-label="Servora customer dashboard"
        >

            <span class="customer-brand-mark">
                <i class="bi bi-geo-alt-fill"></i>
            </span>

            <span>
                Servora<span class="brand-period">.</span>
            </span>

        </a>


        <div class="customer-sidebar-label">
            CUSTOMER MENU
        </div>


        <nav
            class="customer-sidebar-nav"
            aria-label="Customer dashboard navigation"
        >

            <!-- OVERVIEW -->

            <a
                class="customer-nav-link <?= $activePage === 'overview' ? 'active' : '' ?>"
                href="<?= APP_URL ?>/dashboard"
            >

                <i class="bi bi-grid-1x2"></i>

                <span>Overview</span>

            </a>


            <!-- SERVICES -->

            <a
                class="customer-nav-link <?= $activePage === 'services' ? 'active' : '' ?>"
                href="<?= APP_URL ?>/services"
            >

                <i class="bi bi-grid"></i>

                <span>Services</span>

            </a>


            <!-- MY BOOKINGS -->

            <a
                class="customer-nav-link <?= $activePage === 'bookings' ? 'active' : '' ?>"
                href="<?= APP_URL ?>/dashboard/bookings"
            >

                <i class="bi bi-calendar2-check"></i>

                <span>My Bookings</span>

                <span class="customer-nav-count">
                    <?= $totalBookings ?>
                </span>

            </a>


            <!-- MY REVIEWS -->

            <a
                class="customer-nav-link <?= $activePage === 'reviews' ? 'active' : '' ?>"
                href="<?= APP_URL ?>/dashboard/my-reviews"
            >

                <i class="bi bi-star"></i>

                <span>My Reviews</span>

            </a>


            <div class="customer-sidebar-divider"></div>


            <div class="customer-sidebar-label">
                ACCOUNT
            </div>


            <!-- PROFILE -->

            <a
                class="customer-nav-link <?= $activePage === 'profile' ? 'active' : '' ?>"
                href="<?= APP_URL ?>/dashboard/profile"
            >

                <i class="bi bi-person"></i>

                <span>My Profile</span>

            </a>


            <!-- ACCOUNT SETTINGS -->

            <a
                class="customer-nav-link <?= $activePage === 'settings' ? 'active' : '' ?>"
                href="<?= APP_URL ?>/dashboard/settings"
            >

                <i class="bi bi-gear"></i>

                <span>Account Settings</span>

            </a>


            <!-- HELP AND SUPPORT -->

            <a
                class="customer-nav-link <?= $activePage === 'support' ? 'active' : '' ?>"
                href="<?= APP_URL ?>/dashboard/help"
            >

                <i class="bi bi-headset"></i>

                <span>Help &amp; Support</span>

            </a>

        </nav>


        <!-- SIDEBAR LOGOUT -->

        <div class="customer-sidebar-bottom">

            <a
                class="customer-logout-link"
                href="<?= APP_URL ?>/logout"
                data-confirm-logout
            >

                <i class="bi bi-box-arrow-left"></i>

                <span>Log out</span>

            </a>

        </div>

    </aside>



    <!-- =========================================
         CUSTOMER MAIN CONTENT
    ========================================== -->

    <main class="customer-dashboard-main">


        <!-- =====================================
             FIXED DASHBOARD TOPBAR
        ====================================== -->

        <div class="customer-dashboard-topbar">


            <!-- MOBILE SIDEBAR BUTTON -->

            <button
                class="customer-mobile-menu"
                type="button"
                id="customerMenuToggle"
                aria-label="Toggle menu"
            >

                <i class="bi bi-list"></i>

            </button>



            <!-- BREADCRUMB -->

            <div class="customer-breadcrumb">

                Workspace

                <i class="bi bi-chevron-right"></i>

                <strong>
                    <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
                </strong>

            </div>



            <!-- TOPBAR ACTIONS -->

            <div class="customer-topbar-actions">


                <!-- =================================
                     NOTIFICATION POPUP
                ================================== -->

                <div
                    class="customer-notification-wrapper"
                    id="customerNotificationWrapper"

                    data-feed-url="<?= APP_URL ?>/dashboard/notifications/feed"

                    data-read-url="<?= APP_URL ?>/dashboard/notifications/read"

                    data-delete-url="<?= APP_URL ?>/dashboard/notifications/delete"

                    data-csrf-token="<?= htmlspecialchars($notificationCsrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                    <button
                        class="customer-topbar-bell"
                        type="button"
                        id="customerNotificationToggle"
                        aria-label="Notifications"
                        aria-expanded="false"
                        aria-controls="customerNotificationPopup"
                    >

                        <i class="bi bi-bell"></i>

                        <span
                            class="customer-notification-badge <?= $unreadNotifications > 0 ? '' : 'd-none' ?>"
                            id="customerNotificationBadge"
                        >
                            <?= $unreadNotifications > 99 ? '99+' : $unreadNotifications ?>
                        </span>

                    </button>


                    <!-- NOTIFICATION POPUP CONTENT -->

                    <div
                        class="customer-notification-popup"
                        id="customerNotificationPopup"
                        role="dialog"
                        aria-label="Your notifications"
                        aria-hidden="true"
                        hidden
                    >

                        <div class="customer-notification-popup-header">

                            <div>

                                <strong>Notifications</strong>

                                <small id="customerNotificationSubtitle">
                                    Stay updated with your activity
                                </small>

                            </div>


                            <button
                                type="button"
                                class="customer-notification-close"
                                id="customerNotificationClose"
                                aria-label="Close notifications"
                            >

                                <i class="bi bi-x-lg"></i>

                            </button>

                        </div>



                        <!-- NOTIFICATIONS ARE LOADED USING AJAX -->

                        <div
                            class="customer-notification-list"
                            id="customerNotificationList"
                            aria-live="polite"
                        >

                            <div class="customer-notification-loading">

                                <span
                                    class="spinner-border spinner-border-sm"
                                    aria-hidden="true"
                                ></span>

                                <span>Loading notifications...</span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- =================================
                     CUSTOMER PROFILE AREA
                ================================== -->

                <div class="customer-topbar-profile">


                    <!-- PROFILE PHOTO BUTTON -->

                    <button
                        class="customer-topbar-photo-button"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#customerPhotoActionsModal"
                        aria-label="Profile photo actions"
                    >

                        <?php if ($profileImage): ?>

                            <img
                                src="<?= htmlspecialchars($profileImage, ENT_QUOTES, 'UTF-8') ?>"
                                alt="Profile photo"
                            >

                        <?php else: ?>

                            <span>
                                <?= htmlspecialchars($customerInitial, ENT_QUOTES, 'UTF-8') ?>
                            </span>

                        <?php endif; ?>


                        <span class="customer-photo-edit-indicator">

                            <i class="bi bi-camera-fill"></i>

                        </span>

                    </button>



                    <!-- CUSTOMER NAME LINKS DIRECTLY TO PROFILE -->

                    <a
                        class="customer-topbar-user"
                        href="<?= APP_URL ?>/dashboard/profile"
                        aria-label="Open your profile"
                    >

                        <div>

                            <strong>
                                <?= htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') ?>
                            </strong>

                            <small>
                                Customer workspace
                            </small>

                        </div>

                    </a>


                </div>

            </div>

        </div>



        <!-- =====================================
             DASHBOARD PAGE CONTENT START
        ====================================== -->

        <div class="customer-dashboard-content">
