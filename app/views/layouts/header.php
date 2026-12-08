
<?php

/* =========================================================
   PROVIDER WORKSPACE HEADER HANDLING
========================================================= */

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


/* =========================================================
   CURRENT PAGE DETECTION
========================================================= */

// Remove the application base path from the current URL.
$currentPath = $requestPath;

if (
    $appBasePath !== '' &&
    strpos($currentPath, $appBasePath) === 0
) {
    $currentPath = substr($currentPath, strlen($appBasePath));
}

// Normalize the current path.
$currentPath = '/' . trim($currentPath, '/');

// Homepage.
if ($currentPath === '//') {
    $currentPath = '/';
}

// Determine active navigation item.
$activeNavigation = '';

// Home.
if ($currentPath === '/' || $currentPath === '/home') {

    $activeNavigation = 'home';

}

// Services.
elseif (
    $currentPath === '/services' ||
    strpos($currentPath, '/service/') === 0
) {

    $activeNavigation = 'services';

}

// How It Works.
elseif ($currentPath === '/how-it-works') {

    $activeNavigation = 'how-it-works';

}

// About.
elseif ($currentPath === '/about') {

    $activeNavigation = 'about';

}

// Contact.
elseif (
    $currentPath === '/contact' ||
    $currentPath === '/contact/store'
) {

    $activeNavigation = 'contact';

}


/* =========================================================
   USER AUTHENTICATION
========================================================= */

// Check whether a user is logged in.
$isLoggedIn = !empty($_SESSION['user_id']);

// Logged-in user details.
$headerUserName = $_SESSION['user_name'] ?? '';

$headerUserRole = $_SESSION['user_role'] ?? 'customer';

// Create user initials.
$headerInitial = $headerUserName !== ''
    ? strtoupper(substr($headerUserName, 0, 1))
    : 'U';


/* =========================================================
   ROLE-BASED DASHBOARD URL CONFIGURATION
========================================================= */

// Default destination for a logged-in customer.
$dashboardUrl = APP_URL . '/dashboard';

if ($isLoggedIn) {

    try {

        global $pdo;

        // Retrieve the authenticated account from the database.
        // The session user ID identifies the account.
        $accountStmt = $pdo->prepare("
            SELECT
                id,
                email,
                role,
                status
            FROM users
            WHERE id = :user_id
            LIMIT 1
        ");

        $accountStmt->execute([
            ':user_id' => (int) $_SESSION['user_id']
        ]);

        $authenticatedAccount = $accountStmt->fetch(PDO::FETCH_ASSOC);

        if ($authenticatedAccount) {

            // Use the current database role rather than relying
            // only on the role stored in the session.
            $headerUserRole = $authenticatedAccount['role'] ?? 'customer';

            // Admin account.
            if ($headerUserRole === 'admin') {

                $dashboardUrl = APP_URL . '/admin/dashboard';

            }

            // Provider account.
            elseif ($headerUserRole === 'provider') {

                $providerStmt = $pdo->prepare("
                    SELECT
                        application_status,
                        status
                    FROM provider_profiles
                    WHERE user_id = :user_id
                    LIMIT 1
                ");

                $providerStmt->execute([
                    ':user_id' => (int) $authenticatedAccount['id']
                ]);

                $providerProfile = $providerStmt->fetch(PDO::FETCH_ASSOC);

                // Approved and active provider.
                if (
                    $providerProfile &&
                    ($providerProfile['application_status'] ?? '') === 'approved' &&
                    ($providerProfile['status'] ?? '') === 'active'
                ) {

                    $dashboardUrl = APP_URL . '/provider/dashboard';

                }

                // Pending, rejected, inactive or suspended provider.
                else {

                    $dashboardUrl = APP_URL . '/provider/application/status';

                }

            }

            // Customer account.
            else {

                $dashboardUrl = APP_URL . '/dashboard';

            }

            // Keep the displayed name and initials consistent.
            if ($headerUserName === '') {

                $headerUserName = $authenticatedAccount['email'] ?? 'User';

                $headerInitial = strtoupper(
                    substr(trim($headerUserName), 0, 1)
                );

            }

        }

    } catch (PDOException $e) {

        error_log(
            'Header dashboard account lookup error: ' . $e->getMessage()
        );

        // Safe fallback if the account lookup fails.
        $dashboardUrl = APP_URL . '/dashboard';

    }

}


/* =========================================================
   NAVIGATION LINK HELPER
========================================================= */

function servoraHeaderNavClass($page, $activeNavigation)
{
    return $page === $activeNavigation
        ? 'nav-link active'
        : 'nav-link';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Servora helps you find local professionals for everyday services. Discover services, connect with professionals and manage your bookings.">

    <meta name="theme-color" content="#D21216">

    <title>Servora - Find Trusted Local Professionals</title>


    <!-- =====================================================
         GOOGLE FONTS
    ====================================================== -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- =====================================================
         BOOTSTRAP CSS
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- =====================================================
         BOOTSTRAP ICONS
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
        rel="stylesheet"
    >


    <!-- =====================================================
         SERVORA MAIN STYLESHEET
    ====================================================== -->

    <link
        rel="stylesheet"
        href="<?= APP_URL ?>/assets/css/style.css"
    >


    <!-- =====================================================
         SERVORA PUBLIC INFORMATION PAGES STYLESHEET
         Used by:
         - How It Works
         - About
         - Contact
    ====================================================== -->

    <link
        rel="stylesheet"
        href="<?= APP_URL ?>/assets/css/public-pages.css"
    >

</head>


<body>


<!-- =========================================================
     MAIN WEBSITE HEADER
========================================================= -->

<header class="servora-main-header">

    <nav class="navbar navbar-expand-xl">

        <div class="container">


            <!-- =================================================
                 SERVORA BRAND
            ================================================== -->

            <a
                class="navbar-brand servora-brand"
                href="<?= APP_URL ?>/"
                aria-label="Servora Home"
            >

                <span class="brand-icon">

                    <i class="bi bi-geo-alt-fill"></i>

                </span>

                <span class="brand-name">

                    Servora<span>.</span>

                </span>

            </a>


            <!-- =================================================
                 MOBILE NAVIGATION TOGGLE
            ================================================== -->

            <button
                class="navbar-toggler servora-navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >

                <span class="navbar-toggler-icon"></span>

            </button>


            <!-- =================================================
                 NAVIGATION CONTENT
            ================================================== -->

            <div class="collapse navbar-collapse" id="mainNavbar">


                <!-- =================================================
                     MAIN NAVIGATION LINKS
                ================================================== -->

                <ul class="navbar-nav servora-nav mx-auto">


                    <!-- HOME -->

                    <li class="nav-item">

                        <a
                            class="<?= servoraHeaderNavClass('home', $activeNavigation) ?>"
                            href="<?= APP_URL ?>/"

                            <?= $activeNavigation === 'home'
                                ? 'aria-current="page"'
                                : '' ?>
                        >

                            Home

                        </a>

                    </li>


                    <!-- SERVICES -->

                    <li class="nav-item">

                        <a
                            class="<?= servoraHeaderNavClass('services', $activeNavigation) ?>"
                            href="<?= APP_URL ?>/services"

                            <?= $activeNavigation === 'services'
                                ? 'aria-current="page"'
                                : '' ?>
                        >

                            Services

                        </a>

                    </li>


                    <!-- HOW IT WORKS -->

                    <li class="nav-item">

                        <a
                            class="<?= servoraHeaderNavClass('how-it-works', $activeNavigation) ?>"
                            href="<?= APP_URL ?>/how-it-works"

                            <?= $activeNavigation === 'how-it-works'
                                ? 'aria-current="page"'
                                : '' ?>
                        >

                            How It Works

                        </a>

                    </li>


                    <!-- ABOUT -->

                    <li class="nav-item">

                        <a
                            class="<?= servoraHeaderNavClass('about', $activeNavigation) ?>"
                            href="<?= APP_URL ?>/about"

                            <?= $activeNavigation === 'about'
                                ? 'aria-current="page"'
                                : '' ?>
                        >

                            About

                        </a>

                    </li>


                    <!-- CONTACT -->

                    <li class="nav-item">

                        <a
                            class="<?= servoraHeaderNavClass('contact', $activeNavigation) ?>"
                            href="<?= APP_URL ?>/contact"

                            <?= $activeNavigation === 'contact'
                                ? 'aria-current="page"'
                                : '' ?>
                        >

                            Contact

                        </a>

                    </li>


                </ul>


                <!-- =================================================
                     HEADER RIGHT SIDE
                ================================================== -->

                <div class="servora-header-actions">


                    <!-- =================================================
                         HEADER SEARCH
                    ================================================== -->

                    <form
                        action="<?= APP_URL ?>/services"
                        method="GET"
                        class="servora-header-search"
                    >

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


                        <!-- =================================================
                             NOTIFICATIONS / DASHBOARD SHORTCUT
                        ================================================== -->

                        <a
                            href="<?= htmlspecialchars(
                                $dashboardUrl,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            class="servora-notification-link"
                            aria-label="Open dashboard"
                        >

                            <i class="bi bi-bell"></i>

                        </a>


                        <!-- =================================================
                             LOGGED-IN USER PROFILE DROPDOWN
                        ================================================== -->

                        <div class="dropdown">


                            <button
                                class="servora-user-button dropdown-toggle"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >

                                <!-- USER INITIAL -->

                                <span class="servora-user-avatar">

                                    <?= htmlspecialchars(
                                        $headerInitial,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>


                                <!-- USER NAME -->

                                <span class="servora-user-name">

                                    <?= htmlspecialchars(
                                        $headerUserName,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>


                                <i class="bi bi-chevron-down"></i>

                            </button>


                            <!-- PROFILE DROPDOWN MENU -->

                            <ul class="dropdown-menu dropdown-menu-end servora-profile-menu">

                                <li>

                                    <a
                                        class="dropdown-item"
                                        href="<?= htmlspecialchars(
                                            $dashboardUrl,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                    >

                                        <i class="bi bi-grid me-2"></i>

                                        My Dashboard

                                    </a>

                                </li>


                                <li>

                                    <hr class="dropdown-divider">

                                </li>


                                <li>

                                    <a
                                        class="dropdown-item logout-menu-item"
                                        href="<?= APP_URL ?>/logout"
                                    >

                                        <i class="bi bi-box-arrow-right me-2"></i>

                                        Logout

                                    </a>

                                </li>

                            </ul>


                        </div>


                    <?php else: ?>


                        <!-- =================================================
                             LOGIN BUTTON
                        ================================================== -->

                        <a
                            href="<?= APP_URL ?>/login"
                            class="servora-login-link"
                        >

                            Log In

                        </a>


                    <?php endif; ?>


                </div>


            </div>

        </div>

    </nav>

</header>


<!-- =========================================================
     PAGE CONTENT STARTS BELOW
========================================================= -->
