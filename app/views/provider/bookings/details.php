
<?php
$activePage = 'bookings';
$pageTitle = 'Booking Details';

require APP_ROOT . '/app/views/provider/layouts/header.php';

$escape = function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$statusLabels = [
    'pending' => 'Pending',
    'accepted' => 'Accepted',
    'rejected' => 'Rejected',
    'in_progress' => 'In Progress',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled'
];

$allowedStatuses = array_keys($statusLabels);

$status = $booking['status'] ?? 'pending';

$statusClass = in_array($status, $allowedStatuses, true)
    ? $status
    : 'pending';

$statusLabel = $statusLabels[$statusClass];

$bookingDate = !empty($booking['booking_date'])
    ? date('d M Y', strtotime($booking['booking_date']))
    : 'Not available';

$bookingTime = !empty($booking['booking_time'])
    ? date('h:i A', strtotime($booking['booking_time']))
    : 'Not available';
?>

<div class="provider-page provider-booking-details-page">

    <div class="provider-page-heading">

        <div>
            <span class="provider-eyebrow">
                <i class="bi bi-calendar2-check"></i>
                BOOKING MANAGEMENT
            </span>

            <h1>Booking Details</h1>

            <p>
                Review the appointment, customer information and booking status.
            </p>
        </div>

        <a href="<?= APP_URL ?>/provider/bookings"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>
            Back to Bookings

        </a>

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

    <div class="provider-booking-detail-layout">

        <!-- Main information column -->
        <div class="provider-booking-detail-main">

            <!-- Booking summary -->
            <section class="provider-detail-card">

                <div class="provider-detail-card-heading">

                    <div>
                        <span class="provider-section-label">
                            BOOKING REFERENCE
                        </span>

                        <h2>
                            <?= $escape($booking['booking_number'] ?? '') ?>
                        </h2>

                        <p>
                            Booking information and appointment summary
                        </p>
                    </div>

                    <span class="provider-booking-status <?= $escape($statusClass) ?>">
                        <span></span>
                        <?= $escape($statusLabel) ?>
                    </span>

                </div>

                <div class="provider-detail-summary">

                    <div class="provider-detail-summary-item">
                        <span class="provider-detail-summary-icon">
                            <i class="bi bi-briefcase"></i>
                        </span>

                        <div>
                            <small>Service</small>
                            <strong>
                                <?= $escape($booking['service_title'] ?? 'Service') ?>
                            </strong>
                        </div>
                    </div>

                    <div class="provider-detail-summary-item">
                        <span class="provider-detail-summary-icon">
                            <i class="bi bi-currency-rupee"></i>
                        </span>

                        <div>
                            <small>Booking Amount</small>
                            <strong class="provider-detail-price">
                                ₹<?= number_format((float) ($booking['price'] ?? 0), 2) ?>
                            </strong>
                        </div>
                    </div>

                    <div class="provider-detail-summary-item">
                        <span class="provider-detail-summary-icon">
                            <i class="bi bi-calendar-event"></i>
                        </span>

                        <div>
                            <small>Appointment Date</small>
                            <strong><?= $escape($bookingDate) ?></strong>
                        </div>
                    </div>

                    <div class="provider-detail-summary-item">
                        <span class="provider-detail-summary-icon">
                            <i class="bi bi-clock"></i>
                        </span>

                        <div>
                            <small>Appointment Time</small>
                            <strong><?= $escape($bookingTime) ?></strong>
                        </div>
                    </div>

                </div>

            </section>

            <!-- Customer information -->
            <section class="provider-detail-card">

                <div class="provider-detail-card-heading">

                    <div>
                        <span class="provider-section-label">
                            CUSTOMER INFORMATION
                        </span>

                        <h2>Customer details</h2>

                        <p>
                            Contact information for this booking.
                        </p>
                    </div>

                    <span class="provider-detail-heading-icon">
                        <i class="bi bi-person"></i>
                    </span>

                </div>

                <div class="provider-detail-information-list">

                    <div class="provider-detail-information-item">
                        <span class="provider-detail-information-icon">
                            <i class="bi bi-person"></i>
                        </span>

                        <div>
                            <small>Customer Name</small>
                            <strong>
                                <?= $escape($booking['customer_name'] ?? 'Not provided') ?>
                            </strong>
                        </div>
                    </div>

                    <div class="provider-detail-information-item">
                        <span class="provider-detail-information-icon">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <div>
                            <small>Email Address</small>
                            <strong>
                                <?= $escape($booking['customer_email'] ?? 'Not provided') ?>
                            </strong>
                        </div>
                    </div>

                    <div class="provider-detail-information-item">
                        <span class="provider-detail-information-icon">
                            <i class="bi bi-telephone"></i>
                        </span>

                        <div>
                            <small>Phone Number</small>
                            <strong>
                                <?= $escape($booking['customer_phone'] ?: 'Not provided') ?>
                            </strong>
                        </div>
                    </div>

                </div>

            </section>

            <!-- Service location -->
            <section class="provider-detail-card">

                <div class="provider-detail-card-heading">

                    <div>
                        <span class="provider-section-label">
                            SERVICE LOCATION
                        </span>

                        <h2>Customer address</h2>

                        <p>
                            Location where the service is requested.
                        </p>
                    </div>

                    <span class="provider-detail-heading-icon">
                        <i class="bi bi-geo-alt"></i>
                    </span>

                </div>

                <div class="provider-address-box">

                    <span class="provider-address-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </span>

                    <div>
                        <strong>
                            <?= nl2br($escape($booking['service_address'] ?? 'Address not provided')) ?>
                        </strong>

                        <p>
                            <?= $escape($booking['city'] ?? '') ?>
                            <?php if (!empty($booking['state'])): ?>
                                , <?= $escape($booking['state']) ?>
                            <?php endif; ?>
                            <?php if (!empty($booking['pincode'])): ?>
                                - <?= $escape($booking['pincode']) ?>
                            <?php endif; ?>
                        </p>
                    </div>

                </div>

            </section>

            <!-- Customer message -->
            <section class="provider-detail-card">

                <div class="provider-detail-card-heading">

                    <div>
                        <span class="provider-section-label">
                            CUSTOMER MESSAGE
                        </span>

                        <h2>Additional instructions</h2>

                        <p>
                            Notes or requirements shared by the customer.
                        </p>
                    </div>

                    <span class="provider-detail-heading-icon">
                        <i class="bi bi-chat-left-text"></i>
                    </span>

                </div>

                <?php if (!empty($booking['customer_message'])): ?>

                    <div class="provider-customer-message">
                        <?= nl2br($escape($booking['customer_message'])) ?>
                    </div>

                <?php else: ?>

                    <div class="provider-no-message">
                        <i class="bi bi-chat-square"></i>
                        The customer has not provided any additional instructions.
                    </div>

                <?php endif; ?>

            </section>

            <!-- Customer review -->
            <?php if ($status === 'completed'): ?>

                <section class="provider-detail-card">

                    <div class="provider-detail-card-heading">

                        <div>
                            <span class="provider-section-label">
                                CUSTOMER FEEDBACK
                            </span>

                            <h2>Service review</h2>

                            <p>
                                Feedback submitted for this completed booking.
                            </p>
                        </div>

                        <span class="provider-detail-heading-icon review">
                            <i class="bi bi-star-fill"></i>
                        </span>

                    </div>

                    <?php if (!empty($review)): ?>

                        <div class="provider-review-rating"
                             aria-label="<?= (int) $review['rating'] ?> out of 5 stars">

                            <?php for ($i = 1; $i <= 5; $i++): ?>

                                <i class="bi <?= $i <= (int) $review['rating']
                                    ? 'bi-star-fill'
                                    : 'bi-star' ?>"></i>

                            <?php endfor; ?>

                        </div>

                        <strong class="provider-review-customer">
                            <?= $escape($review['customer_name'] ?? $booking['customer_name'] ?? 'Customer') ?>
                        </strong>

                        <?php if (!empty($review['created_at'])): ?>
                            <small class="provider-review-date">
                                <i class="bi bi-calendar3 me-1"></i>
                                Reviewed on
                                <?= date('d M Y', strtotime($review['created_at'])) ?>
                            </small>
                        <?php endif; ?>

                        <div class="provider-customer-message">
                            <?= nl2br($escape($review['comment'] ?? '')) ?>
                        </div>

                    <?php else: ?>

                        <div class="provider-no-message">
                            <i class="bi bi-chat-square-heart"></i>
                            The service has been completed. The customer has not submitted a review yet.
                        </div>

                    <?php endif; ?>

                </section>

            <?php endif; ?>

        </div>

        <!-- Booking action column -->
        <aside class="provider-booking-action-column">

            <section class="provider-booking-action-card">

                <span class="provider-section-label">
                    BOOKING ACTIONS
                </span>

                <h2>Manage request</h2>

                <p class="provider-booking-action-description">
                    Use the available action to update the progress of this booking.
                </p>

                <?php if ($status === 'pending'): ?>

                    <div class="provider-action-notice pending">
                        <i class="bi bi-hourglass-split"></i>
                        This request is waiting for your response.
                    </div>

                    <form method="POST"
                          action="<?= APP_URL ?>/provider/bookings/update-status"
                          class="provider-booking-action-form">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= $escape($csrfToken) ?>">

                        <input type="hidden"
                               name="booking_id"
                               value="<?= (int) $booking['id'] ?>">

                        <input type="hidden"
                               name="status"
                               value="accepted">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-check-circle me-2"></i>
                            Accept Booking

                        </button>

                    </form>

                    <form method="POST"
                          action="<?= APP_URL ?>/provider/bookings/update-status"
                          class="provider-booking-action-form">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= $escape($csrfToken) ?>">

                        <input type="hidden"
                               name="booking_id"
                               value="<?= (int) $booking['id'] ?>">

                        <input type="hidden"
                               name="status"
                               value="rejected">

                        <button type="submit"
                                class="btn btn-outline-danger w-100">

                            <i class="bi bi-x-circle me-2"></i>
                            Reject Booking

                        </button>

                    </form>

                <?php elseif ($status === 'accepted'): ?>

                    <div class="provider-action-notice accepted">
                        <i class="bi bi-check-circle"></i>
                        You have accepted this booking.
                    </div>

                    <form method="POST"
                          action="<?= APP_URL ?>/provider/bookings/update-status"
                          class="provider-booking-action-form">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= $escape($csrfToken) ?>">

                        <input type="hidden"
                               name="booking_id"
                               value="<?= (int) $booking['id'] ?>">

                        <input type="hidden"
                               name="status"
                               value="in_progress">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-play-circle me-2"></i>
                            Start Service

                        </button>

                    </form>

                <?php elseif ($status === 'in_progress'): ?>

                    <div class="provider-action-notice progress">
                        <i class="bi bi-activity"></i>
                        This service is currently in progress.
                    </div>

                    <form method="POST"
                          action="<?= APP_URL ?>/provider/bookings/update-status"
                          class="provider-booking-action-form">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= $escape($csrfToken) ?>">

                        <input type="hidden"
                               name="booking_id"
                               value="<?= (int) $booking['id'] ?>">

                        <input type="hidden"
                               name="status"
                               value="completed">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-check-circle me-2"></i>
                            Complete Service

                        </button>

                    </form>

                <?php elseif ($status === 'completed'): ?>

                    <div class="provider-action-notice completed">
                        <i class="bi bi-check-circle-fill"></i>
                        This booking has been completed successfully.
                    </div>

                <?php elseif ($status === 'rejected'): ?>

                    <div class="provider-action-notice rejected">
                        <i class="bi bi-x-circle-fill"></i>
                        This booking has been rejected.
                    </div>

                <?php elseif ($status === 'cancelled'): ?>

                    <div class="provider-action-notice cancelled">
                        <i class="bi bi-slash-circle"></i>
                        This booking has been cancelled.
                    </div>

                <?php endif; ?>

                <div class="provider-action-divider"></div>

                <a href="<?= APP_URL ?>/provider/bookings"
                   class="provider-action-back-link">

                    <i class="bi bi-arrow-left"></i>
                    Back to all bookings

                </a>

            </section>

            <div class="provider-booking-help-card">

                <span class="provider-booking-help-icon">
                    <i class="bi bi-shield-check"></i>
                </span>

                <h3>Keep your customers informed</h3>

                <p>
                    Update booking statuses as you progress so customers
                    can follow their service request.
                </p>

            </div>

        </aside>

    </div>

</div>

<?php require APP_ROOT . '/app/views/provider/layouts/footer.php'; ?>
