
<?php
$escape = function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$user = $user ?? [];
$provider = $provider ?? [];
$stats = $stats ?? [];
$recentBookings = $recentBookings ?? [];
$recentReviews = $recentReviews ?? [];
$ratingSummary = $ratingSummary ?? [];

$providerName = $provider['business_name'] ?? 'Your Business';
$ownerName = $user['name'] ?? 'Provider';
$city = $provider['city'] ?? '';
$state = $provider['state'] ?? '';
$averageRating = (float) ($ratingSummary['average_rating'] ?? 0);
$reviewCount = (int) ($ratingSummary['review_count'] ?? 0);

$statusClass = function ($status) {
    $classes = [
        'pending' => 'pending',
        'accepted' => 'accepted',
        'in_progress' => 'progress',
        'completed' => 'completed',
        'rejected' => 'rejected',
        'cancelled' => 'cancelled'
    ];

    return $classes[$status] ?? 'default';
};

$statusLabel = function ($status) {
    return ucwords(str_replace('_', ' ', (string) $status));
};

$activePage = 'dashboard';
$pageTitle = 'Overview';

require APP_ROOT . '/app/views/provider/layouts/header.php';
?>

<div class="provider-page">

    <section class="provider-page-heading">
        <div>
            <span class="provider-eyebrow">YOUR PROVIDER WORKSPACE</span>
            <h1>Welcome back, <?= $escape($ownerName) ?> <span>✦</span></h1>
            <p>Here is what's happening with your business on Servora.</p>
        </div>

        <a href="<?= APP_URL ?>/provider/services/create" class="provider-primary-btn">
            <i class="bi bi-plus-lg"></i>
            Add New Service
        </a>
    </section>

    <section class="provider-welcome-card">
        <div class="provider-welcome-icon">
            <i class="bi bi-shop"></i>
        </div>

        <div class="provider-welcome-info">
            <span>YOUR BUSINESS</span>
            <h2><?= $escape($providerName) ?></h2>
            <p>
                <i class="bi bi-geo-alt"></i>
                <?= $escape(trim($city . ($city && $state ? ', ' : '') . $state) ?: 'Location not added') ?>
            </p>
        </div>

        <div class="provider-account-status">
            <span class="status-dot"></span>
            Approved provider
        </div>

        <a href="<?= APP_URL ?>/provider/profile/edit" class="provider-welcome-edit">
            <i class="bi bi-pencil-square"></i> Edit profile
        </a>
    </section>

    <section class="provider-stats-grid">
        <article class="provider-stat-card">
            <div class="provider-stat-top">
                <span>Total bookings</span>
                <div class="provider-stat-icon red"><i class="bi bi-calendar2-check"></i></div>
            </div>
            <strong><?= (int) ($stats['total_bookings'] ?? 0) ?></strong>
            <p>All customer requests</p>
        </article>

        <article class="provider-stat-card">
            <div class="provider-stat-top">
                <span>Pending requests</span>
                <div class="provider-stat-icon coral"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <strong><?= (int) ($stats['pending_bookings'] ?? 0) ?></strong>
            <p>Need your response</p>
        </article>

        <article class="provider-stat-card">
            <div class="provider-stat-top">
                <span>Completed jobs</span>
                <div class="provider-stat-icon navy"><i class="bi bi-check2-circle"></i></div>
            </div>
            <strong><?= (int) ($stats['completed_bookings'] ?? 0) ?></strong>
            <p>Successfully completed</p>
        </article>

        <article class="provider-stat-card">
            <div class="provider-stat-top">
                <span>Active services</span>
                <div class="provider-stat-icon soft"><i class="bi bi-tools"></i></div>
            </div>
            <strong><?= (int) ($stats['active_services'] ?? 0) ?></strong>
            <p><?= (int) ($stats['total_services'] ?? 0) ?> services listed in total</p>
        </article>
    </section>

    <section class="provider-overview-grid">

        <article class="provider-panel-card provider-rating-card">
            <div class="provider-panel-heading">
                <div>
                    <span class="provider-panel-kicker">CUSTOMER FEEDBACK</span>
                    <h2>Your rating</h2>
                    <p>Based on your published customer reviews</p>
                </div>
                <span class="provider-panel-heading-icon"><i class="bi bi-star"></i></span>
            </div>

            <div class="provider-rating-content">
                <strong><?= number_format($averageRating, 1) ?></strong>
                <div>
                    <div class="provider-rating-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?= $i <= round($averageRating) ? '-fill' : '' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span><?= $reviewCount ?> published <?= $reviewCount === 1 ? 'review' : 'reviews' ?></span>
                </div>
            </div>

            <a href="<?= APP_URL ?>/provider/reviews" class="provider-panel-link">
                View customer reviews <i class="bi bi-arrow-right"></i>
            </a>
        </article>

        <article class="provider-panel-card provider-booking-summary">
            <div class="provider-panel-heading">
                <div>
                    <span class="provider-panel-kicker">BOOKING ACTIVITY</span>
                    <h2>Booking summary</h2>
                    <p>Current status of your requests</p>
                </div>
                <span class="provider-panel-heading-icon"><i class="bi bi-clipboard-data"></i></span>
            </div>

            <div class="provider-summary-list">
                <div><span><i class="summary-dot dot-pending"></i> Pending</span><strong><?= (int) ($stats['pending_bookings'] ?? 0) ?></strong></div>
                <div><span><i class="summary-dot dot-accepted"></i> Accepted</span><strong><?= (int) ($stats['accepted_bookings'] ?? 0) ?></strong></div>
                <div><span><i class="summary-dot dot-progress"></i> In progress</span><strong><?= (int) ($stats['ongoing_bookings'] ?? 0) ?></strong></div>
                <div><span><i class="summary-dot dot-completed"></i> Completed</span><strong><?= (int) ($stats['completed_bookings'] ?? 0) ?></strong></div>
            </div>
        </article>

    </section>

    <section class="provider-panel-card provider-recent-bookings">
        <div class="provider-panel-heading">
            <div>
                <span class="provider-panel-kicker">LATEST CUSTOMER ACTIVITY</span>
                <h2>Recent bookings</h2>
                <p>Keep track of the latest requests received by your business.</p>
            </div>
            <a href="<?= APP_URL ?>/provider/bookings" class="provider-panel-link">
                View all bookings <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <?php if (!empty($recentBookings)): ?>
            <div class="table-responsive">
                <table class="table provider-table align-middle">
                    <thead>
                        <tr>
                            <th>Booking details</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Appointment</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentBookings as $booking): ?>
                            <?php $bookingStatus = $booking['status'] ?? 'pending'; ?>
                            <tr>
                                <td>
                                    <strong><?= $escape($booking['booking_number'] ?? '') ?></strong>
                                    <small class="d-block">#<?= (int) ($booking['id'] ?? 0) ?></small>
                                </td>
                                <td>
                                    <strong><?= $escape($booking['customer_name'] ?? 'Customer') ?></strong>
                                    <small class="d-block"><?= $escape($booking['customer_phone'] ?? '') ?></small>
                                </td>
                                <td><?= $escape($booking['service_title'] ?? 'Service') ?></td>
                                <td>
                                    <?= !empty($booking['booking_date']) ? date('d M Y', strtotime($booking['booking_date'])) : 'Not set' ?>
                                    <small class="d-block">
                                        <?= !empty($booking['booking_time']) ? date('h:i A', strtotime($booking['booking_time'])) : '' ?>
                                    </small>
                                </td>
                                <td><strong>₹<?= number_format((float) ($booking['price'] ?? 0), 2) ?></strong></td>
                                <td>
                                    <span class="provider-status-badge <?= $escape($statusClass($bookingStatus)) ?>">
                                        <?= $escape($statusLabel($bookingStatus)) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="provider-empty-state">
                <span><i class="bi bi-calendar2-x"></i></span>
                <h3>No bookings yet</h3>
                <p>When customers book one of your services, their requests will appear here.</p>
                <a href="<?= APP_URL ?>/provider/services" class="provider-outline-btn">Manage my services</a>
            </div>
        <?php endif; ?>
    </section>

    <section class="provider-panel-card provider-recent-reviews">
        <div class="provider-panel-heading">
            <div>
                <span class="provider-panel-kicker">WHAT CUSTOMERS SAY</span>
                <h2>Recent reviews</h2>
                <p>Feedback shared by customers after completed bookings.</p>
            </div>
            <a href="<?= APP_URL ?>/provider/reviews" class="provider-panel-link">
                All reviews <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <?php if (!empty($recentReviews)): ?>
            <div class="provider-review-list">
                <?php foreach ($recentReviews as $review): ?>
                    <article class="provider-review-row">
                        <div class="provider-review-avatar">
                            <?= $escape(strtoupper(substr($review['customer_name'] ?? 'C', 0, 1))) ?>
                        </div>
                        <div class="provider-review-copy">
                            <div class="provider-review-title">
                                <strong><?= $escape($review['customer_name'] ?? 'Customer') ?></strong>
                                <span class="provider-review-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= (int) ($review['rating'] ?? 0) ? '-fill' : '' ?>"></i>
                                    <?php endfor; ?>
                                </span>
                            </div>
                            <span class="provider-review-service"><?= $escape($review['service_title'] ?? 'Service') ?></span>
                            <p><?= $escape($review['comment'] ?? 'No written comment was provided.') ?></p>
                            <small><?= !empty($review['created_at']) ? date('d M Y', strtotime($review['created_at'])) : '' ?></small>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="provider-empty-state compact">
                <span><i class="bi bi-chat-square-heart"></i></span>
                <h3>No reviews yet</h3>
                <p>Customer reviews will appear here after they review completed bookings.</p>
            </div>
        <?php endif; ?>
    </section>

</div>

<?php require APP_ROOT . '/app/views/provider/layouts/footer.php'; ?>
