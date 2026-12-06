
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

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Manage your Servora bookings, reviews and account."
    >

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Servora
    </title>


    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >


    <!-- Customer Dashboard CSS -->
    <link
        rel="stylesheet"
        href="<?= APP_URL ?>/assets/css/customer-dashboard.css"
    >

</head>


<body class="customer-dashboard-body">

    <div class="customer-dashboard-shell">


        <!-- Customer Sidebar -->
        <aside class="customer-sidebar" id="customerSidebar">

            <!-- Sidebar Brand -->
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


            <!-- Customer Navigation -->
            <div class="customer-sidebar-label">
                CUSTOMER MENU
            </div>

            <nav
                class="customer-sidebar-nav"
                aria-label="Customer dashboard navigation"
            >

                <!-- Overview -->
                <a
                    class="customer-nav-link <?= $activePage === 'overview' ? 'active' : '' ?>"
                    href="<?= APP_URL ?>/dashboard"
                >
                    <i class="bi bi-grid-1x2"></i>
                    <span>Overview</span>
                </a>


                <!-- Services -->
                <a
                    href="<?= APP_URL; ?>/services"
                    class="customer-nav-link <?= ($activePage ?? '') === 'services' ? 'active' : ''; ?>"
                >
                    <i class="bi bi-grid"></i>
                    <span>Services</span>
                </a>


                <!-- My Bookings -->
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


                <!-- My Reviews -->
                <a
                    class="customer-nav-link <?= $activePage === 'reviews' ? 'active' : '' ?>"
                    href="<?= APP_URL ?>/dashboard/my-reviews"
                >
                    <i class="bi bi-star"></i>
                    <span>My Reviews</span>
                </a>


                <!-- Notifications -->
                <a
                    class="customer-nav-link <?= $activePage === 'notifications' ? 'active' : '' ?>"
                    href="<?= APP_URL ?>/dashboard/notifications"
                >
                    <i class="bi bi-bell"></i>
                    <span>Notifications</span>

                    <?php if ($unreadNotifications > 0): ?>

                        <span class="customer-nav-count customer-unread-count">
                            <?= $unreadNotifications ?>
                        </span>

                    <?php endif; ?>

                </a>


                <!-- Account Section -->
                <div class="customer-sidebar-divider"></div>

                <div class="customer-sidebar-label">
                    ACCOUNT
                </div>


                <!-- My Profile -->
                <a
                    class="customer-nav-link <?= $activePage === 'profile' ? 'active' : '' ?>"
                    href="<?= APP_URL ?>/dashboard/profile"
                >
                    <i class="bi bi-person"></i>
                    <span>My Profile</span>
                </a>


                <!-- Account Settings -->
                <a
                    class="customer-nav-link <?= $activePage === 'settings' ? 'active' : '' ?>"
                    href="<?= APP_URL ?>/dashboard/settings"
                >
                    <i class="bi bi-gear"></i>
                    <span>Account Settings</span>
                </a>


                <!-- Help and Support -->
                <a
                    class="customer-nav-link <?= $activePage === 'support' ? 'active' : '' ?>"
                    href="<?= APP_URL ?>/dashboard/help"
                >
                    <i class="bi bi-headset"></i>
                    <span>Help &amp; Support</span>
                </a>

            </nav>


            <!-- Sidebar Logout -->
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


        <!-- Main Dashboard Area -->
        <main class="customer-dashboard-main">


            <!-- Top Navigation Bar -->
            <div class="customer-dashboard-topbar">

                <!-- Mobile Menu Button -->
                <button
                    class="customer-mobile-menu"
                    type="button"
                    id="customerMenuToggle"
                    aria-label="Toggle menu"
                >
                    <i class="bi bi-list"></i>
                </button>


                <!-- Breadcrumb -->
                <div class="customer-breadcrumb">

                    Workspace

                    <i class="bi bi-chevron-right"></i>

                    <strong>
                        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
                    </strong>

                </div>


                <!-- Topbar Actions -->
                <div class="customer-topbar-actions">


                    <!-- Notifications Button -->
                    <a
                        class="customer-topbar-bell"
                        href="<?= APP_URL ?>/dashboard/notifications"
                        aria-label="Notifications"
                    >

                        <i class="bi bi-bell"></i>

                        <?php if ($unreadNotifications > 0): ?>
                            <span></span>
                        <?php endif; ?>

                    </a>


                    <!-- Customer Profile -->
                    <a
                        class="customer-topbar-user"
                        href="<?= APP_URL ?>/dashboard/profile"
                        aria-label="Open your profile"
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


                        <div>

                            <strong>
                                <?= htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') ?>
                            </strong>

                            <small>
                                Customer workspace
                            </small>

                        </div>


                        <i class="bi bi-chevron-down customer-user-chevron"></i>

                    </a>

                </div>

            </div>


            <!-- Dashboard Page Content -->
            <div class="customer-dashboard-content">
