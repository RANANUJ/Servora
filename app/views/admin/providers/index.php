
<?php
$pageTitle = $pageTitle ?? 'Provider Applications';
$activePage = $activePage ?? 'applications';

require APP_ROOT . '/app/views/admin/layouts/header.php';
?>

<?php
$result = $_GET['result'] ?? '';
?>

<!-- Page introduction -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
        <h2 class="fw-bold mb-1">Provider Applications</h2>
        <p class="admin-muted mb-0">
            Review and manage people applying to become Servora service providers.
        </p>
    </div>

    <div class="admin-card py-2 px-3">
        <span class="admin-muted">Pending applications</span>
        <div class="fs-4 fw-bold">
            <?= count($applications ?? []) ?>
        </div>
    </div>

</div>


<!-- Result messages -->
<?php if ($result === 'approved'): ?>

    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        Provider application approved successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

<?php elseif ($result === 'rejected'): ?>

    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        Provider application rejected successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

<?php elseif ($result === 'failed'): ?>

    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        The application could not be updated. Please try again.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

<?php elseif ($result === 'missing'): ?>

    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        Please provide a rejection reason before submitting.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

<?php endif; ?>


<!-- Applications table -->
<div class="admin-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h3 class="admin-section-title mb-1">Pending Applications</h3>
            <p class="admin-muted mb-0">
                Applications waiting for admin review.
            </p>
        </div>

        <span class="badge rounded-pill text-bg-warning px-3 py-2">
            <?= count($applications ?? []) ?> Pending
        </span>

    </div>


    <?php if (!empty($applications)): ?>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>
                    <tr class="text-secondary small">
                        <th class="py-3">Applicant</th>
                        <th class="py-3">Business</th>
                        <th class="py-3">Category</th>
                        <th class="py-3">Location</th>
                        <th class="py-3">Submitted</th>
                        <th class="py-3 text-end">Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($applications as $application): ?>

                        <tr>

                            <!-- Applicant details -->
                            <td class="py-3">

                                <div class="fw-semibold">
                                    <?= htmlspecialchars($application['applicant_name'] ?? 'N/A') ?>
                                </div>

                                <div class="admin-muted">
                                    <?= htmlspecialchars($application['applicant_email'] ?? '') ?>
                                </div>

                                <?php if (!empty($application['applicant_phone'])): ?>
                                    <div class="admin-muted">
                                        <?= htmlspecialchars($application['applicant_phone']) ?>
                                    </div>
                                <?php endif; ?>

                            </td>


                            <!-- Business name -->
                            <td class="py-3">
                                <span class="fw-semibold">
                                    <?= htmlspecialchars($application['business_name'] ?? 'N/A') ?>
                                </span>
                            </td>


                            <!-- Category -->
                            <td class="py-3">
                                <?= htmlspecialchars($application['category_name'] ?? 'N/A') ?>
                            </td>


                            <!-- Location -->
                            <td class="py-3">
                                <div>
                                    <?= htmlspecialchars($application['city'] ?? 'N/A') ?>
                                </div>

                                <?php if (!empty($application['state'])): ?>
                                    <div class="admin-muted">
                                        <?= htmlspecialchars($application['state']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>


                            <!-- Submission date -->
                            <td class="py-3">
                                <span class="admin-muted">
                                    <?php
                                    if (!empty($application['application_submitted_at'])) {
                                        echo htmlspecialchars(
                                            date(
                                                'd M Y',
                                                strtotime($application['application_submitted_at'])
                                            )
                                        );
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                </span>
                            </td>


                            <!-- Review button -->
                            <td class="py-3 text-end">

                                <a
                                    href="<?= APP_URL ?>/admin/provider-application/details?user_id=<?= (int) $application['user_id'] ?>"
                                    class="btn btn-sm btn-outline-danger"
                                >
                                    <i class="bi bi-eye me-1"></i>
                                    Review
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="text-center py-5">

            <div class="mb-3">
                <i class="bi bi-person-check display-4 text-secondary"></i>
            </div>

            <h5 class="fw-bold">No Pending Applications</h5>

            <p class="admin-muted mb-0">
                There are currently no provider applications waiting for review.
            </p>

        </div>

    <?php endif; ?>

</div>


<?php
require APP_ROOT . '/app/views/admin/layouts/footer.php';
?>
