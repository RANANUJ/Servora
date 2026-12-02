
<?php

$status = $provider['application_status'] ?? 'pending';

$statusLabels = [
    'pending' => 'Application Under Review',
    'approved' => 'Application Approved',
    'rejected' => 'Application Rejected'
];

$statusLabel = $statusLabels[$status] ?? 'Application Status';
?>

<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5 text-center">

                    <div class="mb-4">
                        <?php if ($status === 'approved'): ?>

                            <i class="bi bi-check-circle-fill text-success"
                               style="font-size: 4rem;"></i>

                        <?php elseif ($status === 'rejected'): ?>

                            <i class="bi bi-exclamation-circle-fill text-danger"
                               style="font-size: 4rem;"></i>

                        <?php else: ?>

                            <i class="bi bi-hourglass-split text-warning"
                               style="font-size: 4rem;"></i>

                        <?php endif; ?>
                    </div>

                    <h2 class="fw-bold mb-3">
                        <?= htmlspecialchars($statusLabel) ?>
                    </h2>

                    <?php if ($message !== ''): ?>

                        <p class="text-muted">
                            <?= htmlspecialchars($message) ?>
                        </p>

                    <?php elseif ($status === 'pending'): ?>

                        <p class="text-muted">
                            Thank you for applying to become a service provider
                            on Servora. Your application is waiting for admin
                            review.
                        </p>

                        <div class="alert alert-warning mt-4">
                            You cannot access provider features until your
                            application is approved.
                        </div>

                    <?php elseif ($status === 'approved'): ?>

                        <p class="text-muted">
                            Congratulations! Your provider application has
                            been approved. You can now manage your services
                            and bookings.
                        </p>

                        <a href="<?= APP_URL ?>/provider/dashboard"
                           class="btn btn-primary mt-3">
                            Go to Provider Dashboard
                        </a>

                    <?php elseif ($status === 'rejected'): ?>

                        <p class="text-muted">
                            Your application was not approved. Please review
                            the reason below and update your application.
                        </p>

                        <div class="alert alert-danger text-start mt-4">
                            <strong>Reason for rejection:</strong>

                            <p class="mb-0 mt-2">
                                <?= htmlspecialchars(
                                    $provider['rejection_reason']
                                    ?? 'No rejection reason was provided.'
                                ) ?>
                            </p>
                        </div>

                        <a href="<?= APP_URL ?>/provider/application/edit"
                           class="btn btn-primary mt-3">
                            Edit and Resubmit Application
                        </a>

                    <?php endif; ?>

                    <div class="mt-4">
                        <a href="<?= APP_URL ?>/logout"
                           class="text-muted text-decoration-none">
                            Logout
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
