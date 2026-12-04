
<?php
$activePage = $activePage ?? 'dashboard';

$providerName = $_SESSION['user_name'] ?? 'Provider';
$providerInitial = strtoupper(substr(trim($providerName), 0, 1));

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
            ],
            [
                'id' => 'notifications',
                'label' => 'Notifications',
                'icon' => 'bi-bell',
                'url' => APP_URL . '/provider/notifications'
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

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link href="<?= APP_URL ?>/assets/css/provider-dashboard.css"
          rel="stylesheet">
</head>

<body class="provider-dashboard">

<div class="provider-app">

    <aside class="provider-sidebar">

        <a href="<?= APP_URL ?>/provider/dashboard"
           class="provider-brand">

            <span class="brand-icon">
                <i class="bi bi-geo-alt-fill"></i>
            </span>

            <span>servora<span class="brand-dot">.</span></span>

        </a>

       

        <nav class="provider-navigation">

            <?php foreach ($navigation as $group): ?>

                <div class="nav-group">

                    <div class="nav-heading">
                        <?= htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <?php foreach ($group['items'] as $item): ?>

                        <a href="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>"
                           class="provider-nav-link <?= $activePage === $item['id'] ? 'active' : '' ?>">

                            <i class="bi <?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>

                            <span>
                                <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                            </span>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php endforeach; ?>

        </nav>

        <div class="sidebar-bottom">

            <button type="button"
                    class="provider-logout-link"
                    data-bs-toggle="modal"
                    data-bs-target="#providerLogoutModal">

                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>

            </button>

        </div>

    </aside>

    <main class="provider-main">

        <header class="provider-topbar">

            <div class="topbar-left">

                <button type="button"
                        class="mobile-sidebar-toggle"
                        id="providerSidebarToggle"
                        aria-label="Open navigation">

                    <i class="bi bi-list"></i>

                </button>

                <div>
                    <div class="topbar-heading">
                        <?= htmlspecialchars($pageTitle ?? 'Dashboard', ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <div class="topbar-subheading">
                        Manage your business with Servora
                    </div>
                </div>

            </div>

            <div class="topbar-right">

                <a href="<?= APP_URL ?>/provider/notifications"
                   class="topbar-icon"
                   aria-label="Notifications">

                    <i class="bi bi-bell"></i>

                </a>

                <div class="topbar-user">

                    <div class="topbar-avatar">
                        <?= htmlspecialchars($providerInitial, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <span>
                        <?= htmlspecialchars($providerName, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                </div>

            </div>

        </header>

        <section class="provider-content">
