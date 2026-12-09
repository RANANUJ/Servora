
<?php

$bookings = $bookings ?? [];

$activePage = 'bookings';
$pageTitle = 'My Bookings';

$totalBookings = (int) ($totalBookings ?? count($bookings));
$currentPage = max(1, (int) ($currentPage ?? 1));
$totalPages = max(1, (int) ($totalPages ?? 1));

$unreadNotifications = $unreadNotifications ?? 0;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function customerBookingStatusClass($status)
{
    $map = [
        'pending'     => 'pending',
        'accepted'    => 'accepted',
        'in_progress' => 'progress',
        'completed'   => 'completed',
        'rejected'    => 'rejected',
        'cancelled'   => 'cancelled'
    ];

    return $map[strtolower((string) $status)] ?? 'pending';
}

include APP_ROOT . '/app/views/dashboard/_shell-start.php';

?>

<section class="customer-page-heading-row">
    <div>
        <span class="customer-page-kicker">YOUR ACTIVITY</span>
        <h1>My Bookings</h1>
        <p>Track your service requests and view booking details.</p>
    </div>

    <a class="customer-primary-button" href="<?= APP_URL ?>/services">
        <i class="bi bi-plus-lg"></i> Book a service
    </a>
</section>

<section class="customer-page-panel">

    <div class="customer-panel-heading">
        <div>
            <span class="customer-panel-kicker">BOOKING HISTORY</span>

            <h2>
                <?= $totalBookings ?>
                <?= $totalBookings === 1 ? 'booking' : 'bookings' ?>
            </h2>
        </div>
    </div>

    <?php if (!empty($bookings)): ?>

        <div class="customer-booking-list customer-booking-list-page">

            <?php foreach ($bookings as $booking):

                $status = strtolower($booking['status'] ?? 'pending');

                $providerName = $booking['business_name']
                    ?: ($booking['provider_name'] ?? 'Service provider');

                $bookingUrl = APP_URL . '/booking/details?number='
                    . urlencode($booking['booking_number'] ?? '');

            ?>

                <a
                    class="customer-booking-row customer-booking-row-link"
                    href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8') ?>"
                >

                    <div class="customer-booking-service-icon">
                        <i class="bi bi-tools"></i>
                    </div>

                    <div class="customer-booking-info">

                        <strong>
                            <?= htmlspecialchars($booking['service_title'] ?? 'Service', ENT_QUOTES, 'UTF-8') ?>
                        </strong>

                        <span>
                            <?= htmlspecialchars($providerName, ENT_QUOTES, 'UTF-8') ?>
                        </span>

                        <small>
                            <?= !empty($booking['booking_date'])
                                ? date('d M Y', strtotime($booking['booking_date']))
                                : 'Date not set' ?>

                            <?= !empty($booking['booking_time'])
                                ? ' · ' . date('h:i A', strtotime($booking['booking_time']))
                                : '' ?>

                            · <?= htmlspecialchars($booking['booking_number'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </small>

                    </div>

                    <div class="customer-booking-row-end">

                        <span class="customer-status-pill <?= customerBookingStatusClass($status) ?>">
                            <?= htmlspecialchars(
                                ucwords(str_replace('_', ' ', $status)),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>

                        <i class="bi bi-chevron-right customer-booking-chevron"></i>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

        <?php if ($totalPages > 1): ?>

            <nav class="customer-pagination" aria-label="Booking pages">

                <a
                    class="customer-pagination-link <?= $currentPage <= 1 ? 'disabled' : '' ?>"
                    href="<?= $currentPage > 1 ? APP_URL . '/dashboard/bookings?page=' . ($currentPage - 1) : '#' ?>"
                    <?= $currentPage <= 1 ? 'aria-disabled="true" tabindex="-1"' : '' ?>
                >
                    <i class="bi bi-chevron-left"></i>
                    Previous
                </a>

                <div class="customer-pagination-pages">

                    <?php for ($page = 1; $page <= $totalPages; $page++): ?>

                        <a
                            class="customer-pagination-number <?= $page === $currentPage ? 'active' : '' ?>"
                            href="<?= APP_URL ?>/dashboard/bookings?page=<?= $page ?>"
                            <?= $page === $currentPage ? 'aria-current="page"' : '' ?>
                        >
                            <?= $page ?>
                        </a>

                    <?php endfor; ?>

                </div>

                <a
                    class="customer-pagination-link <?= $currentPage >= $totalPages ? 'disabled' : '' ?>"
                    href="<?= $currentPage < $totalPages ? APP_URL . '/dashboard/bookings?page=' . ($currentPage + 1) : '#' ?>"
                    <?= $currentPage >= $totalPages ? 'aria-disabled="true" tabindex="-1"' : '' ?>
                >
                    Next
                    <i class="bi bi-chevron-right"></i>
                </a>

            </nav>

            <p class="customer-pagination-summary">
                Showing page <?= $currentPage ?> of <?= $totalPages ?>
            </p>

        <?php endif; ?>

    <?php else: ?>

        <div class="customer-empty-state">

            <span>
                <i class="bi bi-calendar2-plus"></i>
            </span>

            <strong>No bookings yet</strong>

            <p>
                Your service requests will appear here after you book a professional.
            </p>

            <a href="<?= APP_URL ?>/services" class="customer-outline-button">
                Explore services
            </a>

        </div>

    <?php endif; ?>

</section>

<?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>
