
<?php
$activePage = 'services';
$pageTitle = 'My Services';

$serviceCsrfToken = $csrfToken ?? ($_SESSION['service_csrf_token'] ?? '');

require APP_ROOT . '/app/views/provider/layouts/header.php';
?>

<style>
/* =====================================================
   SERVORA PROVIDER SERVICES
   Compact horizontal cards and brand styling
===================================================== */

.provider-services-page {
    color: #0E1A30;
}

.provider-services-page .container {
    max-width: 1450px;
}

/* Page heading */

.provider-services-page .dashboard-welcome {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    margin-bottom: 28px;
}

.provider-services-page .dashboard-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #D21216;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 9px;
}

.provider-services-page .dashboard-welcome h1 {
    color: #0E1A30;
    font-size: 31px;
    font-weight: 800;
    margin-bottom: 8px;
}

.provider-services-page .dashboard-welcome p {
    color: #737E8D;
    font-size: 13px;
    margin: 0;
}

/* Buttons */

.provider-services-page .btn-primary {
    color: #FFFFFF;
    background: #D21216;
    border-color: #D21216;
}

.provider-services-page .btn-primary:hover,
.provider-services-page .btn-primary:focus {
    color: #FFFFFF;
    background: #AD1014;
    border-color: #AD1014;
}

.provider-services-page .btn-outline-primary {
    color: #D21216;
    background: #FFFFFF;
    border-color: #E3B5B3;
}

.provider-services-page .btn-outline-primary:hover {
    color: #FFFFFF;
    background: #D21216;
    border-color: #D21216;
}

/* Main listing panel */

.provider-services-panel {
    padding: 27px;
    background: #FFFFFF;
    border: 1px solid #E8E5E0;
    border-radius: 17px;
    box-shadow: 0 7px 25px rgba(14, 26, 48, .045);
}

.provider-services-panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
}

.provider-services-panel-heading h3 {
    color: #0E1A30;
    font-size: 21px;
    font-weight: 750;
    margin-bottom: 6px;
}

.provider-services-panel-heading p {
    color: #7B8491;
    font-size: 12px;
    margin: 0;
}

.provider-services-panel hr {
    border-color: #EEEAE5;
    opacity: 1;
}

/* Service grid - two wider cards */

.provider-services-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

/* Service card */

.provider-service-card {
    display: flex;
    flex-direction: row;
    align-items: stretch;
    min-width: 0;
    min-height: 205px;
    height: 100%;
    overflow: hidden;
    background: #FFFFFF;
    border: 1px solid #E9E5DF !important;
    border-radius: 14px !important;
    box-shadow: 0 4px 15px rgba(14, 26, 48, .035) !important;
    transition: border-color .2s ease, box-shadow .2s ease,
                transform .2s ease;
}

.provider-service-card:hover {
    transform: translateY(-3px);
    border-color: #E9B5B2 !important;
    box-shadow: 0 10px 25px rgba(14, 26, 48, .08) !important;
}

/* Image section */

.provider-service-media {
    position: relative;
    flex: 0 0 34%;
    width: 34%;
    max-width: 175px;
    min-width: 125px;
    min-height: 205px;
    overflow: hidden;
    background: #FCEDEA;
}

.provider-service-image {
    display: block;
    width: 100%;
    height: 100%;
    min-height: 205px;
    object-fit: cover;
}

.provider-service-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    min-height: 205px;
    color: #D21216;
    background: #FCEDEA;
    font-size: 38px;
}

/* Card content */

.provider-service-card .card-body {
    display: flex;
    flex: 1;
    flex-direction: column;
    min-width: 0;
    padding: 16px !important;
}

.provider-service-category {
    display: inline-flex;
    align-self: flex-start;
    max-width: 100%;
    padding: 6px 10px;
    color: #D21216;
    background: #FCE9E8;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 750;
    overflow-wrap: anywhere;
}

.provider-service-title {
    color: #0E1A30;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.4;
    margin: 10px 0 6px;
    overflow-wrap: anywhere;
}

/* Description */

.provider-service-description {
    color: #778291;
    font-size: 11px;
    line-height: 1.6;
    margin: 0 0 10px;

    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Price and status */

.provider-service-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: auto;
    margin-bottom: 11px;
}

.provider-service-price {
    color: #D21216;
    font-size: 16px;
    font-weight: 850;
    margin: 0;
}

.provider-service-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 750;
}

.provider-service-status.active {
    color: #247647;
    background: #EAF5EE;
}

.provider-service-status.paused {
    color: #667085;
    background: #EEF0F3;
}

/* Divider */

.provider-service-card hr {
    width: 100%;
    border-color: #EEEAE5;
    opacity: 1;
    margin: 0 0 11px;
}

/* Actions */

.provider-service-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
}

.provider-service-actions form {
    display: flex;
    margin: 0;
}

.provider-service-actions .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 32px;
    padding: 6px 9px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.provider-service-actions .btn-outline-primary {
    color: #D21216;
    border-color: #E3B5B3;
}

.provider-service-actions .btn-outline-primary:hover {
    color: #FFFFFF;
    background: #D21216;
    border-color: #D21216;
}

.provider-service-actions .btn-outline-warning {
    color: #936313;
    border-color: #EBD6A7;
}

.provider-service-actions .btn-outline-warning:hover {
    color: #FFFFFF;
    background: #936313;
    border-color: #936313;
}

.provider-service-actions .btn-outline-success {
    color: #247647;
    border-color: #B8DCC5;
}

.provider-service-actions .btn-outline-success:hover {
    color: #FFFFFF;
    background: #247647;
    border-color: #247647;
}

.provider-service-actions .btn-outline-danger {
    color: #B4232A;
    border-color: #E6B7B5;
}

.provider-service-actions .btn-outline-danger:hover {
    color: #FFFFFF;
    background: #B4232A;
    border-color: #B4232A;
}

/* Service count */

.provider-service-count {
    color: #778291;
    font-size: 11px;
    font-weight: 600;
}

/* Empty state */

.provider-services-empty {
    padding: 55px 20px;
    text-align: center;
}

.provider-services-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 76px;
    height: 76px;
    margin: 0 auto 19px;
    color: #D21216;
    background: #FCE9E8;
    border-radius: 22px;
    font-size: 30px;
}

.provider-services-empty h4 {
    color: #0E1A30;
    font-size: 21px;
    font-weight: 800;
    margin-bottom: 9px;
}

.provider-services-empty p {
    max-width: 480px;
    margin: 0 auto 18px;
    color: #7B8491;
    font-size: 13px;
    line-height: 1.7;
}

/* Alerts */

.provider-services-page .alert {
    border-radius: 10px;
    font-size: 13px;
}

/* Tablet */

@media (max-width: 1100px) {
    .provider-services-grid {
        grid-template-columns: 1fr;
    }

    .provider-services-page .container {
        max-width: 850px;
    }
}

/* Mobile */

@media (max-width: 576px) {
    .provider-services-page .dashboard-welcome {
        align-items: flex-start;
        flex-direction: column;
    }

    .provider-services-page .dashboard-welcome h1 {
        font-size: 26px;
    }

    .provider-services-panel {
        padding: 17px;
    }

    .provider-service-card {
        flex-direction: column;
    }

    .provider-service-media {
        width: 100%;
        max-width: none;
        min-width: 0;
        height: 155px;
        min-height: 155px;
    }

    .provider-service-image,
    .provider-service-placeholder {
        height: 155px;
        min-height: 155px;
    }

    .provider-service-card .card-body {
        padding: 16px !important;
    }

    .provider-service-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .provider-service-actions form,
    .provider-service-actions form button,
    .provider-service-actions > a {
        width: 100%;
    }
}
</style>

<section class="provider-services-page py-4">

    <div class="container">

        <!-- PAGE HEADING -->
        <div class="dashboard-welcome">

            <div>
                <span class="dashboard-eyebrow">
                    <i class="bi bi-tools"></i>
                    BUSINESS MANAGEMENT
                </span>

                <h1>My Services</h1>

                <p>
                    Add, edit and manage the services your business
                    offers to customers.
                </p>
            </div>

            <a href="<?= APP_URL ?>/provider/dashboard"
               class="btn btn-outline-primary">

                <i class="bi bi-arrow-left me-2"></i>
                Dashboard

            </a>

        </div>

        <!-- MAIN SERVICE PANEL -->
        <div class="provider-services-panel">

            <div class="provider-services-panel-heading">

                <div>
                    <h3>Your service listings</h3>

                    <p>
                        Manage all the services listed by your business.
                    </p>
                </div>

                <a href="<?= APP_URL ?>/provider/services/create"
                   class="btn btn-primary">

                    <i class="bi bi-plus-lg me-2"></i>
                    Add New Service

                </a>

            </div>

            <hr class="my-4">

            <!-- SUCCESS MESSAGE -->
            <?php if (!empty($serviceMessage)): ?>

                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">

                    <i class="bi bi-check-circle me-2"></i>

                    <?= htmlspecialchars($serviceMessage, ENT_QUOTES, 'UTF-8') ?>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>

            <?php endif; ?>

            <!-- ERROR MESSAGE -->
            <?php if (!empty($serviceError)): ?>

                <div class="alert alert-danger alert-dismissible fade show"
                     role="alert">

                    <i class="bi bi-exclamation-circle me-2"></i>

                    <?= htmlspecialchars($serviceError, ENT_QUOTES, 'UTF-8') ?>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>

            <?php endif; ?>

            <?php if (empty($services)): ?>

                <!-- EMPTY STATE -->
                <div class="provider-services-empty">

                    <div class="provider-services-empty-icon">
                        <i class="bi bi-tools"></i>
                    </div>

                    <h4>No Services Listed Yet</h4>

                    <p>
                        You haven't added any services to your business.
                        Start by creating your first service listing.
                    </p>

                    <a href="<?= APP_URL ?>/provider/services/create"
                       class="btn btn-primary">

                        <i class="bi bi-plus-lg me-2"></i>
                        Add Your First Service

                    </a>

                </div>

            <?php else: ?>

                <!-- SERVICE COUNT -->
                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2 mb-4">

                    <h5 class="fw-bold mb-0" style="color:#0E1A30;">
                        Your Services
                    </h5>

                    <span class="provider-service-count">
                        <?= count($services) ?>
                        <?= count($services) === 1 ? 'service' : 'services' ?>
                        listed
                    </span>

                </div>

                <!-- SERVICE CARDS -->
                <div class="provider-services-grid">

                    <?php foreach ($services as $service): ?>

                        <?php
                        $serviceId = (int) $service['id'];
                        $isActive = ($service['status'] ?? '') === 'active';

                        $priceType = $service['price_type'] ?? 'fixed';
                        $price = (float) ($service['price'] ?? 0);

                        if ($priceType === 'negotiable') {
                            $priceLabel = 'Negotiable';
                        } elseif ($priceType === 'starting_from') {
                            $priceLabel = 'Starting from ₹' . number_format($price, 2);
                        } elseif ($priceType === 'hourly') {
                            $priceLabel = '₹' . number_format($price, 2) . ' / hour';
                        } else {
                            $priceLabel = '₹' . number_format($price, 2);
                        }

                        $serviceTitle = $service['title'] ?? 'Untitled Service';
                        $serviceDescription = $service['description'] ?? '';

                        $serviceDescriptionShort =
                            mb_strlen($serviceDescription) > 110
                                ? mb_substr($serviceDescription, 0, 110) . '...'
                                : $serviceDescription;
                        ?>

                        <article class="card provider-service-card">

                            <!-- SERVICE IMAGE -->
                            <div class="provider-service-media">

                                <?php if (!empty($service['service_image'])): ?>

                                    <img
                                        src="<?= APP_URL . '/' . htmlspecialchars(ltrim($service['service_image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                                        class="provider-service-image"
                                        alt="<?= htmlspecialchars($serviceTitle, ENT_QUOTES, 'UTF-8') ?>"
                                    >

                                <?php else: ?>

                                    <div class="provider-service-placeholder">
                                        <i class="bi bi-image"></i>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <!-- SERVICE INFORMATION -->
                            <div class="card-body">

                                <span class="provider-service-category">

                                    <?= htmlspecialchars(
                                        $service['subcategory_name'] ?? 'Category unavailable',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>

                                <h5 class="provider-service-title">
                                    <?= htmlspecialchars($serviceTitle, ENT_QUOTES, 'UTF-8') ?>
                                </h5>

                                <p class="provider-service-description">
                                    <?= htmlspecialchars(
                                        $serviceDescriptionShort,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </p>

                                <!-- PRICE AND STATUS -->
                                <div class="provider-service-meta">

                                    <h5 class="provider-service-price">
                                        <?= htmlspecialchars($priceLabel, ENT_QUOTES, 'UTF-8') ?>
                                    </h5>

                                    <?php if ($isActive): ?>

                                        <span class="provider-service-status active">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Active
                                        </span>

                                    <?php else: ?>

                                        <span class="provider-service-status paused">
                                            <i class="bi bi-pause-circle-fill"></i>
                                            Paused
                                        </span>

                                    <?php endif; ?>

                                </div>

                                <hr>

                                <!-- MANAGEMENT ACTIONS -->
                                <div class="provider-service-actions">

                                    <!-- EDIT -->
                                    <a
                                        href="<?= APP_URL ?>/provider/services/edit?id=<?= $serviceId ?>"
                                        class="btn btn-outline-primary"
                                    >
                                        <i class="bi bi-pencil-square me-1"></i>
                                        Edit
                                    </a>

                                    <!-- PAUSE / ACTIVATE -->
                                    <form
                                        action="<?= APP_URL ?>/provider/services/toggle-status"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to <?= $isActive ? 'pause' : 'activate' ?> this service?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($serviceCsrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="service_id"
                                            value="<?= $serviceId ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="<?= $isActive ? 'inactive' : 'active' ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn <?= $isActive ? 'btn-outline-warning' : 'btn-outline-success' ?>"
                                        >

                                            <?php if ($isActive): ?>

                                                <i class="bi bi-pause-circle me-1"></i>
                                                Pause

                                            <?php else: ?>

                                                <i class="bi bi-play-circle me-1"></i>
                                                Activate

                                            <?php endif; ?>

                                        </button>

                                    </form>

                                    <!-- DELETE -->
                                    <form
                                        action="<?= APP_URL ?>/provider/services/delete"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this service? This action cannot be undone.');"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($serviceCsrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="service_id"
                                            value="<?= $serviceId ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-outline-danger"
                                        >
                                            <i class="bi bi-trash me-1"></i>
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php require APP_ROOT . '/app/views/provider/layouts/footer.php'; ?>
