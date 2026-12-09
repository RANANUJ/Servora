
<?php
/*
|--------------------------------------------------------------------------
| SERVORA - BOOKING DETAILS
|--------------------------------------------------------------------------
| Displays booking information for customers and public visitors.
| Existing booking and review functionality is preserved.
*/

$bookingWorkspaceUser = null;

if (!empty($_SESSION['user_id'])) {
    $bookingWorkspaceUser = (new User())->findById($_SESSION['user_id']);
}

$isCustomerWorkspace = $bookingWorkspaceUser
    && ($bookingWorkspaceUser['role'] ?? '') !== 'admin'
    && ($bookingWorkspaceUser['status'] ?? '') === 'active';

if ($isCustomerWorkspace) {
    $user = $bookingWorkspaceUser;
    $activePage = 'bookings';
    $pageTitle = 'Booking Details';

    $totalBookings = count(
        (new Booking())->getBookingsByCustomer($user['id'])
    );

    $unreadNotifications = (new Notification())
        ->countUnreadByUserId($user['id']);

    include APP_ROOT . '/app/views/dashboard/_shell-start.php';
} else {
    require APP_ROOT . '/app/views/layouts/header.php';
}

/*
|--------------------------------------------------------------------------
| BOOKING DATA
|--------------------------------------------------------------------------
*/

$e = static function ($value) {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$statusLabels = [
    'pending' => 'Pending',
    'accepted' => 'Accepted',
    'rejected' => 'Rejected',
    'in_progress' => 'In Progress',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled'
];

$status = $booking['status'] ?? 'pending';
$statusLabel = $statusLabels[$status] ?? 'Unknown';

$statusClass = match ($status) {
    'pending' => 'pending',
    'accepted' => 'accepted',
    'in_progress' => 'in-progress',
    'completed' => 'completed',
    'rejected', 'cancelled' => 'cancelled',
    default => 'pending'
};

$bookingDate = !empty($booking['booking_date'])
    ? date('d M Y', strtotime($booking['booking_date']))
    : 'Not available';

$bookingTime = !empty($booking['booking_time'])
    ? date('h:i A', strtotime($booking['booking_time']))
    : 'Not available';

$serviceImage = !empty($booking['service_image'])
    ? APP_URL . '/uploads/services/' . rawurlencode(
        basename($booking['service_image'])
    )
    : null;

$serviceTitle = $booking['service_title'] ?? 'Service';
$businessName = $booking['business_name'] ?? 'Service Provider';
$providerName = $booking['provider_name'] ?? 'Not available';

$bookingNumber = $booking['booking_number'] ?? '';
$serviceAddress = $booking['service_address'] ?? '';
$state = $booking['state'] ?? '';
$city = $booking['city'] ?? '';
$pincode = $booking['pincode'] ?? '';

$price = (float) ($booking['price'] ?? 0);

$progressSteps = [
    1 => [
        'title' => 'Requested',
        'description' => 'Booking request submitted',
        'icon' => 'bi-send'
    ],
    2 => [
        'title' => 'Accepted',
        'description' => 'Provider accepted your request',
        'icon' => 'bi-check-circle'
    ],
    3 => [
        'title' => 'In Progress',
        'description' => 'Service is being completed',
        'icon' => 'bi-tools'
    ],
    4 => [
        'title' => 'Completed',
        'description' => 'Service successfully completed',
        'icon' => 'bi-flag'
    ]
];

$progressMap = [
    'pending' => 1,
    'accepted' => 2,
    'in_progress' => 3,
    'completed' => 4
];

$currentStep = $progressMap[$status] ?? 0;
?>

<style>
/* =========================================================
   SERVORA BOOKING DETAILS
========================================================= */

.booking-details-page {
    --booking-red: #D21216;
    --booking-red-dark: #B90F13;
    --booking-navy: #0E1A30;
    --booking-coral: #EF988F;
    --booking-page: #F4F2EE;
    --booking-white: #FFFFFF;
    --booking-text: #687080;
    --booking-border: #E8E6E2;

    min-height: 100vh;
    padding: 30px 0 45px;
    background: var(--booking-page);
    color: var(--booking-navy);
    font-family: 'DM Sans', sans-serif;

    /* Prevent this page from creating a sticky-breaking scroll area */
    overflow: visible !important;
}

.booking-details-page .container {
    max-width: 1450px;
    overflow: visible !important;
}

.booking-details-page .row {
    align-items: flex-start;
    overflow: visible !important;
}

.booking-details-page .col-lg-4,
.booking-details-page .col-lg-8 {
    min-width: 0;
    overflow: visible !important;
}

/* PAGE HEADER */

.booking-page-header {
    margin-bottom: 22px;
}

.booking-back-link {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 20px;
    color: var(--booking-text);
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: color .2s ease;
}

.booking-back-link:hover {
    color: var(--booking-red);
}

.booking-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
}

.booking-eyebrow {
    color: var(--booking-red);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.booking-heading h1 {
    margin: 7px 0 5px;
    color: var(--booking-navy);
    font-size: clamp(25px, 2.5vw, 32px);
    font-weight: 800;
    letter-spacing: -.8px;
}

.booking-heading p {
    margin: 0;
    color: var(--booking-text);
    font-size: 12px;
    line-height: 1.6;
}

/* BOOKING STATUS */

.booking-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 15px;
    border: 1px solid transparent;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.booking-status::before {
    width: 7px;

    height: 7px;
    border-radius: 50%;
    background: currentColor;
    content: "";
}

.booking-status.pending {
    background: #FFF3DE;
    border-color: #F4E1BC;
    color: #A86B12;
}

.booking-status.accepted,
.booking-status.completed {
    background: #EAF5EF;
    border-color: #D1E8DA;
    color: #28734A;
}

.booking-status.in-progress {
    background: #E9EFFB;
    border-color: #D6E0F3;
    color: #365B9B;
}

.booking-status.cancelled {
    background: #FCE8E8;
    border-color: #F3D0D0;
    color: var(--booking-red);
}

/* BOOKING REFERENCE */

.booking-number-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
    padding: 18px 22px;
    border: 1px solid var(--booking-border);
    border-radius: 13px;
    background: var(--booking-white);
    box-shadow: 0 5px 18px rgba(14, 26, 48, .035);
}

.booking-number-copy {
    min-width: 0;
}

.booking-number-card span {
    display: block;
    color: var(--booking-text);
    font-size: 10px;
    font-weight: 700;
}

.booking-number-card h3 {
    overflow-wrap: anywhere;
    margin: 6px 0 0;
    color: var(--booking-navy);
    font-size: 17px;
    font-weight: 800;
    letter-spacing: .2px;
}

.booking-reference-icon,
.booking-heading-icon {
    display: grid;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 11px;
    background: #FBEDEC;
    color: var(--booking-red);
}

.booking-reference-icon {
    width: 43px;
    height: 43px;
    font-size: 19px;
}

.booking-heading-icon {
    width: 35px;
    height: 35px;
    font-size: 15px;
}

/* MAIN CARDS */

.booking-info-card,
.booking-summary-card,
.booking-review-card {
    min-width: 0;
    margin-bottom: 17px;
    padding: 21px 22px;
    border: 1px solid var(--booking-border);
    border-radius: 13px;
    background: var(--booking-white);
    box-shadow: 0 5px 18px rgba(14, 26, 48, .025);
}

.booking-card-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
}

.booking-card-heading h3 {
    margin: 0;
    color: var(--booking-navy);
    font-size: 14px;
    font-weight: 800;
}

/* SERVICE INFORMATION */

.booking-service-info {
    display: flex;
    align-items: center;
    gap: 17px;
    min-width: 0;
}

.booking-service-image,
.booking-service-placeholder {
    width: 105px;
    height: 100px;
    flex: 0 0 105px;
    overflow: hidden;
    border-radius: 11px;
    object-fit: cover;
}

.booking-service-placeholder {
    display: grid;
    place-items: center;
    background: #FBEDEC;
    color: var(--booking-red);
    font-size: 28px;
}

.booking-service-copy {
    min-width: 0;
}

.booking-small-label {
    color: var(--booking-red);
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.booking-service-info h2 {
    overflow-wrap: anywhere;
    margin: 6px 0 9px;
    color: var(--booking-navy);
    font-size: 17px;
    font-weight: 800;
}

.booking-service-info p {
    display: flex;
    align-items: center;
    gap: 7px;
    margin: 5px 0;
    color: var(--booking-text);
    font-size: 11px;
}

.booking-service-info p i {
    color: var(--booking-red);
}

/* APPOINTMENT DETAILS */

.booking-detail-item {
    height: 100%;
    padding: 15px;
    border: 1px solid #EDEBE8;
    border-radius: 10px;
    background: #FAF9F7;
}

.booking-detail-item span {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 9px;
    color: var(--booking-text);
    font-size: 10px;
    font-weight: 600;
}

.booking-detail-item span i {
    color: var(--booking-red);
    font-size: 13px;
}

.booking-detail-item strong {
    display: block;
    color: var(--booking-navy);
    font-size: 14px;
    font-weight: 800;
}

/* SERVICE ADDRESS */

.booking-address {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 15px;
    border: 1px solid #F0E3E0;
    border-radius: 10px;
    background: #FFF9F8;
}

.booking-address > i {
    color: var(--booking-red);
    font-size: 20px;
}

.booking-address strong {
    display: block;
    margin-bottom: 7px;
    color: var(--booking-navy);
    font-size: 12px;
    font-weight: 800;
}

.booking-address p {
    margin: 0 0 4px;
    color: var(--booking-text);
    font-size: 11px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

/* CUSTOMER MESSAGE */

.booking-customer-message {
    margin: 0;
    padding: 14px 15px;
    border: 1px solid #EDEBE8;
    border-radius: 10px;
    background: #FAF9F7;
    color: var(--booking-text);
    font-size: 12px;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

/* BOOKING PROGRESS */

.booking-progress {
    position: relative;
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin: 25px 0 18px;
}

.booking-progress::before {
    position: absolute;
    top: 17px;
    right: 10%;
    left: 10%;
    height: 3px;
    border-radius: 5px;
    background: #EAE8E5;
    content: "";
}

.booking-progress-step {
    position: relative;
    z-index: 1;
    display: flex;
    flex: 1;
    flex-direction: column;
    align-items: center;
    gap: 9px;
    min-width: 0;
    text-align: center;
}

.booking-progress-icon {
    display: grid;
    width: 37px;
    height: 37px;
    place-items: center;
    border: 3px solid var(--booking-white);
    border-radius: 50%;
    background: #EAE8E5;
    color: #9299A5;
    font-size: 13px;
    box-shadow: 0 0 0 1px #EAE8E5;
}

.booking-progress-step.active .booking-progress-icon {
    background: var(--booking-red);
    color: #fff;
    box-shadow: 0 0 0 1px var(--booking-red);
}

.booking-progress-step span {
    color: #9299A5;
    font-size: 9px;
    font-weight: 700;
}

.booking-progress-step.active span {
    color: var(--booking-red);
}

.booking-progress-note {
    margin: 18px 0 0;
    padding: 12px 14px;
    border: 1px solid #F0E3E0;
    border-radius: 9px;
    background: #FFF9F8;
    color: var(--booking-text);
    font-size: 11px;
    line-height: 1.7;
}

.booking-terminal-message {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px;
    border: 1px solid #F3D0D0;
    border-radius: 10px;
    background: #FFF5F5;
}

.booking-terminal-message > i {
    color: var(--booking-red);
    font-size: 19px;
}

.booking-terminal-message strong {
    color: var(--booking-red);
    font-size: 12px;
}

.booking-terminal-message p {
    margin: 5px 0 0;
    color: var(--booking-text);
    font-size: 11px;
    line-height: 1.6;
}

/* =========================================================
   STICKY RIGHT SIDEBAR
   Payment Summary and Need Help move together.
========================================================= */

.booking-sidebar-sticky {
    position: -webkit-sticky;
    position: sticky;
    top: 100px;
    align-self: flex-start;

    display: flex;
    flex-direction: column;
    gap: 17px;

    width: 100%;
    height: fit-content;
    z-index: 2;
}

/* PAYMENT SUMMARY */

.booking-summary-card {
    position: relative;
    top: auto;
    width: 100%;
    margin-bottom: 0;
}

.booking-summary-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: var(--booking-text);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.booking-summary-header i {
    color: var(--booking-red);
    font-size: 19px;
}

.booking-price {
    margin: 23px 0 18px;
}

.booking-price span {
    color: var(--booking-text);
    font-size: 10px;
    font-weight: 600;
}

.booking-price h2 {
    margin: 6px 0 0;
    color: var(--booking-navy);
    font-size: 28px;
    font-weight: 800;
    letter-spacing: -.5px;
}

.booking-summary-divider {
    height: 1px;
    margin: 17px 0;
    background: var(--booking-border);
}

.booking-summary-row,
.booking-total-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin: 13px 0;
}

.booking-summary-row span,
.booking-total-row span {
    color: var(--booking-text);
    font-size: 10px;
}

.booking-summary-row strong {
    color: var(--booking-navy);
    font-size: 10px;
    font-weight: 700;
    text-align: right;
}

.booking-total-row {
    align-items: center;
    margin-bottom: 0;
}

.booking-total-row strong {
    color: var(--booking-red);
    font-size: 18px;
    font-weight: 800;
}

.booking-payment-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin: 18px 0 0;
    padding: 11px;
    border-radius: 8px;
    background: #F8F7F5;
    color: var(--booking-text);
    font-size: 9px;
    line-height: 1.7;
}

.booking-payment-note i {
    flex: 0 0 auto;
    margin-top: 1px;
    color: var(--booking-red);
}

/* SUPPORT CARD */

.booking-help-card {
    flex: 0 0 auto;
    margin: 0;
    padding: 21px;
    border-radius: 13px;
    background: var(--booking-navy);
    color: #fff;
}

.booking-help-icon {
    display: grid;
    width: 40px;
    height: 40px;
    place-items: center;
    margin-bottom: 14px;
    border-radius: 11px;
    background: rgba(239, 152, 143, .16);
    color: var(--booking-coral);
    font-size: 18px;
}

.booking-help-card h3 {
    margin: 0 0 7px;
    color: #fff;
    font-size: 15px;
    font-weight: 800;
}

.booking-help-card p {
    margin: 0 0 13px;
    color: #C1C9D5;
    font-size: 10px;
    line-height: 1.7;
}

.booking-help-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--booking-coral);
    text-decoration: none;
    font-size: 10px;
    font-weight: 800;
    transition: gap .2s ease;
}

.booking-help-link:hover {
    gap: 12px;
    color: #fff;
}

/* REVIEW SECTION */

.booking-review-card h3 {
    margin: 0 0 8px;
    color: var(--booking-navy);
    font-size: 15px;
    font-weight: 800;
}

.booking-review-card h3 i {
    margin-right: 7px;
    color: #E6A52E;
}

.booking-review-description {
    margin: 0 0 17px;
    color: var(--booking-text);
    font-size: 11px;
    line-height: 1.7;
}

.booking-review-card .form-label {
    display: block;
    margin: 16px 0 9px;
    color: var(--booking-navy);
    font-size: 11px;
    font-weight: 700;
}

.booking-review-stars {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 7px;
    margin-bottom: 17px;
}

.booking-review-stars input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
}

.booking-review-stars label {
    cursor: pointer;
    color: #D9D6D0;
    font-size: 28px;
    line-height: 1;
    transition: color .15s ease, transform .15s ease;
}

.booking-review-stars label:hover,
.booking-review-stars label:hover ~ label,
.booking-review-stars input:checked ~ label {
    color: #E6A52E;
}

.booking-review-stars label:hover {
    transform: scale(1.1);
}

.booking-review-stars input:focus-visible + label {
    outline: 2px solid var(--booking-red);
    outline-offset: 3px;
    border-radius: 3px;
}

.booking-review-card textarea {
    display: block;
    width: 100%;
    min-height: 110px;
    resize: vertical;
    padding: 13px 14px;
    border: 1px solid var(--booking-border);
    border-radius: 9px;
    outline: none;
    background: #FAF9F7;
    color: var(--booking-navy);
    font-family: inherit;
    font-size: 11px;
    line-height: 1.7;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.booking-review-card textarea:focus {
    border-color: var(--booking-red);
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .08);
}

.booking-review-card textarea::placeholder {
    color: #A0A5AE;
}

.booking-review-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    margin-top: 15px;
    padding: 12px 20px;
    border: 0;
    border-radius: 8px;
    background: var(--booking-red);
    color: #fff;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    transition: background .2s ease, transform .2s ease;
}

.booking-review-submit:hover {
    transform: translateY(-1px);
    background: var(--booking-red-dark);
}

.booking-review-existing-stars {
    margin: 12px 0 8px;
    color: #E6A52E;
    font-size: 23px;
    letter-spacing: 3px;
}

.booking-review-customer {
    margin: 0 0 10px;
    color: var(--booking-navy);
    font-size: 11px;
    font-weight: 800;
}

.booking-review-existing-comment {
    padding: 13px 14px;
    border: 1px solid #EDEBE8;
    border-radius: 9px;
    background: #FAF9F7;
    color: var(--booking-text);
    font-size: 11px;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.booking-review-alert {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin-bottom: 15px;
    padding: 12px 14px;
    border-radius: 9px;
    font-size: 11px;
    line-height: 1.6;
}

.booking-review-alert.success {
    border: 1px solid #D1E8DA;
    background: #EAF5EF;
    color: #28734A;
}

.booking-review-alert.error {
    border: 1px solid #F3D0D0;
    background: #FFF0F0;
    color: var(--booking-red);
}

/* RESPONSIVE LAYOUT */

@media (max-width: 991px) {
    .booking-sidebar-sticky {
        position: static;
        top: auto;
    }
}

@media (max-width: 767px) {
    .booking-details-page {
        padding: 22px 0 30px;
    }

    .booking-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
    }

    .booking-heading h1 {
        font-size: 25px;
    }

    .booking-number-card {
        padding: 15px;
    }

    .booking-info-card,
    .booking-summary-card,
    .booking-review-card {
        padding: 17px;
    }

    .booking-service-image,
    .booking-service-placeholder {
        width: 85px;
        height: 85px;
        flex-basis: 85px;
    }

    .booking-service-info {
        align-items: flex-start;
        gap: 12px;
    }

    .booking-service-info h2 {
        font-size: 15px;
    }

    .booking-progress {
        gap: 3px;
    }

    .booking-progress-step span {
        font-size: 8px;
    }

    .booking-progress-icon {
        width: 33px;
        height: 33px;
        font-size: 11px;
    }

    .booking-progress::before {
        top: 15px;
    }
}

@media (max-width: 420px) {
    .booking-service-info {
        flex-direction: column;
    }

    .booking-service-image,
    .booking-service-placeholder {
        width: 100%;
        height: 145px;
        flex-basis: auto;
    }

    .booking-number-card h3 {
        font-size: 14px;
    }

    .booking-detail-item {
        padding: 12px;
    }

    .booking-progress-step span {
        font-size: 7px;
    }
}
</style>

<div class="booking-details-page">

    <div class="container">

        <!-- PAGE HEADER -->

        <div class="booking-page-header">

            <a
                href="<?= APP_URL ?>/dashboard#myServiceRequests"
                class="booking-back-link"
            >
                <i class="bi bi-arrow-left"></i>
                Back to My Bookings
            </a>

            <div class="booking-heading">

                <div>
                    <span class="booking-eyebrow">
                        BOOKING INFORMATION
                    </span>

                    <h1>Booking Details</h1>

                    <p>
                        View your service request, appointment and booking progress.
                    </p>
                </div>

                <span class="booking-status <?= $e($statusClass) ?>">
                    <?= $e($statusLabel) ?>
                </span>

            </div>

        </div>

        <!-- BOOKING REFERENCE -->

        <div class="booking-number-card">

            <div class="booking-number-copy">
                <span>BOOKING REFERENCE</span>
                <h3><?= $e($bookingNumber) ?></h3>
            </div>

            <div class="booking-reference-icon">
                <i class="bi bi-receipt"></i>
            </div>

        </div>

        <div class="row g-4">

            <!-- LEFT COLUMN -->

            <div class="col-lg-8">

                <!-- SERVICE INFORMATION -->

                <section class="booking-info-card">

                    <div class="booking-card-heading">
                        <h3>Service Information</h3>

                        <span class="booking-heading-icon">
                            <i class="bi bi-tools"></i>
                        </span>
                    </div>

                    <div class="booking-service-info">

                        <?php if ($serviceImage): ?>

                            <img
                                src="<?= $e($serviceImage) ?>"
                                alt="<?= $e($serviceTitle) ?>"
                                class="booking-service-image"
                            >

                        <?php else: ?>

                            <div class="booking-service-placeholder">
                                <i class="bi bi-tools"></i>
                            </div>

                        <?php endif; ?>

                        <div class="booking-service-copy">

                            <span class="booking-small-label">
                                BOOKED SERVICE
                            </span>

                            <h2><?= $e($serviceTitle) ?></h2>

                            <p>
                                <i class="bi bi-building"></i>
                                <?= $e($businessName) ?>
                            </p>

                            <p>
                                <i class="bi bi-person"></i>
                                <?= $e($providerName) ?>
                            </p>

                        </div>

                    </div>

                </section>

                <!-- APPOINTMENT INFORMATION -->

                <section class="booking-info-card">

                    <div class="booking-card-heading">
                        <h3>Appointment Information</h3>

                        <span class="booking-heading-icon">
                            <i class="bi bi-calendar-check"></i>
                        </span>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="booking-detail-item">

                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    Appointment Date
                                </span>

                                <strong><?= $e($bookingDate) ?></strong>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="booking-detail-item">

                                <span>
                                    <i class="bi bi-clock"></i>
                                    Appointment Time
                                </span>

                                <strong><?= $e($bookingTime) ?></strong>

                            </div>
                        </div>

                    </div>

                </section>

                <!-- SERVICE LOCATION -->

                <section class="booking-info-card">

                    <div class="booking-card-heading">
                        <h3>Service Location</h3>

                        <span class="booking-heading-icon">
                            <i class="bi bi-geo-alt"></i>
                        </span>
                    </div>

                    <div class="booking-address">

                        <i class="bi bi-geo-alt-fill"></i>

                        <div>
                            <strong>Service Address</strong>

                            <p><?= nl2br($e($serviceAddress)) ?></p>

                            <p>
                                <?= $e($city) ?>
                                <?= $state !== '' ? ', ' . $e($state) : '' ?>
                                <?= $pincode !== '' ? ' - ' . $e($pincode) : '' ?>
                            </p>
                        </div>

                    </div>

                </section>

                <!-- CUSTOMER MESSAGE -->

                <?php if (!empty($booking['customer_message'])): ?>

                    <section class="booking-info-card">

                        <div class="booking-card-heading">
                            <h3>Your Message</h3>

                            <span class="booking-heading-icon">
                                <i class="bi bi-chat-left-text"></i>
                            </span>
                        </div>

                        <p class="booking-customer-message">
                            <?= nl2br($e($booking['customer_message'])) ?>
                        </p>

                    </section>

                <?php endif; ?>

                <!-- BOOKING PROGRESS -->

                <section class="booking-info-card">

                    <div class="booking-card-heading">
                        <h3>Booking Progress</h3>
                    </div>

                    <?php if (in_array($status, ['rejected', 'cancelled'], true)): ?>

                        <div class="booking-terminal-message">

                            <i class="bi bi-exclamation-circle"></i>

                            <div>

                                <strong>
                                    Booking <?= $e($statusLabel) ?>
                                </strong>

                                <p>
                                    <?= $status === 'rejected'
                                        ? 'The service provider has rejected this booking request.'
                                        : 'This booking has been cancelled.' ?>
                                </p>

                            </div>

                        </div>

                    <?php else: ?>

                        <div class="booking-progress">

                            <?php foreach ($progressSteps as $number => $step): ?>

                                <div class="booking-progress-step <?= $number <= $currentStep ? 'active' : '' ?>">

                                    <div class="booking-progress-icon">
                                        <i class="bi <?= $e($step['icon']) ?>"></i>
                                    </div>

                                    <span><?= $e($step['title']) ?></span>

                                </div>

                            <?php endforeach; ?>

                        </div>

                        <p class="booking-progress-note">

                            <?= match ($status) {
                                'pending' => 'Your request has been submitted and is waiting for the provider to respond.',
                                'accepted' => 'Your booking has been accepted by the provider. Your appointment is confirmed.',
                                'in_progress' => 'Your service is currently in progress.',
                                'completed' => 'Your service has been successfully completed. You can now share your experience.',
                                default => ''
                            } ?>

                        </p>

                    <?php endif; ?>

                </section>

                <!-- CUSTOMER REVIEW -->

                <?php if ($status === 'completed'): ?>

                    <section class="booking-review-card">

                        <?php if (!empty($reviewSuccess)): ?>

                            <div class="booking-review-alert success">
                                <i class="bi bi-check-circle-fill"></i>
                                <?= $e($reviewSuccess) ?>
                            </div>

                        <?php endif; ?>

                        <?php if (!empty($reviewError)): ?>

                            <div class="booking-review-alert error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <?= $e($reviewError) ?>
                            </div>

                        <?php endif; ?>

                        <?php if (!empty($review)): ?>

                            <h3>
                                <i class="bi bi-star-fill"></i>
                                Your Review
                            </h3>

                            <p class="booking-review-description">
                                Thank you for sharing your experience!
                            </p>

                            <div
                                class="booking-review-existing-stars"
                                aria-label="<?= (int) $review['rating'] ?> out of 5 stars"
                            >

                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?= $i <= (int) $review['rating'] ? '★' : '☆' ?>
                                <?php endfor; ?>

                            </div>

                            <p class="booking-review-customer">
                                <?= $e($review['customer_name'] ?? 'You') ?>
                            </p>

                            <div class="booking-review-existing-comment">
                                <?= nl2br($e($review['comment'] ?? '')) ?>
                            </div>

                        <?php else: ?>

                            <h3>
                                <i class="bi bi-star-fill"></i>
                                Rate Your Experience
                            </h3>

                            <p class="booking-review-description">
                                Your service is complete! Share your experience
                                to help other customers choose the right service.
                            </p>

                            <form
                                method="POST"
                                action="<?= APP_URL ?>/booking/review"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= $e($csrfToken ?? '') ?>"
                                >

                                <input
                                    type="hidden"
                                    name="booking_number"
                                    value="<?= $e($bookingNumber) ?>"
                                >

                                <label class="form-label">
                                    How would you rate this service?
                                </label>

                                <div
                                    class="booking-review-stars"
                                    role="radiogroup"
                                    aria-label="Select your rating"
                                >

                                    <?php for ($i = 5; $i >= 1; $i--): ?>

                                        <input
                                            type="radio"
                                            id="booking-star-<?= $i ?>"
                                            name="rating"
                                            value="<?= $i ?>"
                                            required
                                        >

                                        <label
                                            for="booking-star-<?= $i ?>"
                                            title="<?= $i ?> stars"
                                        >
                                            ★
                                        </label>

                                    <?php endfor; ?>

                                </div>

                                <label
                                    for="review-comment"
                                    class="form-label"
                                >
                                    Write Your Review
                                </label>

                                <textarea
                                    id="review-comment"
                                    name="comment"
                                    maxlength="2000"
                                    placeholder="Tell others about your experience with this service..."
                                    required
                                ></textarea>

                                <button
                                    type="submit"
                                    class="booking-review-submit"
                                >
                                    <i class="bi bi-send"></i>
                                    Submit Review
                                </button>

                            </form>

                        <?php endif; ?>

                    </section>

                <?php endif; ?>

            </div>

            <!-- RIGHT COLUMN -->

            <div class="col-lg-4">

                <div class="booking-sidebar-sticky">

                    <!-- PAYMENT SUMMARY -->

                    <section class="booking-summary-card">

                        <div class="booking-summary-header">
                            <span>PAYMENT SUMMARY</span>
                            <i class="bi bi-wallet2"></i>
                        </div>

                        <div class="booking-price">
                            <span>Service Price</span>
                            <h2>₹<?= number_format($price, 2) ?></h2>
                        </div>

                        <div class="booking-summary-divider"></div>

                        <div class="booking-summary-row">
                            <span>Booking Status</span>
                            <strong><?= $e($statusLabel) ?></strong>
                        </div>

                        <div class="booking-summary-row">
                            <span>Appointment Date</span>
                            <strong><?= $e($bookingDate) ?></strong>
                        </div>

                        <div class="booking-summary-divider"></div>

                        <div class="booking-total-row">
                            <span>Total Amount</span>
                            <strong>₹<?= number_format($price, 2) ?></strong>
                        </div>

                        <p class="booking-payment-note">
                            <i class="bi bi-info-circle"></i>
                            Payment arrangements can be confirmed directly
                            with the service provider.
                        </p>

                    </section>

                    <!-- SUPPORT -->

                    <section class="booking-help-card">

                        <div class="booking-help-icon">
                            <i class="bi bi-headset"></i>
                        </div>

                        <h3>Need Help?</h3>

                        <p>
                            If you have questions about your booking,
                            please contact our support team.
                        </p>

                        <a
                            href="<?= APP_URL ?>/contact"
                            class="booking-help-link"
                        >
                            Contact Support
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </section>

                </div>

            </div>

        </div><!-- /.row -->

    </div><!-- /.container -->

</div><!-- /.booking-details-page -->

<?php if (!empty($isCustomerWorkspace)): ?>

    <?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>

<?php else: ?>

    <?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>

<?php endif; ?>
