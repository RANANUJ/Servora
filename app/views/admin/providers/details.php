
<?php
$pageTitle = 'Provider Application Details';
$activePage = 'applications';

require APP_ROOT . '/app/views/admin/layouts/header.php';

$applicantName = $application['applicant_name'] ?? 'N/A';
$applicantEmail = $application['applicant_email'] ?? 'N/A';
$applicantPhone = $application['applicant_phone'] ?? 'Not provided';
$businessName = $application['business_name'] ?? 'N/A';
$categoryName = $application['category_name'] ?? 'Not specified';
?>

<!-- Page heading -->
<div class="mb-4">

    <a href="<?= APP_URL ?>/admin/provider-applications"
       class="text-decoration-none text-muted">

        <i class="bi bi-arrow-left me-1"></i>
        Back to Provider Applications

    </a>

    <div class="mt-3">
        <h2 class="fw-bold mb-1">Provider Application Details</h2>

        <p class="admin-muted mb-0">
            Review the applicant's business information and application.
        </p>
    </div>

</div>


<div class="admin-card">

    <!-- Applicant information -->
    <h5 class="fw-bold mb-3">
        <i class="bi bi-person-circle me-2 text-danger"></i>
        Applicant Information
    </h5>

    <div class="row g-4">

        <div class="col-md-6">
            <label class="admin-muted">Applicant Name</label>
            <div class="fw-semibold">
                <?= htmlspecialchars($applicantName) ?>
            </div>
        </div>

        <div class="col-md-6">
            <label class="admin-muted">Email Address</label>
            <div class="fw-semibold">
                <?= htmlspecialchars($applicantEmail) ?>
            </div>
        </div>

        <div class="col-md-6">
            <label class="admin-muted">Phone Number</label>
            <div class="fw-semibold">
                <?= htmlspecialchars($applicantPhone) ?>
            </div>
        </div>

        <div class="col-md-6">
            <label class="admin-muted">Application Submitted</label>
            <div class="fw-semibold">
                <?php if (!empty($application['application_submitted_at'])): ?>
                    <?= htmlspecialchars(
                        date('d M Y, h:i A', strtotime($application['application_submitted_at']))
                    ) ?>
                <?php else: ?>
                    Not available
                <?php endif; ?>
            </div>
        </div>

    </div>


    <hr class="my-4">


    <!-- Business information -->
    <h5 class="fw-bold mb-3">
        <i class="bi bi-building me-2 text-danger"></i>
        Business Information
    </h5>

    <div class="row g-4">

        <div class="col-md-6">
            <label class="admin-muted">Business Name</label>
            <div class="fw-semibold">
                <?= htmlspecialchars($businessName) ?>
            </div>
        </div>

        <div class="col-md-6">
            <label class="admin-muted">Service Category</label>
            <div class="fw-semibold">
                <?= htmlspecialchars($categoryName) ?>
            </div>
        </div>

        <div class="col-12">
            <label class="admin-muted">Business Description</label>

            <div class="border rounded-3 p-3 mt-1">
                <?= nl2br(
                    htmlspecialchars($application['description'] ?? '')
                ) ?>
            </div>
        </div>

        <div class="col-12">
            <label class="admin-muted">Business Address</label>

            <div class="fw-semibold">
                <?= htmlspecialchars($application['address'] ?? '') ?>,
                <?= htmlspecialchars($application['city'] ?? '') ?>,
                <?= htmlspecialchars($application['state'] ?? '') ?> -
                <?= htmlspecialchars($application['pincode'] ?? '') ?>
            </div>
        </div>

    </div>


    <hr class="my-4">


    <!-- Application status -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

        <h5 class="fw-bold mb-0">
            <i class="bi bi-clipboard-check me-2 text-danger"></i>
            Application Status
        </h5>

        <?php
        $applicationStatus = $application['application_status'] ?? 'pending';

        $statusClasses = [
            'pending' => 'bg-warning text-dark',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger'
        ];
        ?>

        <span class="badge <?= $statusClasses[$applicationStatus] ?? 'bg-secondary' ?> px-3 py-2">
            <?= htmlspecialchars(ucfirst($applicationStatus)) ?>
        </span>

    </div>


    <!-- Provider's resubmission explanation -->
    <?php if (!empty($application['resubmission_note'])): ?>

        <div class="mt-4">

            <div class="alert alert-info mb-0">

                <h6 class="fw-bold">
                    <i class="bi bi-chat-left-text-fill me-2"></i>
                    Additional Information from Provider
                </h6>

                <p class="mb-0 mt-2">
                    <?= nl2br(
                        htmlspecialchars($application['resubmission_note'])
                    ) ?>
                </p>

            </div>

        </div>

    <?php endif; ?>


    <!-- Approval and rejection actions -->
    <?php if ($applicationStatus === 'pending'): ?>

        <hr class="my-4">

        <h5 class="fw-bold mb-3">
            Review Application
        </h5>

        <div class="row g-4">

            <!-- Approve -->
            <div class="col-md-6">

                <div class="border rounded-3 p-3 h-100">

                    <h6 class="fw-bold mb-2">Approve Application</h6>

                    <p class="admin-muted mb-3">
                        Approve this application and activate the provider account.
                    </p>

                    <form
                        method="POST"
                        action="<?= APP_URL ?>/admin/provider-application/approve"
                        onsubmit="return confirm('Approve this provider application?');"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($csrfToken) ?>"
                        >

                        <input
                            type="hidden"
                            name="user_id"
                            value="<?= (int) $application['user_id'] ?>"
                        >

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i>
                            Approve Application
                        </button>

                    </form>

                </div>

            </div>


            <!-- Reject -->
            <div class="col-md-6">

                <div class="border rounded-3 p-3 h-100">

                    <h6 class="fw-bold mb-2">Reject Application</h6>

                    <p class="admin-muted mb-3">
                        Provide a clear reason so the provider can correct
                        the application and resubmit it.
                    </p>

                    <form
                        method="POST"
                        action="<?= APP_URL ?>/admin/provider-application/reject"
                        onsubmit="return confirm('Reject this provider application?');"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($csrfToken) ?>"
                        >

                        <input
                            type="hidden"
                            name="user_id"
                            value="<?= (int) $application['user_id'] ?>"
                        >

                        <label class="form-label fw-semibold">
                            Rejection Reason
                        </label>

                        <textarea
                            name="rejection_reason"
                            class="form-control mb-3"
                            rows="4"
                            minlength="5"
                            maxlength="2000"
                            required
                            placeholder="Explain why this application is rejected..."
                        ></textarea>

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-x-circle me-1"></i>
                            Reject Application
                        </button>

                    </form>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>


<?php
require APP_ROOT . '/app/views/admin/layouts/footer.php';
?>
