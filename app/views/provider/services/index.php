
<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>

<?php
$serviceCsrfToken = $csrfToken ?? ($_SESSION['service_csrf_token'] ?? '');
?>

<style>
.provider-service-card {
    border: 1px solid #E8EDF5;
    border-radius: 14px;
    overflow: hidden;
    transition: all 0.2s ease;
}

.provider-service-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(23, 36, 58, 0.08) !important;
}

.provider-service-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.provider-service-placeholder {
    height: 200px;
    background: #F1F4F9;
    display: flex;
    align-items: center;
    justify-content: center;
}

.provider-service-description {
    color: #64748B;
    font-size: 14px;
    line-height: 1.6;
    min-height: 45px;
}

.provider-service-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 18px;
}

.provider-service-actions form {
    margin: 0;
}

.provider-service-actions .btn {
    font-size: 12px;
    font-weight: 600;
}

.provider-service-price {
    color: #2457D6;
    font-weight: 800;
}

.provider-service-status {
    font-size: 11px;
    padding: 6px 10px;
    border-radius: 20px;
}

@media (max-width: 576px) {
    .provider-service-actions > * {
        flex: 1 1 calc(50% - 8px);
    }

    .provider-service-actions .btn {
        width: 100%;
    }
}
</style>

<section class="customer-dashboard py-5">

    <div class="container">

        <!-- PAGE HEADING -->
        <div class="dashboard-welcome mb-4">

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

        <!-- SERVICE SUMMARY -->
        <div class="dashboard-card p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h3 class="mb-1">Your service listings</h3>

                    <p class="text-muted mb-0">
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

                <div class="alert alert-success alert-dismissible fade show" role="alert">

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

                <div class="alert alert-danger alert-dismissible fade show" role="alert">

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
                <div class="text-center py-5">

                    <i class="bi bi-tools display-3 text-secondary"></i>

                    <h4 class="mt-3">No Services Listed Yet</h4>

                    <p class="text-muted">
                        You haven't added any services to your business.
                        Start by creating your first service listing.
                    </p>

                    <a href="<?= APP_URL ?>/provider/services/create"
                       class="btn btn-primary mt-2">

                        <i class="bi bi-plus-lg me-2"></i>
                        Add Your First Service

                    </a>

                </div>

            <?php else: ?>

                <!-- SERVICE COUNT -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h5 class="fw-bold mb-0">
                        Your Services
                    </h5>

                    <span class="text-muted small">
                        <?= count($services) ?>
                        <?= count($services) === 1 ? 'service' : 'services' ?>
                        listed
                    </span>

                </div>


                <!-- SERVICE CARDS -->
                <div class="row g-4">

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
                        ?>

                        <div class="col-lg-4 col-md-6">

                            <div class="card provider-service-card h-100 shadow-sm">

                                <!-- SERVICE IMAGE -->
                                <?php if (!empty($service['service_image'])): ?>

                                    <img
                                        src="<?= APP_URL . '/' . htmlspecialchars(ltrim($service['service_image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                                        class="provider-service-image"
                                        alt="<?= htmlspecialchars($serviceTitle, ENT_QUOTES, 'UTF-8') ?>"
                                    >

                                <?php else: ?>

                                    <div class="provider-service-placeholder">
                                        <i class="bi bi-image display-3 text-secondary"></i>
                                    </div>

                                <?php endif; ?>


                                <div class="card-body p-4 d-flex flex-column">

                                    <!-- CATEGORY -->
                                    <div class="mb-2">

                                        <span class="badge bg-light text-primary">
                                            <?= htmlspecialchars(
                                                $service['subcategory_name'] ?? 'Category unavailable',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </span>

                                    </div>


                                    <!-- TITLE -->
                                    <h5 class="fw-bold mb-2">
                                        <?= htmlspecialchars($serviceTitle, ENT_QUOTES, 'UTF-8') ?>
                                    </h5>


                                    <!-- DESCRIPTION -->
                                    <p class="provider-service-description mb-3">

                                        <?= htmlspecialchars(
                                            mb_strlen($serviceDescription) > 110
                                                ? mb_substr($serviceDescription, 0, 110) . '...'
                                                : $serviceDescription,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </p>


                                    <!-- PRICE -->
                                    <h5 class="provider-service-price mb-3">
                                        <?= htmlspecialchars($priceLabel, ENT_QUOTES, 'UTF-8') ?>
                                    </h5>


                                    <!-- STATUS -->
                                    <div class="mb-2">

                                        <?php if ($isActive): ?>

                                            <span class="badge bg-success provider-service-status">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Active
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary provider-service-status">
                                                <i class="bi bi-pause-circle me-1"></i>
                                                Paused
                                            </span>

                                        <?php endif; ?>

                                    </div>


                                    <hr class="my-3">


                                    <!-- MANAGEMENT ACTIONS -->
                                    <div class="provider-service-actions mt-auto">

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

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
