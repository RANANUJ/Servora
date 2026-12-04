
<?php
$activePage = 'bookings';
$pageTitle = 'Bookings';

require APP_ROOT . '/app/views/provider/layouts/header.php';

$escape = function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$totalBookings = count($bookings ?? []);
$pendingBookings = 0;
$activeBookings = 0;
$completedBookings = 0;

foreach (($bookings ?? []) as $booking) {
    $status = $booking['status'] ?? '';

    if ($status === 'pending') {
        $pendingBookings++;
    }

    if (in_array($status, ['accepted', 'in_progress'], true)) {
        $activeBookings++;
    }

    if ($status === 'completed') {
        $completedBookings++;
    }
}

$statusLabels = [
    'pending' => 'Pending',
    'accepted' => 'Accepted',
    'rejected' => 'Rejected',
    'in_progress' => 'In Progress',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled'
];

$allowedStatuses = array_keys($statusLabels);
?>

<div class="provider-page provider-bookings-page">

    <div class="provider-page-heading provider-bookings-heading">

        <div>
            <span class="provider-eyebrow">
                <i class="bi bi-calendar2-check"></i>
                BOOKING MANAGEMENT
            </span>

            <h1>Customer Bookings</h1>

            <p>
                Manage customer requests, appointments and service progress.
            </p>
        </div>

        <div class="provider-bookings-heading-status">
            <span class="provider-status-dot"></span>
            Provider Workspace
        </div>

    </div>

    <?php if (!empty($bookingMessage)): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            <?= $escape($bookingMessage) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($bookingError)): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= $escape($bookingError) ?>
        </div>
    <?php endif; ?>

    <!-- Booking statistics -->
    <div class="provider-booking-stats">

        <div class="provider-booking-stat">
            <div class="provider-booking-stat-top">
                <span>Total Bookings</span>
                <span class="provider-booking-stat-icon red">
                    <i class="bi bi-calendar2-week"></i>
                </span>
            </div>
            <strong><?= $totalBookings ?></strong>
            <small>All customer requests</small>
        </div>

        <div class="provider-booking-stat">
            <div class="provider-booking-stat-top">
                <span>Pending Requests</span>
                <span class="provider-booking-stat-icon coral">
                    <i class="bi bi-hourglass-split"></i>
                </span>
            </div>
            <strong><?= $pendingBookings ?></strong>
            <small>Awaiting your response</small>
        </div>

        <div class="provider-booking-stat">
            <div class="provider-booking-stat-top">
                <span>Active Bookings</span>
                <span class="provider-booking-stat-icon navy">
                    <i class="bi bi-activity"></i>
                </span>
            </div>
            <strong><?= $activeBookings ?></strong>
            <small>Accepted or in progress</small>
        </div>

        <div class="provider-booking-stat">
            <div class="provider-booking-stat-top">
                <span>Completed</span>
                <span class="provider-booking-stat-icon green">
                    <i class="bi bi-check2-circle"></i>
                </span>
            </div>
            <strong><?= $completedBookings ?></strong>
            <small>Successfully finished</small>
        </div>

    </div>

    <!-- Booking list -->
    <div class="provider-booking-list-panel">

        <div class="provider-booking-list-heading">

            <div>
                <span class="provider-section-label">
                    YOUR BUSINESS ACTIVITY
                </span>

                <h2>All Customer Requests</h2>

                <p>
                    View the details and current status of each booking.
                </p>
            </div>

            <span class="provider-booking-count">
                <?= $totalBookings ?>
                <?= $totalBookings === 1 ? 'Booking' : 'Bookings' ?>
            </span>

        </div>

        <?php if (empty($bookings)): ?>

            <div class="provider-booking-empty">

                <div class="provider-booking-empty-icon">
                    <i class="bi bi-calendar2-x"></i>
                </div>

                <h3>No bookings yet</h3>

                <p>
                    When a customer books one of your services,
                    the request and appointment details will appear here.
                </p>

                <a href="<?= APP_URL ?>/provider/services"
                   class="btn btn-primary">
                    <i class="bi bi-briefcase me-2"></i>
                    View My Services
                </a>

            </div>

        <?php else: ?>

            <div class="provider-booking-cards">

                <?php foreach ($bookings as $booking): ?>

                    <?php
                    $status = $booking['status'] ?? 'pending';

                    $statusClass = in_array($status, $allowedStatuses, true)
                        ? $status
                        : 'pending';

                    $statusLabel = $statusLabels[$statusClass];
                    ?>

                    <article class="provider-booking-card">

                        <div class="provider-booking-card-top">

                            <div class="provider-booking-service">

                                <span class="provider-booking-reference">
                                    BOOKING #<?= $escape($booking['booking_number'] ?? '') ?>
                                </span>

                                <h3>
                                    <?= $escape($booking['service_title'] ?? 'Service') ?>
                                </h3>

                            </div>

                            <span class="provider-booking-status <?= $escape($statusClass) ?>">
                                <span></span>
                                <?= $escape($statusLabel) ?>
                            </span>

                        </div>

                        <div class="provider-booking-card-info">

                            <div class="provider-booking-info-item">
                                <span class="provider-booking-info-icon">
                                    <i class="bi bi-person"></i>
                                </span>

                                <div>
                                    <small>Customer</small>
                                    <strong>
                                        <?= $escape($booking['customer_name'] ?? 'Customer') ?>
                                    </strong>
                                </div>
                            </div>

                            <div class="provider-booking-info-item">
                                <span class="provider-booking-info-icon">
                                    <i class="bi bi-calendar-event"></i>
                                </span>

                                <div>
                                    <small>Appointment Date</small>
                                    <strong>
                                        <?= !empty($booking['booking_date'])
                                            ? date('d M Y', strtotime($booking['booking_date']))
                                            : 'Not available' ?>
                                    </strong>
                                </div>
                            </div>

                            <div class="provider-booking-info-item">
                                <span class="provider-booking-info-icon">
                                    <i class="bi bi-clock"></i>
                                </span>

                                <div>
                                    <small>Appointment Time</small>
                                    <strong>
                                        <?= !empty($booking['booking_time'])
                                            ? date('h:i A', strtotime($booking['booking_time']))
                                            : 'Not available' ?>
                                    </strong>
                                </div>
                            </div>

                        </div>

                        <div class="provider-booking-card-footer">

                            <div>
                                <small>Booking Amount</small>
                                <strong class="provider-booking-amount">
                                    ₹<?= number_format((float) ($booking['price'] ?? 0), 2) ?>
                                </strong>
                            </div>

                            <a href="<?= APP_URL ?>/provider/bookings/details?id=<?= (int) $booking['id'] ?>"
                               class="provider-booking-view-btn">

                                View Booking Details
                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

    <a href="<?= APP_URL ?>/provider/dashboard"
       class="provider-booking-back-link">

        <i class="bi bi-arrow-left"></i>
        Back to Overview

    </a>

</div>

<?php require APP_ROOT . '/app/views/provider/layouts/footer.php'; ?>
