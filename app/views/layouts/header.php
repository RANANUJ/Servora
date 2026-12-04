
<?php

// Use the provider workspace layout for provider management pages.
// Provider application pages deliberately keep the normal public layout.
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$appBasePath = rtrim(parse_url(APP_URL, PHP_URL_PATH) ?: '', '/');
$providerRoutePrefix = $appBasePath . '/provider/';

$isProviderWorkspacePage =
    strpos($requestPath, $providerRoutePrefix) === 0 &&
    strpos($requestPath, $providerRoutePrefix . 'application/') !== 0;

if ($isProviderWorkspacePage) {
    $providerRoute = substr($requestPath, strlen($providerRoutePrefix));

    if (strpos($providerRoute, 'bookings') === 0) {
        $activePage = 'bookings';
        $pageTitle = 'Bookings';
    } elseif (strpos($providerRoute, 'services') === 0) {
        $activePage = 'services';
        $pageTitle = 'My Services';
    } elseif (strpos($providerRoute, 'reviews') === 0) {
        $activePage = 'reviews';
        $pageTitle = 'Customer Reviews';
    } elseif (strpos($providerRoute, 'profile') === 0) {
        $activePage = 'profile';
        $pageTitle = 'Business Profile';
    } elseif (strpos($providerRoute, 'notifications') === 0) {
        $activePage = 'notifications';
        $pageTitle = 'Notifications';
    } else {
        $activePage = 'dashboard';
        $pageTitle = 'Provider Dashboard';
    }

    require APP_ROOT . '/app/views/provider/layouts/header.php';
    return;
}

// Check whether a user is logged in.
$isLoggedIn = !empty($_SESSION['user_id']);

// Get logged-in user details.
$headerUserName = $_SESSION['user_name'] ?? '';
$headerUserRole = $_SESSION['user_role'] ?? 'customer';

// Create user initials.
$headerInitial = $headerUserName !== ''
    ? strtoupper(substr($headerUserName, 0, 1))
    : 'U';

// Default dashboard for normal customers.
$dashboardUrl = APP_URL . '/dashboard';

// Provider account settings.
$hasProviderProfile = false;
$providerApplicationStatus = '';
$providerStatus = '';

$providerAccountUrl = APP_URL . '/dashboard/become-provider';
$providerAccountLabel = 'Become a Provider';

// Admin dashboard.
if ($headerUserRole === 'admin') {

    $dashboardUrl = APP_URL . '/admin/dashboard';

}

// Check provider profile for non-admin users.
elseif ($isLoggedIn) {

    try {

        global $pdo;

        $stmt = $pdo->prepare("
            SELECT
                id,
                status,
                application_status
            FROM provider_profiles
            WHERE user_id = :user_id
            LIMIT 1
        ");

        $stmt->execute([
            ':user_id' => $_SESSION['user_id']
        ]);

        $providerProfile = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($providerProfile) {

            $hasProviderProfile = true;

            $providerApplicationStatus =
                $providerProfile['application_status'] ?? '';

            $providerStatus =
                $providerProfile['status'] ?? '';

            // Approved and active provider.
            if (
                $providerApplicationStatus === 'approved' &&
                $providerStatus === 'active'
            ) {

                $dashboardUrl = APP_URL . '/provider/dashboard';

                $providerAccountUrl = APP_URL . '/provider/dashboard';

                $providerAccountLabel = 'Provider Account';

            }

            // Pending provider application.
            elseif ($providerApplicationStatus === 'pending') {

                $dashboardUrl = APP_URL . '/provider/application/status';

                $providerAccountUrl = APP_URL . '/provider/application/status';

                $providerAccountLabel = 'Application Status';

            }

            // Rejected provider application.
            elseif ($providerApplicationStatus === 'rejected') {

                $dashboardUrl = APP_URL . '/provider/application/status';

                $providerAccountUrl = APP_URL . '/provider/application/status';

                $providerAccountLabel = 'Update Application';

            }

            // Approved but inactive or suspended provider.
            elseif ($providerApplicationStatus === 'approved') {

                $dashboardUrl = APP_URL . '/provider/application/status';

                $providerAccountUrl = APP_URL . '/provider/application/status';

                $providerAccountLabel = 'Provider Account Status';

            }

        }

    } catch (PDOException $e) {

        error_log('Header provider lookup error: ' . $e->getMessage());

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Servora helps you find trusted local professionals for everyday services.">

    <title>Servora - Find Trusted Local Professionals</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Servora CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">

</head>

<body>

<header class="servora-main-header">

    <nav class="navbar navbar-expand-xl">

        <div class="container">

            <!-- SERVORA BRAND -->
            <a class="navbar-brand servora-brand"
               href="<?= APP_URL ?>/">

                <span class="brand-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </span>

                <span class="brand-name">
                    Servora<span>.</span>
                </span>

            </a>

            <!-- MOBILE TOGGLE -->
            <button
                class="navbar-toggler servora-navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <!-- MAIN NAVIGATION -->
                <ul class="navbar-nav servora-nav mx-auto">

                    <!-- HOME -->
                    <li class="nav-item">
                        <a class="nav-link active"
                           href="<?= APP_URL ?>/">
                            Home
                        </a>
                    </li>

                    <!-- SERVICES -->
                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= APP_URL ?>/services">
                            Services
                        </a>
                    </li>

                    <!-- HOW IT WORKS -->
                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= APP_URL ?>/#how-it-works">
                            How It Works
                        </a>
                    </li>

                    <!-- ABOUT -->
                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= APP_URL ?>/#about">
                            About
                        </a>
                    </li>

                    <!-- CONTACT -->
                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= APP_URL ?>/#contact">
                            Contact
                        </a>
                    </li>

                </ul>

                <!-- HEADER RIGHT SIDE -->
                <div class="servora-header-actions">

                    <!-- HEADER SEARCH -->
                    <form
                        action="<?= APP_URL ?>/services"
                        method="GET"
                        class="servora-header-search">

                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="q"
                            placeholder="Search for services..."
                            maxlength="100"
                            aria-label="Search for services"
                        >

                    </form>

                    <?php if ($isLoggedIn): ?>

                        <!-- NOTIFICATIONS SHORTCUT -->
                        <a
                            href="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8') ?>"
                            class="servora-notification-link"
                            aria-label="Open dashboard">

                            <i class="bi bi-bell"></i>

                        </a>

                        <!-- USER PROFILE -->
                        <div class="dropdown">

                            <button
                                class="servora-user-button dropdown-toggle"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                                <span class="servora-user-avatar">
                                    <?= htmlspecialchars($headerInitial, ENT_QUOTES, 'UTF-8') ?>
                                </span>

                                <span class="servora-user-name">
                                    <?= htmlspecialchars($headerUserName, ENT_QUOTES, 'UTF-8') ?>
                                </span>

                                <i class="bi bi-chevron-down"></i>

                            </button>

                            <ul class="dropdown-menu dropdown-menu-end servora-profile-menu">

                                <li class="dropdown-header">

                                    Signed in as

                                    <strong>
                                        <?= htmlspecialchars($headerUserName, ENT_QUOTES, 'UTF-8') ?>
                                    </strong>

                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <!-- DASHBOARD -->
                                <li>

                                    <a
                                        class="dropdown-item"
                                        href="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8') ?>">

                                        <i class="bi bi-grid me-2"></i>
                                        My Dashboard

                                    </a>

                                </li>

                                <!-- PROVIDER ACCOUNT -->
                                <?php if ($headerUserRole !== 'admin'): ?>

                                    <li>

                                        <a
                                            class="dropdown-item"
                                            href="<?= htmlspecialchars($providerAccountUrl, ENT_QUOTES, 'UTF-8') ?>">

                                            <i class="bi bi-briefcase me-2"></i>

                                            <?= htmlspecialchars($providerAccountLabel, ENT_QUOTES, 'UTF-8') ?>

                                        </a>

                                    </li>

                                <?php endif; ?>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <!-- LOGOUT -->
                                <li>

                                    <a
                                        class="dropdown-item logout-menu-item"
                                        href="<?= APP_URL ?>/logout">

                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Logout

                                    </a>

                                </li>

                            </ul>

                        </div>

                    <?php else: ?>

                        <!-- LOGIN BUTTON -->
                        <a
                            href="<?= APP_URL ?>/login"
                            class="servora-login-link">

                            Log In

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </nav>

</header>

<!-- PAGE CONTENT STARTS BELOW -->
