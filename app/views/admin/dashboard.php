
<?php

$adminName = $_SESSION['user_name'] ?? 'Administrator';

$statCards = [
    [
        'label' => 'Total Customers',
        'value' => $stats['total_customers'] ?? 0,
        'icon' => 'bi-people',
        'description' => 'Registered customer accounts'
    ],
    [
        'label' => 'Approved Providers',
        'value' => $stats['total_providers'] ?? 0,
        'icon' => 'bi-person-check',
        'description' => 'Approved provider profiles'
    ],
    [
        'label' => 'Pending Applications',
        'value' => $stats['pending_applications'] ?? 0,
        'icon' => 'bi-file-earmark-text',
        'description' => 'Waiting for your review'
    ],
    [
        'label' => 'Total Services',
        'value' => $stats['total_services'] ?? 0,
        'icon' => 'bi-briefcase',
        'description' => 'Services listed on Servora'
    ],
    [
        'label' => 'Total Bookings',
        'value' => $stats['total_bookings'] ?? 0,
        'icon' => 'bi-calendar-check',
        'description' => 'All booking records'
    ],
    [
        'label' => 'Total Reviews',
        'value' => $stats['total_reviews'] ?? 0,
        'icon' => 'bi-star',
        'description' => 'Customer reviews'
    ],
    [
        'label' => 'Categories',
        'value' => $stats['total_categories'] ?? 0,
        'icon' => 'bi-grid',
        'description' => 'Main categories and subcategories'
    ],
    [
        'label' => 'New Messages',
        'value' => $stats['new_messages'] ?? 0,
        'icon' => 'bi-envelope',
        'description' => 'Messages awaiting attention'
    ]
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Servora</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>

        :root {
            --safety-red: #D21216;
            --deep-navy: #0E1A30;
            --soft-coral: #EF988F;
            --white: #FFFFFF;
            --page-bg: #F4F2EE;
            --text: #536071;
            --border: #EAE7E2;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page-bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--deep-navy);
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */

        .admin-sidebar {
    width: 255px;
    height: 100vh;
    flex-shrink: 0;
    position: sticky;
    top: 0;
    background: var(--deep-navy);
    color: var(--white);
    padding: 28px 18px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}


        .brand {
            font-size: 27px;
            font-weight: 800;
            color: var(--white);
            text-decoration: none;
            padding: 0 12px;
            margin-bottom: 10px;
        }

        .brand span {
            color: var(--soft-coral);
        }

        .sidebar-caption {
            color: #AAB4C2;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 700;
            padding: 20px 12px 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #C5CDD8;
            text-decoration: none;
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-link i {
            font-size: 17px;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .sidebar-link.active {
            background: var(--safety-red);
            color: white;
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 18px;
        }

        .logout-link {
            color: #F0B4B0;
        }

        /* Main area */

    .admin-main {
    flex: 1;
    min-width: 0;
    height: 100vh;
    overflow-y: auto;
}

        .admin-header {
            height: 76px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .header-title {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            background: #FCE9E7;
            color: var(--safety-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .admin-content {
            padding: 32px 35px;
        }

        .page-heading {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .page-description {
            color: var(--text);
            font-size: 14px;
            margin-bottom: 28px;
        }

        /* Statistics */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 21px;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(14,26,48,.07);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 19px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #FCE9E7;
            color: var(--safety-red);
            font-size: 20px;
        }

        .stat-value {
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .stat-label {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-description {
            color: var(--text);
            font-size: 12px;
        }

        /* Dashboard sections */

        .dashboard-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
        }

        .dashboard-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
        }

        .dashboard-card-header h5 {
            font-size: 16px;
            font-weight: 800;
            margin: 0;
        }

        .view-link {
            font-size: 13px;
            color: var(--safety-red);
            font-weight: 700;
            text-decoration: none;
        }

        .view-link:hover {
            color: var(--deep-navy);
        }

        .table {
            font-size: 13px;
            white-space: nowrap;
        }

        .table th {
            background: #FAF9F7;
            color: #667085;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 14px 16px;
        }

        .table td {
            padding: 15px 16px;
            vertical-align: middle;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #FCE9E7;
            color: var(--safety-red);
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-pending {
            background: #FFF2DB;
            color: #9B6500;
        }

        .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: var(--text);
            font-size: 13px;
        }

        .empty-state i {
            display: block;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .application-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }

        .application-item:last-child {
            border-bottom: none;
        }

        .application-name {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .application-business {
            font-size: 12px;
            color: var(--text);
        }

        .review-button {
            background: var(--safety-red);
            color: white;
            border: none;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border-radius: 7px;
            white-space: nowrap;
        }

        .review-button:hover {
            background: var(--deep-navy);
            color: white;
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .admin-shell {
                display: block;
            }

            .admin-sidebar {
                width: 100%;
                min-height: auto;
                padding: 15px;
            }

            .sidebar-caption,
            .sidebar-bottom {
                display: none;
            }

        

            .sidebar-link {
                white-space: nowrap;
                margin: 0;
                padding: 9px 12px;
            }

            .admin-header {
                padding: 0 18px;
                height: 65px;
            }

            .admin-content {
                padding: 23px 16px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-value {
                font-size: 24px;
            }
        }

        @media (max-width: 420px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<div class="admin-shell">

    <!-- Admin Sidebar -->

    <aside class="admin-sidebar">

        <a href="<?= APP_URL ?>/admin/dashboard" class="brand">
            servora<span>.</span>
        </a>

        <div class="sidebar-caption">
            Administration
        </div>

        <nav>

            <a
                href="<?= APP_URL ?>/admin/dashboard"
                class="sidebar-link active"
            >
                <i class="bi bi-grid-1x2"></i>
                Overview
            </a>

            <a
                href="<?= APP_URL ?>/admin/provider-applications"
                class="sidebar-link"
            >
                <i class="bi bi-file-earmark-check"></i>
                Provider Applications

                <?php if (($stats['pending_applications'] ?? 0) > 0): ?>
                    <span class="badge bg-danger ms-auto">
                        <?= (int) $stats['pending_applications'] ?>
                    </span>
                <?php endif; ?>

            </a>

        </nav>

        <div class="sidebar-caption">
            Account
        </div>

        <div class="sidebar-bottom">

            <a
                href="<?= APP_URL ?>/logout"
                class="sidebar-link logout-link"
            >
                <i class="bi bi-box-arrow-left"></i>
                Logout
            </a>

        </div>

    </aside>


    <!-- Main Dashboard -->

    <main class="admin-main">

        <!-- Header -->

        <header class="admin-header">

            <h5 class="header-title">
                Admin Workspace
            </h5>

            <div class="admin-user">

                <div class="text-end d-none d-sm-block">

                    <div class="fw-bold small">
                        <?= htmlspecialchars($adminName) ?>
                    </div>

                    <div class="text-muted" style="font-size: 11px;">
                        Administrator
                    </div>

                </div>

                <div class="admin-avatar">
                    <?= htmlspecialchars(
                        strtoupper(substr($adminName, 0, 1))
                    ) ?>
                </div>

            </div>

        </header>


        <!-- Dashboard Content -->

        <section class="admin-content">

            <h1 class="page-heading">
                Dashboard Overview
            </h1>

            <p class="page-description">
                Welcome back, <?= htmlspecialchars($adminName) ?>.
                Here's what's happening on Servora.
            </p>


            <!-- Statistics Cards -->

            <div class="stats-grid">

                <?php foreach ($statCards as $card): ?>

                    <div class="stat-card">

                        <div class="stat-top">

                            <div class="stat-icon">
                                <i class="bi <?= htmlspecialchars($card['icon']) ?>"></i>
                            </div>

                        </div>

                        <div class="stat-value">
                            <?= number_format((int) $card['value']) ?>
                        </div>

                        <div class="stat-label">
                            <?= htmlspecialchars($card['label']) ?>
                        </div>

                        <div class="stat-description">
                            <?= htmlspecialchars($card['description']) ?>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


            <!-- Recent Bookings and Applications -->

            <div class="row g-4">

                <!-- Recent Bookings -->

                <div class="col-xl-7">

                    <div class="dashboard-card">

                        <div class="dashboard-card-header">

                            <h5>Recent Bookings</h5>

                            <span class="text-muted small">
                                Latest 5 records
                            </span>

                        </div>

                        <?php if (empty($recentBookings)): ?>

                            <div class="empty-state">
                                <i class="bi bi-calendar-x"></i>
                                No bookings available yet.
                            </div>

                        <?php else: ?>

                            <div class="table-responsive">

                                <table class="table mb-0">

                                    <thead>
                                        <tr>
                                            <th>Booking</th>
                                            <th>Customer</th>
                                            <th>Service</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php foreach ($recentBookings as $booking): ?>

                                            <tr>

                                                <td class="fw-bold">
                                                    <?= htmlspecialchars(
                                                        $booking['booking_number']
                                                    ) ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars(
                                                        $booking['customer_name'] ?? 'Unknown'
                                                    ) ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars(
                                                        $booking['service_title'] ?? 'Unknown'
                                                    ) ?>
                                                </td>

                                                <td>

                                                    <span class="status-badge
                                                        <?= ($booking['status'] === 'pending')
                                                            ? 'status-pending'
                                                            : ''
                                                        ?>">

                                                        <?= htmlspecialchars(
                                                            str_replace(
                                                                '_',
                                                                ' ',
                                                                $booking['status']
                                                            )
                                                        ) ?>

                                                    </span>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    </tbody>

                                </table>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- Pending Applications -->

                <div class="col-xl-5">

                    <div class="dashboard-card">

                        <div class="dashboard-card-header">

                            <h5>Pending Applications</h5>

                            <a
                                href="<?= APP_URL ?>/admin/provider-applications"
                                class="view-link"
                            >
                                View All
                            </a>

                        </div>

                        <?php if (empty($recentApplications)): ?>

                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                No pending provider applications.
                            </div>

                        <?php else: ?>

                            <?php foreach ($recentApplications as $application): ?>

                                <div class="application-item">

                                    <div>

                                        <div class="application-name">
                                            <?= htmlspecialchars(
                                                $application['applicant_name']
                                            ) ?>
                                        </div>

                                        <div class="application-business">
                                            <?= htmlspecialchars(
                                                $application['business_name']
                                            ) ?>
                                        </div>

                                        <div class="application-business">
                                            <?= htmlspecialchars(
                                                $application['category_name']
                                                ?? 'Uncategorized'
                                            ) ?>
                                        </div>

                                    </div>

                                    <a
                                        href="<?= APP_URL ?>/admin/provider-application/details?user_id=<?= (int) $application['user_id'] ?>"
                                        class="review-button"
                                    >
                                        Review
                                    </a>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
