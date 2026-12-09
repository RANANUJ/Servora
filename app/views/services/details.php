
<?php
$isCustomerWorkspace = false;
$workspaceUser = null;
if (!empty($_SESSION['user_id'])) {
    $workspaceUser = (new User())->findById($_SESSION['user_id']);
    $isCustomerWorkspace = $workspaceUser && ($workspaceUser['role'] ?? '') !== 'admin' && ($workspaceUser['status'] ?? '') === 'active';
}
if ($isCustomerWorkspace) {
    $user = $workspaceUser;
    $activePage = 'services';
    $pageTitle = 'Service Details';
    $bookingModelForShell = new Booking();
    $totalBookings = count($bookingModelForShell->getBookingsByCustomer($user['id']));
    $notificationModelForShell = new Notification();
    $unreadNotifications = $notificationModelForShell->countUnreadByUserId($user['id']);
    include APP_ROOT . '/app/views/dashboard/_shell-start.php';
} else {
    include APP_ROOT . '/app/views/layouts/header.php';
}
?>

<?php

$price = '₹' . number_format((float) $service['price'], 2);

if ($service['price_type'] === 'negotiable') {
    $priceLabel = 'Price negotiable';
} elseif ($service['price_type'] === 'starting_from') {
    $priceLabel = 'Starting from ' . $price;
} elseif ($service['price_type'] === 'hourly') {
    $priceLabel = $price . ' / hour';
} else {
    $priceLabel = $price;
}

$serviceImage = '';

if (!empty($service['service_image'])) {
    $serviceImage = APP_URL . '/' . ltrim(
        $service['service_image'],
        '/'
    );
}

$providerImage = '';

if (!empty($service['provider_image'])) {
    $providerImage = APP_URL . '/' . ltrim(
        $service['provider_image'],
        '/'
    );
}

$bookingError = $_SESSION['booking_error'] ?? null;
unset($_SESSION['booking_error']);

$reviews = $reviews ?? [];
$ratingSummary = $ratingSummary ?? [];

$averageRating = $ratingSummary['average_rating'] ?? null;
$reviewCount = (int) ($ratingSummary['review_count'] ?? 0);

$bookingTimezone = new DateTimeZone('Asia/Kolkata');
$bookingNow = new DateTimeImmutable('now', $bookingTimezone);
$minimumBookingDate = $bookingNow->format('Y-m-d');
$minimumBookingTime = $bookingNow->format('H:i');

?>

<?php if (!empty($isCustomerWorkspace)): ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<?php endif; ?>

<style>
.service-details-section {
    background: #F4F2EE;
    padding: 42px 0;
    min-height: 75vh;
}

.service-details-container {
    max-width: 1100px;
}

.service-main-card,
.service-provider-card,
.booking-form-card,
.service-reviews-card {
    background: #FFFFFF;
    border: 1px solid #E8E3DC;
    border-radius: 16px;
    box-shadow: 0 12px 32px rgba(14, 26, 48, 0.055);
}

.service-details-image {
    width: 100%;
    height: 390px;
    object-fit: cover;
    border-radius: 15px 15px 0 0;
}

.service-image-placeholder {
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #EEF2F8;
    color: #94A3B8;
    font-size: 65px;
    border-radius: 15px 15px 0 0;
}

.service-details-content {
    padding: 30px;
}

.service-category-tag {
    display: inline-block;
    background: #FFF0EF;
    color: #B90F13;
    padding: 7px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
}

.service-details-title {
    color: #17243A;
    font-size: 30px;
    font-weight: 800;
    margin: 17px 0;
}

.service-details-price {
    color: #D21216;
    font-size: 25px;
    font-weight: 800;
}

.service-description {
    color: #64748B;
    line-height: 1.8;
    white-space: pre-line;
}

.service-provider-card,
.booking-form-card {
    padding: 25px;
}

.provider-profile {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.provider-profile-image {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 50%;
    background: #EEF2F8;
}

.provider-profile-placeholder {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: #FFF0EF;
    color: #B90F13;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
}

.provider-name {
    color: #17243A;
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 4px;
}

.provider-detail {
    color: #64748B;
    font-size: 13px;
    margin-bottom: 10px;
    line-height: 1.6;
}

.booking-form-card h3,
.service-provider-card h3 {
    font-size: 19px;
    font-weight: 800;
    color: #17243A;
    margin-bottom: 20px;
}

.booking-form-card label {
    color: #334155;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 7px;
}

.booking-form-card .form-control,
.booking-form-card .form-select {
    min-height: 46px;
    border: 1px solid #DED9D1;
    border-radius: 9px;
    background-color: #FFFFFF;
    color: #0E1A30;
    font-size: 13px;
    box-shadow: none;
}

.booking-form-card textarea.form-control {
    min-height: 88px;
    resize: vertical;
}

.booking-form-card .form-control:focus,
.booking-form-card .form-select:focus {
    border-color: #D21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .09);
}

.booking-form-card label {
    display: block;
    color: #26344B;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 7px;
}

.booking-step-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 22px 0 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid #EEE9E2;
    color: #0E1A30;
    font-size: 13px;
    font-weight: 800;
}

.booking-step-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 25px;
    height: 25px;
    border-radius: 8px;
    background: #FFF0EF;
    color: #D21216;
    font-size: 11px;
    font-weight: 800;
}

.booking-field-help {
    display: block;
    margin-top: 6px;
    color: #7B8493;
    font-size: 11px;
    line-height: 1.5;
}

.booking-location-feedback {
    min-height: 15px;
    margin-top: 5px;
    color: #B90F13;
    font-size: 11px;
}

.booking-form-card .form-control[readonly] {
    background: #F7F5F1;
    color: #526078;
    font-weight: 700;
}

.booking-form-card .select2-container {
    width: 100% !important;
}

.booking-form-card .select2-container--default .select2-selection--single {
    display: flex;
    align-items: center;
    height: 46px;
    border: 1px solid #DED9D1;
    border-radius: 9px;
    background: #FFFFFF;
}

.booking-form-card .select2-selection__rendered {
    padding-left: 13px !important;
    padding-right: 34px !important;
    color: #0E1A30;
    font-size: 13px;
    line-height: normal !important;
}

.booking-form-card .select2-selection__arrow {
    height: 44px !important;
    right: 8px !important;
}

.booking-form-card .select2-container--focus .select2-selection--single,
.booking-form-card .select2-container--open .select2-selection--single {
    border-color: #D21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .08);
}

.booking-form-card .select2-container--disabled .select2-selection--single {
    background: #F4F2EE;
    cursor: not-allowed;
}

.booking-submit-button {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 8px;
    background: #D21216;
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 700;
}

.booking-submit-button:hover {
    background: #B90F13;
}

.booking-info {
    background: #F7F4EE;
    color: #526078;
    padding: 13px;
    border-radius: 8px;
    font-size: 12px;
    line-height: 1.6;
}

.booking-error-message {
    background: #FFF1F0;
    border: 1px solid #FECACA;
    color: #B42318;
    border-radius: 9px;
    padding: 13px 15px;
    margin-bottom: 20px;
    font-size: 13px;
    line-height: 1.6;
}

.booking-error-message i {
    margin-right: 7px;
}

.service-reviews-card {
    padding: 25px;
}

.service-reviews-heading {
    color: #17243A;
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 20px;
}

.review-summary {
    background: #F7F8FC;
    border: 1px solid #E8EDF5;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
}

.review-average {
    color: #17243A;
    font-size: 34px;
    font-weight: 800;
    line-height: 1.2;
}

.review-stars {
    color: #F59E0B;
    letter-spacing: 2px;
    font-size: 15px;
}

.review-total {
    color: #64748B;
    font-size: 12px;
    margin-top: 5px;
}

.customer-review-item {
    padding: 20px 0;
    border-bottom: 1px solid #E8EDF5;
}

.customer-review-item:first-child {
    padding-top: 0;
}

.customer-review-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.customer-review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

.customer-review-name {
    color: #17243A;
    font-size: 14px;
    font-weight: 700;
}

.customer-review-date {
    color: #94A3B8;
    font-size: 11px;
}

.customer-review-comment {
    color: #64748B;
    font-size: 13px;
    line-height: 1.8;
    margin: 10px 0 0;
    white-space: pre-line;
}

.customer-review-rating {
    color: #F59E0B;
    font-size: 13px;
    letter-spacing: 2px;
}

.no-reviews-message {
    text-align: center;
    padding: 30px 15px;
    background: #F7F8FC;
    border-radius: 12px;
}

.no-reviews-message i {
    color: #F59E0B;
    font-size: 35px;
}

.no-reviews-message h5 {
    color: #17243A;
    font-size: 15px;
    font-weight: 700;
    margin-top: 12px;
}

.no-reviews-message p {
    color: #64748B;
    font-size: 13px;
    margin-bottom: 0;
}

@media (max-width: 991px) {
    .booking-form-card { position: static; }
}

@media (max-width: 767px) {
    .service-details-section {
        padding: 30px 0;
    }

    .service-details-image {
        height: 240px;
    }

    .service-details-content {
        padding: 20px;
    }

    .service-details-title {
        font-size: 23px;
    }

    .service-details-price {
        font-size: 21px;
    }

    .service-reviews-card {
        padding: 20px;
    }
}

.service-details-section .text-primary {
    color: #D21216 !important;
}

.review-summary {
    background: #F7F4EE;
    border-color: #E8E3DC;
}
</style>

<section class="service-details-section">
    <div class="container service-details-container">

        <div class="mb-4">
            <a href="javascript:history.back()"
               class="text-decoration-none text-primary fw-semibold">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Services
            </a>
        </div>

        <div class="row g-4">

            <div class="col-lg-7">
                <div class="service-main-card overflow-hidden">

                    <?php if ($serviceImage !== ''): ?>
                        <img
                            src="<?= htmlspecialchars($serviceImage, ENT_QUOTES, 'UTF-8') ?>"
                            class="service-details-image"
                            alt="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>"
                        >
                    <?php else: ?>
                        <div class="service-image-placeholder">
                            <i class="bi bi-tools"></i>
                        </div>
                    <?php endif; ?>

                    <div class="service-details-content">

                        <span class="service-category-tag">
                            <?= htmlspecialchars($service['main_category_name'], ENT_QUOTES, 'UTF-8') ?>
                            /
                            <?= htmlspecialchars($service['subcategory_name'], ENT_QUOTES, 'UTF-8') ?>
                        </span>

                        <h1 class="service-details-title">
                            <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h1>

                        <div class="mb-3">
                            <?php if ($reviewCount > 0 && $averageRating !== null): ?>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <span class="review-stars">
                                        <?php
                                        $roundedRating = (int) round((float) $averageRating);
                                        for ($i = 1; $i <= 5; $i++):
                                        ?>
                                            <i class="bi <?= $i <= $roundedRating ? 'bi-star-fill' : 'bi-star' ?>"></i>
                                        <?php endfor; ?>
                                    </span>

                                    <strong class="text-dark">
                                        <?= number_format((float) $averageRating, 1) ?>/5
                                    </strong>

                                    <span class="text-muted small">
                                        (<?= $reviewCount ?>
                                        <?= $reviewCount === 1 ? 'review' : 'reviews' ?>)
                                    </span>
                                </div>
                            <?php else: ?>
                                <span class="text-muted small">
                                    <i class="bi bi-star me-1"></i>
                                    No reviews yet
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="service-details-price mb-4">
                            <?= htmlspecialchars($priceLabel, ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">About This Service</h5>

                        <p class="service-description mb-0">
                            <?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                    </div>
                </div>

                <div class="service-provider-card mt-4">
                    <h3>
                        <i class="bi bi-person-badge me-2 text-primary"></i>
                        About the Service Provider
                    </h3>

                    <div class="provider-profile">
                        <?php if ($providerImage !== ''): ?>
                            <img
                                src="<?= htmlspecialchars($providerImage, ENT_QUOTES, 'UTF-8') ?>"
                                class="provider-profile-image"
                                alt="Provider profile"
                            >
                        <?php else: ?>
                            <div class="provider-profile-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>

                        <div>
                            <div class="provider-name">
                                <?= htmlspecialchars($service['business_name'], ENT_QUOTES, 'UTF-8') ?>
                            </div>

                            <div class="provider-detail mb-0">
                                <?= htmlspecialchars($service['provider_name'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($service['provider_description'])): ?>
                        <p class="provider-detail">
                            <?= nl2br(htmlspecialchars($service['provider_description'], ENT_QUOTES, 'UTF-8')) ?>
                        </p>
                    <?php endif; ?>

                    <div class="provider-detail">
                        <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                        <?= htmlspecialchars($service['provider_address'] ?? '', ENT_QUOTES, 'UTF-8') ?>

                        <?php if (!empty($service['provider_city'])): ?>
                            , <?= htmlspecialchars($service['provider_city'], ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>

                        <?php if (!empty($service['provider_state'])): ?>
                            , <?= htmlspecialchars($service['provider_state'], ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>

                        <?php if (!empty($service['provider_pincode'])): ?>
                            - <?= htmlspecialchars($service['provider_pincode'], ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="service-reviews-card mt-4">
                    <h3 class="service-reviews-heading">
                        <i class="bi bi-chat-square-text me-2 text-primary"></i>
                        Customer Reviews
                    </h3>

                    <?php if ($reviewCount > 0 && $averageRating !== null): ?>
                        <div class="review-summary">
                            <div class="review-average">
                                <?= number_format((float) $averageRating, 1) ?>
                                <span class="fs-6 text-muted">/ 5</span>
                            </div>

                            <div class="review-stars mt-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi <?= $i <= (int) round((float) $averageRating) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                                <?php endfor; ?>
                            </div>

                            <div class="review-total">
                                Based on <?= $reviewCount ?>
                                <?= $reviewCount === 1 ? 'customer review' : 'customer reviews' ?>
                            </div>
                        </div>

                        <?php foreach ($reviews as $review): ?>
                            <div class="customer-review-item">
                                <div class="customer-review-header">
                                    <div class="customer-review-name">
                                        <i class="bi bi-person-circle me-2 text-primary"></i>
                                        <?= htmlspecialchars($review['customer_name'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>

                                    <div class="customer-review-date">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?php
                                        $reviewDate = !empty($review['created_at'])
                                            ? strtotime($review['created_at'])
                                            : false;

                                        echo $reviewDate
                                            ? date('d M Y', $reviewDate)
                                            : 'Date unavailable';
                                        ?>
                                    </div>
                                </div>

                                <div class="customer-review-rating">
                                    <?php
                                    $customerRating = (int) $review['rating'];
                                    for ($i = 1; $i <= 5; $i++):
                                    ?>
                                        <i class="bi <?= $i <= $customerRating ? 'bi-star-fill' : 'bi-star' ?>"></i>
                                    <?php endfor; ?>
                                </div>

                                <p class="customer-review-comment">
                                    <?= nl2br(htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8')) ?>
                                </p>
                            </div>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <div class="no-reviews-message">
                            <i class="bi bi-star"></i>
                            <h5>Be the First to Review!</h5>
                            <p>
                                No customers have reviewed this service yet.
                                Complete a booking and share your experience.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="booking-form-card">

                    <h3>
                        <i class="bi bi-calendar-check me-2" style="color:#D21216"></i>
                        Book This Service
                    </h3>

                    <p class="text-muted small mb-4">
                        Choose your preferred date and time and tell the
                        provider where you need the service.
                    </p>

                    <?php if (!empty($bookingError)): ?>
                        <div class="booking-error-message" role="alert">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <?= htmlspecialchars($bookingError, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form
                        action="<?= APP_URL ?>/booking/store"
                        method="POST"
                        id="customerBookingForm"
                        data-today="<?= htmlspecialchars($minimumBookingDate, ENT_QUOTES, 'UTF-8') ?>"
                        data-current-time="<?= htmlspecialchars($minimumBookingTime, ENT_QUOTES, 'UTF-8') ?>"
                        novalidate
                    >

                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                        <input type="hidden" name="service_id"
                               value="<?= (int) $service['id'] ?>">

                        <div class="booking-step-heading">
                            <span class="booking-step-number">01</span>
                            Appointment schedule
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="booking_date">Preferred Date *</label>
                                <input
                                    type="date"
                                    name="booking_date"
                                    id="booking_date"
                                    class="form-control"
                                    min="<?= htmlspecialchars($minimumBookingDate, ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="booking_time">Preferred Time *</label>
                                <input
                                    type="time"
                                    name="booking_time"
                                    id="booking_time"
                                    class="form-control"
                                    required
                                >
                                <small class="booking-field-help" id="bookingTimeHelp">
                                    Choose a future time for your appointment.
                                </small>
                            </div>
                        </div>

                        <div class="booking-step-heading">
                            <span class="booking-step-number">02</span>
                            Service location
                        </div>

                        <div class="mb-3">
                            <label for="service_address">Complete Service Address *</label>
                            <textarea
                                name="service_address"
                                id="service_address"
                                class="form-control"
                                rows="3"
                                maxlength="5000"
                                placeholder="House / flat number, street, landmark and locality"
                                required
                            ><?= htmlspecialchars($workspaceUser['service_address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="bookingStateSelect">State *</label>
                            <select
                                id="bookingStateSelect"
                                name="state_id"
                                class="form-select booking-location-select"
                                required
                            >
                                <option value="">Loading states...</option>
                            </select>
                            <div class="booking-location-feedback"
                                 id="bookingStateFeedback" aria-live="polite"></div>
                        </div>

                        <div class="mb-3">
                            <label for="bookingDistrictSelect">District *</label>
                            <select
                                id="bookingDistrictSelect"
                                name="district_id"
                                class="form-select booking-location-select"
                                required
                                disabled
                            >
                                <option value="">Select a state first</option>
                            </select>
                            <div class="booking-location-feedback"
                                 id="bookingDistrictFeedback" aria-live="polite"></div>
                        </div>

                        <div class="mb-3">
                            <label for="bookingPostOfficeSelect">City / Area / Post Office *</label>
                            <select
                                id="bookingPostOfficeSelect"
                                name="post_office_id"
                                class="form-select booking-location-select"
                                required
                                disabled
                            >
                                <option value="">Select a district first</option>
                            </select>
                            <small class="booking-field-help">
                                Search and select your locality. The PIN code will be filled automatically.
                            </small>
                            <div class="booking-location-feedback"
                                 id="bookingAreaFeedback" aria-live="polite"></div>
                        </div>

                        <input type="hidden" name="state" id="bookingStateValue">
                        <input type="hidden" name="city" id="bookingCityValue">
                        <input type="hidden" name="pincode" id="bookingPincodeValue">

                        <div class="mb-3">
                            <label for="bookingPincodeDisplay">PIN Code *</label>
                            <input
                                type="text"
                                id="bookingPincodeDisplay"
                                class="form-control"
                                placeholder="Automatically filled after selecting your area"
                                maxlength="6"
                                readonly
                                required
                            >
                        </div>

                        <div class="booking-step-heading">
                            <span class="booking-step-number">03</span>
                            Additional information
                        </div>

                        <div class="mb-3">
                            <label for="customer_message">Message to the Provider</label>
                            <textarea
                                name="customer_message"
                                id="customer_message"
                                class="form-control"
                                rows="3"
                                maxlength="2000"
                                placeholder="Share any specific requirements (optional)"
                            ></textarea>
                        </div>

                        <div class="booking-info mb-3">
                            <i class="bi bi-shield-check me-2"></i>
                            Your request will be sent to the provider for confirmation.
                            No appointment is confirmed until the provider accepts it.
                        </div>

                        <button type="submit"
                                class="booking-submit-button"
                                id="bookingSubmitButton">
                            Send Booking Request
                            <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($isCustomerWorkspace)): ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<?php endif; ?>

<script>
(function () {
    const form = document.getElementById('customerBookingForm');
    if (!form) return;

    const appUrl = <?= json_encode(APP_URL) ?>;
    const stateSelect = document.getElementById('bookingStateSelect');
    const districtSelect = document.getElementById('bookingDistrictSelect');
    const officeSelect = document.getElementById('bookingPostOfficeSelect');
    const stateValue = document.getElementById('bookingStateValue');
    const cityValue = document.getElementById('bookingCityValue');
    const pincodeValue = document.getElementById('bookingPincodeValue');
    const pincodeDisplay = document.getElementById('bookingPincodeDisplay');
    const dateInput = document.getElementById('booking_date');
    const timeInput = document.getElementById('booking_time');
    const submitButton = document.getElementById('bookingSubmitButton');

    const today = form.dataset.today;
    const currentTime = form.dataset.currentTime;
    dateInput.min = today;

    function setFeedback(id, message, success) {
        const element = document.getElementById(id);
        if (!element) return;

        element.textContent = message || '';
        element.style.color = success ? '#28734A' : '#B90F13';
    }

    function refreshSelect(select) {
        if (
            window.jQuery &&
            jQuery.fn.select2 &&
            jQuery(select).hasClass('select2-hidden-accessible')
        ) {
            jQuery(select).trigger('change.select2');
        }
    }

    function resetSelect(select, placeholder) {
        select.innerHTML = '';

        const option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;

        select.appendChild(option);
        select.value = '';

        refreshSelect(select);
    }

    function populateSelect(select, rows, placeholder, labelBuilder) {
        resetSelect(select, placeholder);

        rows.forEach(function (row) {
            const option = document.createElement('option');

            option.value = row.id;
            option.textContent = labelBuilder(row);
            option.dataset.name = row.name || '';

            if (row.pincode) {
                option.dataset.pincode = row.pincode;
            }

            select.appendChild(option);
        });

        refreshSelect(select);
    }

    async function fetchLocations(url) {
        const response = await fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to load location information.'
            );
        }

        return result.data || [];
    }

    function clearResolvedLocation() {
        stateValue.value = '';
        cityValue.value = '';
        pincodeValue.value = '';
        pincodeDisplay.value = '';
    }

    async function loadStates() {
        try {
            resetSelect(stateSelect, 'Loading states...');

            const rows = await fetchLocations(
                appUrl + '/locations/states'
            );

            populateSelect(
                stateSelect,
                rows,
                'Select State',
                row => row.name
            );

            stateSelect.disabled = false;
            refreshSelect(stateSelect);

        } catch (error) {
            console.error('Booking state loading error:', error);

            resetSelect(
                stateSelect,
                'Unable to load states. Refresh the page.'
            );

            stateSelect.disabled = true;

            setFeedback(
                'bookingStateFeedback',
                'Location list could not be loaded. Please refresh the page.',
                false
            );
        }
    }

    async function loadDistricts() {
        resetSelect(districtSelect, 'Loading districts...');
        resetSelect(officeSelect, 'Select a district first');

        districtSelect.disabled = true;
        officeSelect.disabled = true;

        clearResolvedLocation();

        setFeedback('bookingDistrictFeedback', '', false);
        setFeedback('bookingAreaFeedback', '', false);

        if (!stateSelect.value) {
            resetSelect(districtSelect, 'Select a state first');
            return;
        }

        try {
            const rows = await fetchLocations(
                appUrl + '/locations/districts?state_id=' +
                encodeURIComponent(stateSelect.value)
            );

            populateSelect(
                districtSelect,
                rows,
                'Select District',
                row => row.name
            );

            districtSelect.disabled = false;

            stateValue.value =
                stateSelect.selectedOptions[0]?.textContent.trim() || '';

            refreshSelect(districtSelect);

        } catch (error) {
            console.error('Booking district loading error:', error);

            resetSelect(districtSelect, 'Unable to load districts');

            setFeedback(
                'bookingStateFeedback',
                'Unable to load districts for this state. Please select it again.',
                false
            );
        }
    }

    async function loadPostOffices() {
        resetSelect(
            officeSelect,
            'Loading areas and post offices...'
        );

        officeSelect.disabled = true;

        cityValue.value = '';
        pincodeValue.value = '';
        pincodeDisplay.value = '';

        setFeedback('bookingAreaFeedback', '', false);

        if (!districtSelect.value) {
            resetSelect(officeSelect, 'Select a district first');
            return;
        }

        try {
            const rows = await fetchLocations(
                appUrl + '/locations/post-offices?district_id=' +
                encodeURIComponent(districtSelect.value)
            );

            populateSelect(
                officeSelect,
                rows,
                'Select City / Area / Post Office',
                row => row.name + ' — ' + row.pincode
            );

            officeSelect.disabled = false;
            refreshSelect(officeSelect);

        } catch (error) {
            console.error('Booking area loading error:', error);

            resetSelect(officeSelect, 'Unable to load areas');

            setFeedback(
                'bookingDistrictFeedback',
                'Unable to load areas for this district. Please select it again.',
                false
            );
        }
    }

    function applySelectedLocation() {
        const stateOption = stateSelect.selectedOptions[0];
        const officeOption = officeSelect.selectedOptions[0];

        stateValue.value =
            stateSelect.value && stateOption
                ? stateOption.textContent.trim()
                : '';

        cityValue.value =
            officeSelect.value && officeOption
                ? (officeOption.dataset.name || '')
                : '';

        pincodeValue.value =
            officeSelect.value && officeOption
                ? (officeOption.dataset.pincode || '')
                : '';

        pincodeDisplay.value = pincodeValue.value;

        if (stateValue.value) {
            setFeedback(
                'bookingStateFeedback',
                'State selected.',
                true
            );
        }

        if (districtSelect.value) {
            setFeedback(
                'bookingDistrictFeedback',
                'District selected.',
                true
            );
        }

        if (cityValue.value && pincodeValue.value) {
            setFeedback(
                'bookingAreaFeedback',
                'Area selected. PIN code filled automatically.',
                true
            );
        }
    }

    function updateTimeMinimum() {
        if (dateInput.value === today) {
            timeInput.min = currentTime;

            if (
                timeInput.value &&
                timeInput.value <= currentTime
            ) {
                timeInput.value = '';
            }

            document.getElementById('bookingTimeHelp').textContent =
                'Only times later than the current time are available for today.';

        } else {
            timeInput.removeAttribute('min');

            document.getElementById('bookingTimeHelp').textContent =
                'Choose your preferred appointment time.';
        }
    }

    dateInput.addEventListener('change', updateTimeMinimum);
    dateInput.addEventListener('input', updateTimeMinimum);

    updateTimeMinimum();

    if (window.jQuery && jQuery.fn.select2) {
        stateSelect.required = false;
        districtSelect.required = false;
        officeSelect.required = false;

        jQuery('.booking-location-select').select2({
            width: '100%',
            minimumResultsForSearch: 0,
            placeholder: 'Select an option',
            allowClear: true,
            language: {
                noResults: () => 'No matching locations found.',
                searching: () => 'Searching...'
            }
        });

        jQuery(stateSelect).on('change', async function () {
            await loadDistricts();
            applySelectedLocation();
        });

        jQuery(districtSelect).on('change', async function () {
            await loadPostOffices();
            applySelectedLocation();
        });

        jQuery(officeSelect).on(
            'change',
            applySelectedLocation
        );

    } else {
        stateSelect.addEventListener(
            'change',
            async function () {
                await loadDistricts();
                applySelectedLocation();
            }
        );

        districtSelect.addEventListener(
            'change',
            async function () {
                await loadPostOffices();
                applySelectedLocation();
            }
        );

        officeSelect.addEventListener(
            'change',
            applySelectedLocation
        );
    }

    form.addEventListener('submit', function (event) {
        updateTimeMinimum();

        const selectedDate = dateInput.value;
        const selectedTime = timeInput.value;

        const validLocation =
            stateSelect.value &&
            districtSelect.value &&
            officeSelect.value &&
            stateValue.value &&
            cityValue.value &&
            pincodeValue.value;

        if (!form.checkValidity() || !validLocation) {
            event.preventDefault();
            form.reportValidity();

            if (!stateSelect.value) {
                setFeedback(
                    'bookingStateFeedback',
                    'Please select a state.',
                    false
                );
            } else if (!districtSelect.value) {
                setFeedback(
                    'bookingDistrictFeedback',
                    'Please select a district.',
                    false
                );
            } else if (!officeSelect.value) {
                setFeedback(
                    'bookingAreaFeedback',
                    'Please select your city or area.',
                    false
                );
            }

            return;
        }

        if (
            selectedDate < today ||
            (selectedDate === today && selectedTime <= currentTime)
        ) {
            event.preventDefault();

            alert(
                'Please choose a future date and time. Past appointment times are not allowed.'
            );

            if (selectedDate === today) {
                timeInput.focus();
            } else {
                dateInput.focus();
            }

            return;
        }

        submitButton.disabled = true;

        submitButton.innerHTML =
            'Sending Request... <span class="spinner-border spinner-border-sm ms-2" aria-hidden="true"></span>';
    });

    loadStates();
})();
</script>

<?php if (!empty($isCustomerWorkspace)): ?>
    <?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>
<?php else: ?>
    <?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
<?php endif; ?>
