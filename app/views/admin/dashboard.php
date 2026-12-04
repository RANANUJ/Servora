
<?php

$pageTitle = $pageTitle ?? 'Admin Overview';
$activePage = 'overview';

require APP_ROOT . '/app/views/admin/layouts/header.php';

$adminName = $_SESSION['user_name'] ?? 'Administrator';

$statCards = [
    [
        'label' => 'Total Customers',
        'value' => $stats['total_customers'] ?? 0,
        'icon' => 'bi-people-fill',
        'description' => 'Registered customers',
        'class' => 'stat-red'
    ],
    [
        'label' => 'Approved Providers',
        'value' => $stats['total_providers'] ?? 0,
        'icon' => 'bi-person-check-fill',
        'description' => 'Active provider profiles',
        'class' => 'stat-navy'
    ],
    [
        'label' => 'Pending Applications',
        'value' => $stats['pending_applications'] ?? 0,
        'icon' => 'bi-file-earmark-check-fill',
        'description' => 'Require your attention',
        'class' => 'stat-coral'
    ],
    [
        'label' => 'Total Services',
        'value' => $stats['total_services'] ?? 0,
        'icon' => 'bi-briefcase-fill',
        'description' => 'Services listed',
        'class' => 'stat-dark'
    ],
    [
        'label' => 'Total Bookings',
        'value' => $stats['total_bookings'] ?? 0,
        'icon' => 'bi-calendar-check-fill',
        'description' => 'Bookings on Servora',
        'class' => 'stat-blue'
    ],
    [
        'label' => 'Total Reviews',
        'value' => $stats['total_reviews'] ?? 0,
        'icon' => 'bi-star-fill',
        'description' => 'Customer feedback',
        'class' => 'stat-yellow'
    ],
    [
        'label' => 'Categories',
        'value' => $stats['total_categories'] ?? 0,
        'icon' => 'bi-grid-fill',
        'description' => 'Service categories',
        'class' => 'stat-green'
    ],
    [
        'label' => 'New Messages',
        'value' => $stats['new_messages'] ?? 0,
        'icon' => 'bi-envelope-fill',
        'description' => 'New contact messages',
        'class' => 'stat-purple'
    ]
];

?>

<style>
    /* Dashboard welcome section */

    .dashboard-welcome {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 28px 30px;
        margin-bottom: 28px;
        border-radius: 16px;
        background: var(--deep-navy);
        color: #FFFFFF;
        position: relative;
        overflow: hidden;
    }

    .dashboard-welcome::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: 8%;
        top: -135px;
        border: 35px solid rgba(255,255,255,.05);
        border-radius: 50%;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
    }

    .welcome-eyebrow {
        color: #EF988F;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .welcome-title {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .welcome-description {
        color: #C7D0DD;
        font-size: 13px;
        margin: 0;
    }

    .welcome-action {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    .welcome-action a {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: var(--safety-red);
        color: #FFFFFF;
        text-decoration: none;
        padding: 12px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
    }

    .welcome-action a:hover {
        background: #B50F13;
        transform: translateY(-2px);
    }

    /* Section headings */

    .dashboard-section {
        margin-bottom: 28px;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 17px;
    }

    .section-heading h2 {
        font-size: 17px;
        font-weight: 800;
        margin: 0 0 4px;
        color: var(--deep-navy);
    }

    .section-heading p {
        font-size: 12px;
        color: var(--text-muted);
        margin: 0;
    }

    /* Statistics cards */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
    }

    .stat-card {
        position: relative;
        background: #FFFFFF;
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 19px;
        min-width: 0;
        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(14,26,48,.07);
    }

    .stat-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 20px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .stat-icon.stat-red {
        background: #FCE8E7;
        color: #D21216;
    }

    .stat-icon.stat-navy {
        background: #E9EDF4;
        color: #0E1A30;
    }

    .stat-icon.stat-coral {
        background: #FCEAE7;
        color: #C65E55;
    }

    .stat-icon.stat-dark {
        background: #ECEEF1;
        color: #536071;
    }

    .stat-icon.stat-blue {
        background: #E8F0FC;
        color: #3566A8;
    }

    .stat-icon.stat-yellow {
        background: #FFF4D9;
        color: #A97912;
    }

    .stat-icon.stat-green {
        background: #E5F4EA;
        color: #348254;
    }

    .stat-icon.stat-purple {
        background: #F0EAFE;
        color: #7955B5;
    }

    .stat-indicator {
        font-size: 10px;
        font-weight: 700;
        color: #8A94A3;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .stat-value {
        font-size: 29px;
        font-weight: 800;
        line-height: 1.2;
        color: var(--deep-navy);
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 13px;
        font-weight: 700;
        color: #344054;
        margin-bottom: 4px;
    }

    .stat-description {
        color: var(--text-muted);
        font-size: 11px;
    }

    /* Pending application emphasis */

    .stat-card.highlight-stat {
        border-color: #F0C5C2;
        background: linear-gradient(145deg, #FFFFFF, #FFF8F7);
    }

    .stat-card.highlight-stat .stat-value {
        color: var(--safety-red);
    }

    /* Content panels */

    .dashboard-panel {
        background: #FFFFFF;
        border: 1px solid var(--border-color);
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
    }

    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 21px;
        border-bottom: 1px solid #F0EEEA;
    }

    .panel-title {
        font-size: 15px;
        font-weight: 800;
        color: var(--deep-navy);
        margin: 0 0 4px;
    }

    .panel-subtitle {
        font-size: 11px;
        color: var(--text-muted);
        margin: 0;
    }

    .panel-link {
        font-size: 12px;
        font-weight: 700;
        color: var(--safety-red);
        text-decoration: none;
        white-space: nowrap;
    }

    .panel-link:hover {
        color: var(--deep-navy);
    }

    .panel-count {
        background: #FCE8E7;
        color: var(--safety-red);
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* Bookings table */

    .booking-table {
        margin: 0;
        white-space: nowrap;
        font-size: 12px;
    }

    .booking-table thead th {
        background: #FAF9F7;
        color: #8490A0;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .6px;
        padding: 14px 16px;
        border-bottom: 1px solid #F0EEEA;
    }

    .booking-table tbody td {
        padding: 16px;
        border-bottom: 1px solid #F2F0ED;
        vertical-align: middle;
        color: #536071;
    }

    .booking-table tbody tr:last-child td {
        border-bottom: none;
    }

    .booking-number {
        font-weight: 800;
        color: var(--deep-navy);
    }

    .booking-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        text-transform: capitalize;
        background: #F0F2F5;
        color: #536071;
    }

    .booking-status.pending {
        background: #FFF3D9;
        color: #9B6500;
    }

    /* Application list */

    .application-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 17px 19px;
        border-bottom: 1px solid #F0EEEA;
    }

    .application-row:last-child {
        border-bottom: none;
    }

    .applicant-avatar {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #FCE8E7;
        color: var(--safety-red);
        font-size: 16px;
        font-weight: 800;
    }

    .application-info {
        min-width: 0;
        flex: 1;
    }

    .application-name {
        color: var(--deep-navy);
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .application-business {
        color: var(--text-muted);
        font-size: 11px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .review-button {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #FCE8E7;
        color: var(--safety-red);
        padding: 8px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .review-button:hover {
        background: var(--safety-red);
        color: #FFFFFF;
    }

    /* Empty states */

    .empty-state {
        padding: 38px 15px;
        text-align: center;
        color: var(--text-muted);
        font-size: 12px;
    }

    .empty-state-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 12px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F4F2EE;
        color: #8792A1;
        font-size: 21px;
    }

    .empty-state strong {
        display: block;
        color: var(--deep-navy);
        font-size: 13px;
        margin-bottom: 5px;
    }

    /* Responsive */

    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .dashboard-welcome {
            align-items: flex-start;
            flex-direction: column;
            padding: 23px;
        }

        .welcome-title {
            font-size: 21px;
        }

        .stats-grid {
            gap: 12px;
        }

        .stat-card {
            padding: 15px;
        }

        .stat-value {
            font-size: 25px;
        }

        .panel-header {
            padding: 16px;
        }
    }

    @media (max-width: 420px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .application-row {
            padding: 14px;
        }
    }
</style>

<!-- Welcome banner -->
<div class="dashboard-welcome">

    <div class="welcome-content">

        <div class="welcome-eyebrow">
            Servora Administration
        </div>

        <h2 class="welcome-title">
            Welcome back, <?= htmlspecialchars($adminName) ?>!
        </h2>

        <p class="welcome-description">
            Here's an overview of your platform and the latest activity.
        </p>

    </div>

    <div class="welcome-action">

        <a href="<?= APP_URL ?>/admin/provider-applications">
            <i class="bi bi-person-check-fill"></i>
            Review Applications
        </a>

    </div>

</div>

<!-- Platform statistics -->
<section class="dashboard-section">

    <div class="section-heading">

        <div>
            <h2>Platform Overview</h2>
            <p>Key figures from across your Servora platform.</p>
        </div>

    </div>

    <div class="stats-grid">

        <?php foreach ($statCards as $index => $card): ?>

            <div class="stat-card <?= $index === 2 ? 'highlight-stat' : '' ?>">

                <div class="stat-card-top">

                    <div class="stat-icon <?= htmlspecialchars($card['class']) ?>">
                        <i class="bi <?= htmlspecialchars($card['icon']) ?>"></i>
                    </div>

                    <span class="stat-indicator">
                        <?= $index === 2 ? 'Attention' : 'Overview' ?>
                    </span>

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

</section>

<!-- Recent activity -->
<section class="dashboard-section">

    <div class="section-heading">

        <div>
            <h2>Recent Activity</h2>
            <p>Keep track of bookings and provider applications.</p>
        </div>

    </div>

    <div class="row g-4">

        <!-- Recent bookings -->
        <div class="col-xl-7">

            <div class="dashboard-panel">

                <div class="panel-header">

                    <div>
                        <h3 class="panel-title">Recent Bookings</h3>
                        <p class="panel-subtitle">Latest 5 booking records</p>
                    </div>

                    <span class="panel-count">
                        <?= count($recentBookings ?? []) ?> Records
                    </span>

                </div>

                <?php if (empty($recentBookings)): ?>

                    <div class="empty-state">

                        <div class="empty-state-icon">
                            <i class="bi bi-calendar-x"></i>
                        </div>

                        <strong>No bookings yet</strong>

                        Bookings will appear here when customers make reservations.

                    </div>

                <?php else: ?>

                    <div class="table-responsive">

                        <table class="table booking-table">

                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($recentBookings as $booking): ?>

                                    <tr>

                                        <td>
                                            <span class="booking-number">
                                                <?= htmlspecialchars($booking['booking_number'] ?? 'N/A') ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($booking['customer_name'] ?? 'Unknown') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($booking['service_title'] ?? 'Unknown') ?>
                                        </td>

                                        <td>

                                            <?php
                                            $bookingStatus = $booking['status'] ?? 'unknown';
                                            ?>

                                            <span class="booking-status <?= $bookingStatus === 'pending' ? 'pending' : '' ?>">
                                                <?= htmlspecialchars(str_replace('_', ' ', $bookingStatus)) ?>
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

        <!-- Pending provider applications -->
        <div class="col-xl-5">

            <div class="dashboard-panel">

                <div class="panel-header">

                    <div>
                        <h3 class="panel-title">Provider Applications</h3>
                        <p class="panel-subtitle">Waiting for admin review</p>
                    </div>

                    <a
                        href="<?= APP_URL ?>/admin/provider-applications"
                        class="panel-link"
                    >
                        View All <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

                <?php if (empty($recentApplications)): ?>

                    <div class="empty-state">

                        <div class="empty-state-icon">
                            <i class="bi bi-inbox"></i>
                        </div>

                        <strong>All caught up!</strong>

                        There are no pending provider applications.

                    </div>

                <?php else: ?>

                    <?php foreach ($recentApplications as $application): ?>

                        <div class="application-row">

                            <div class="applicant-avatar">
                                <i class="bi bi-person-fill"></i>
                            </div>

                            <div class="application-info">

                                <div class="application-name">
                                    <?= htmlspecialchars($application['applicant_name'] ?? 'Unknown Applicant') ?>
                                </div>

                                <div class="application-business">
                                    <?= htmlspecialchars($application['business_name'] ?? 'Business name unavailable') ?>
                                </div>

                                <div class="application-business">
                                    <?= htmlspecialchars($application['category_name'] ?? 'Uncategorized') ?>
                                </div>

                            </div>

                            <a
                                href="<?= APP_URL ?>/admin/provider-application/details?user_id=<?= (int) $application['user_id'] ?>"
                                class="review-button"
                            >
                                Review <i class="bi bi-arrow-up-right"></i>
                            </a>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>

<?php
require APP_ROOT . '/app/views/admin/layouts/footer.php';
?>
