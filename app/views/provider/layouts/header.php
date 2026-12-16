
<?php

$activePage = $activePage ?? 'dashboard';

$providerName = $_SESSION['user_name'] ?? 'Provider';
$providerInitial = strtoupper(substr(trim($providerName), 0, 1));

// Load provider business and personal profile photos.
$providerHeaderRecord = null;
$providerUserRecord = null;

$providerBusinessImageUrl = null;
$providerPersonalImageUrl = null;
$providerHeaderImageUrl = null;

if (!empty($_SESSION['user_id'])) {

    // Load provider business profile.
    $providerHeaderModel = new Provider();

    $providerHeaderRecord = $providerHeaderModel->findByUserId(
        $_SESSION['user_id']
    );

    // Load user's personal profile photo.
    $userHeaderModel = new User();

    $providerUserRecord = $userHeaderModel->findById(
        $_SESSION['user_id']
    );

    // Business photo URL.
    if (!empty($providerHeaderRecord['business_image'])) {

        $providerBusinessImageUrl = APP_URL . '/' . ltrim(
            $providerHeaderRecord['business_image'],
            '/'
        );
    }

    // Personal profile photo URL.
    if (!empty($providerUserRecord['profile_image'])) {

        $providerPersonalImageUrl = APP_URL . '/' . ltrim(
            $providerUserRecord['profile_image'],
            '/'
        );
    }

    // Avatar priority: business photo, personal photo.
    $providerHeaderImageUrl = $providerBusinessImageUrl
        ?: $providerPersonalImageUrl;
}

// Provider profile CSRF token.
$providerHeaderCsrfToken = $_SESSION['provider_profile_csrf_token'] ?? '';

if ($providerHeaderCsrfToken === '') {

    $_SESSION['provider_profile_csrf_token'] = bin2hex(random_bytes(32));

    $providerHeaderCsrfToken = $_SESSION['provider_profile_csrf_token'];
}

// Provider sidebar navigation.
$navigation = [
    [
        'title' => 'MAIN MENU',
        'items' => [
            [
                'id' => 'dashboard',
                'label' => 'Overview',
                'icon' => 'bi-grid-1x2',
                'url' => APP_URL . '/provider/dashboard'
            ],
            [
                'id' => 'bookings',
                'label' => 'Bookings',
                'icon' => 'bi-calendar2-check',
                'url' => APP_URL . '/provider/bookings'
            ],
            [
                'id' => 'services',
                'label' => 'My Services',
                'icon' => 'bi-briefcase',
                'url' => APP_URL . '/provider/services'
            ],
            [
                'id' => 'reviews',
                'label' => 'Reviews & Ratings',
                'icon' => 'bi-star',
                'url' => APP_URL . '/provider/reviews'
            ]
        ]
    ],
    [
        'title' => 'BUSINESS',
        'items' => [
            [
                'id' => 'profile',
                'label' => 'Business Profile',
                'icon' => 'bi-shop',
                'url' => APP_URL . '/provider/profile/edit'
            ]
        ]
    ]
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle ?? 'Provider Dashboard', ENT_QUOTES, 'UTF-8') ?>
        | Servora
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link
        href="<?= APP_URL ?>/assets/css/provider-dashboard.css"
        rel="stylesheet"
    >

</head>

<body class="provider-dashboard">

<div class="provider-app">

    <!-- PROVIDER SIDEBAR -->

    <aside class="provider-sidebar">

        <a
            href="<?= APP_URL ?>/provider/dashboard"
            class="provider-brand"
        >

            <span class="brand-icon">
                <i class="bi bi-geo-alt-fill"></i>
            </span>

            <span>
                servora<span class="brand-dot">.</span>
            </span>

        </a>

        <nav class="provider-navigation">

            <?php foreach ($navigation as $group): ?>

                <div class="nav-group">

                    <div class="nav-heading">
                        <?= htmlspecialchars(
                            $group['title'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </div>

                    <?php foreach ($group['items'] as $item): ?>

                        <a
                            href="<?= htmlspecialchars(
                                $item['url'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            class="provider-nav-link <?= $activePage === $item['id'] ? 'active' : '' ?>"
                        >

                            <i class="bi <?= htmlspecialchars(
                                $item['icon'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"></i>

                            <span>
                                <?= htmlspecialchars(
                                    $item['label'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </span>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php endforeach; ?>

        </nav>

        <!-- SIDEBAR LOGOUT -->

        <div class="sidebar-bottom">

            <button
                type="button"
                class="provider-logout-link"
                data-bs-toggle="modal"
                data-bs-target="#providerLogoutModal"
            >

                <i class="bi bi-box-arrow-right"></i>

                <span>Logout</span>

            </button>

        </div>

    </aside>


    <!-- PROVIDER MAIN CONTENT -->

    <main class="provider-main">

        <!-- TOP NAVIGATION -->

        <header class="provider-topbar">

            <div class="topbar-left">

                <button
                    type="button"
                    class="mobile-sidebar-toggle"
                    id="providerSidebarToggle"
                    aria-label="Open navigation"
                >

                    <i class="bi bi-list"></i>

                </button>

                <div>

                    <div class="topbar-heading">
                        <?= htmlspecialchars(
                            $pageTitle ?? 'Dashboard',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </div>

                    <div class="topbar-subheading">
                        Manage your business with Servora
                    </div>

                </div>

            </div>


            <!-- TOPBAR RIGHT -->

            <div class="topbar-right">

                <!-- PROVIDER NOTIFICATION BELL -->

                <div
                    class="provider-notification-wrapper"
                    id="providerNotificationWrapper"
                >

                    <button
                        type="button"
                        class="topbar-icon provider-notification-toggle"
                        id="providerNotificationToggle"
                        aria-label="Open notifications"
                        aria-expanded="false"
                        aria-controls="providerNotificationPopup"
                        data-feed-url="<?= APP_URL ?>/provider/notifications/feed"
                        data-read-url="<?= APP_URL ?>/provider/notifications/popup/read"
                        data-delete-url="<?= APP_URL ?>/provider/notifications/popup/delete"
                        data-open-url="<?= APP_URL ?>/provider/notifications/open"
                        data-csrf-token="<?= htmlspecialchars(
                            Csrf::token(),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                        <i class="bi bi-bell"></i>

                        <span
                            class="provider-notification-count"
                            id="providerNotificationCount"
                            hidden
                        >
                            0
                        </span>

                    </button>


                    <!-- NOTIFICATION POPUP -->

                    <div
                        class="provider-notification-popup"
                        id="providerNotificationPopup"
                        hidden
                    >

                        <div class="provider-notification-popup-header">

                            <div>

                                <h6>Notifications</h6>

                                <span>
                                    Stay updated on your business
                                </span>

                            </div>

                            <button
                                type="button"
                                class="provider-notification-close"
                                id="providerNotificationClose"
                                aria-label="Close notifications"
                            >

                                <i class="bi bi-x-lg"></i>

                            </button>

                        </div>


                        <div
                            class="provider-notification-popup-body"
                            id="providerNotificationList"
                        >

                            <div class="provider-notification-loading">

                                <span
                                    class="spinner-border spinner-border-sm"
                                    role="status"
                                    aria-hidden="true"
                                ></span>

                                <span>
                                    Loading notifications...
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- PROVIDER ACCOUNT -->

                <div class="topbar-user">

                    <button
                        type="button"
                        class="topbar-avatar-button"
                        data-bs-toggle="modal"
                        data-bs-target="#providerBusinessPhotoModal"
                        aria-label="View business profile photo"
                    >

                        <span class="topbar-avatar">

                            <?php if ($providerHeaderImageUrl): ?>

                                <img
                                    src="<?= htmlspecialchars(
                                        $providerHeaderImageUrl,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    alt="Provider profile photo"
                                >

                            <?php else: ?>

                                <?= htmlspecialchars(
                                    $providerInitial,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            <?php endif; ?>

                        </span>

                    </button>


                    <a
                        class="topbar-user-name"
                        href="<?= APP_URL ?>/provider/profile/edit"
                    >
                        <?= htmlspecialchars(
                            $providerName,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </a>

                </div>

            </div>

        </header>


        <!-- BUSINESS PROFILE PHOTO MODAL -->

        <div
            class="modal fade"
            id="providerBusinessPhotoModal"
            tabindex="-1"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content provider-photo-modal">

                    <div class="modal-header">

                        <div>

                            <h5 class="modal-title">
                                Business Profile Photo
                            </h5>

                            <p class="text-muted small mb-0">
                                Manage the photo customers see for your business.
                            </p>

                        </div>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>

                    </div>


                    <div class="modal-body text-center">

                        <div class="provider-photo-preview">

                            <?php if ($providerBusinessImageUrl): ?>

                                <img
                                    src="<?= htmlspecialchars(
                                        $providerBusinessImageUrl,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    alt="Business profile photo"
                                    id="providerBusinessPhotoPreview"
                                >

                            <?php else: ?>

                                <span id="providerBusinessPhotoInitial">
                                    <?= htmlspecialchars(
                                        $providerInitial,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>

                            <?php endif; ?>

                        </div>


                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">

                            <!-- ADD OR EDIT PHOTO -->

                            <form
                                method="POST"
                                action="<?= APP_URL ?>/provider/profile/photo/upload"
                                enctype="multipart/form-data"
                                class="provider-photo-upload-form"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars(
                                        $providerHeaderCsrfToken,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                >

                                <label class="btn btn-primary mb-0">

                                    <i class="bi bi-camera me-2"></i>

                                    <?= $providerBusinessImageUrl
                                        ? 'Edit Photo'
                                        : 'Add Photo' ?>

                                    <input
                                        type="file"
                                        name="business_image"
                                        accept="image/jpeg,image/png,image/webp"
                                        hidden
                                        required
                                        onchange="this.form.querySelector('button[type=submit]').hidden = false"
                                    >

                                </label>

                                <button
                                    type="submit"
                                    class="btn btn-primary mt-2"
                                    hidden
                                >
                                    Save Photo
                                </button>

                            </form>


                            <!-- DELETE PHOTO -->

                            <?php if ($providerBusinessImageUrl): ?>

                                <form
                                    method="POST"
                                    action="<?= APP_URL ?>/provider/profile/photo/delete"
                                    onsubmit="return confirm('Are you sure you want to delete your business profile photo?');"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars(
                                            $providerHeaderCsrfToken,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-outline-danger"
                                    >

                                        <i class="bi bi-trash me-2"></i>
                                        Delete Photo

                                    </button>

                                </form>

                            <?php endif; ?>

                        </div>


                        <p class="text-muted small mt-3 mb-0">
                            JPG, PNG or WebP. Maximum file size: 2 MB.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- PAGE CONTENT STARTS HERE -->

        <section class="provider-content">
