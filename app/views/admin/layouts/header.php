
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
        <?= htmlspecialchars($pageTitle) ?> | Servora Admin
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

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: var(--page-bg);
            color: var(--text-dark);
        }

        /* Main dashboard structure */
        .admin-shell {
            min-height: 100vh;
        }

        /* Fixed sidebar: never scrolls */
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;

            width: 255px;
            height: 100vh;

            display: flex;
            flex-direction: column;

            padding: 28px 18px;

            background: var(--deep-navy);
            color: var(--clean-white);

            overflow: hidden;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 10px;
            margin-bottom: 42px;
            color: var(--clean-white);
            text-decoration: none;
            font-size: 25px;
            font-weight: 800;
        }

        .admin-brand span {
            color: var(--safety-red);
        }

        .admin-menu-label {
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
            gap: 8px;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 13px;

            padding: 13px 14px;
            border-radius: 9px;

            color: #D6DCE6;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;

            transition: 0.2s ease;
        }

        .admin-nav-link i {
            font-size: 18px;
        }

        .admin-nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--clean-white);
        }

        .admin-nav-link.active {
            background: var(--safety-red);
            color: var(--clean-white);
        }

        .admin-sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.12);
        }

        .admin-logout {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 9px;
            color: #F2B5B5;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .admin-logout:hover {
            background: rgba(210, 18, 22, 0.18);
            color: #FFFFFF;
        }

        /* Main content scrolls independently */
        .admin-main {
            min-height: 100vh;
            height: 100vh;
            margin-left: 255px;
            overflow-y: auto;
            overflow-x: hidden;
        }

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

        .admin-content {
            padding: 30px 32px;
        }

        /* Shared dashboard styles */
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

        /* Compact fixed sidebar on smaller screens.
           Navigation does not become scrollable. */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 76px;
                padding: 22px 10px;
                align-items: center;
            }

            .admin-brand {
                padding: 0;
                margin-bottom: 35px;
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

        @media (max-width: 480px) {
            .admin-topbar h1 {
                font-size: 17px;
            }

            .admin-user-name {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="admin-shell">

    <aside class="admin-sidebar">

        <a href="<?= APP_URL ?>/admin/dashboard" class="admin-brand">
            <i class="bi bi-geo-alt-fill"></i>
            <span class="brand-text">servora<span>.</span></span>
        </a>

        <div class="admin-menu-label">ADMIN MENU</div>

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

        </nav>

        <div class="admin-sidebar-bottom">

            <a href="<?= APP_URL ?>/logout"
               class="admin-logout"
               title="Logout">

                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </a>

        </div>

    </aside>

    <main class="admin-main">

        <header class="admin-topbar">

            <div>
                <h1><?= htmlspecialchars($pageTitle) ?></h1>
                <small>Manage your Servora platform</small>
            </div>

            <div class="admin-user">
                <div class="admin-user-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <span class="admin-user-name">
                    <?= htmlspecialchars($adminName) ?>
                </span>
            </div>

        </header>

        <div class="admin-content">
