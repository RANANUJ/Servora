
<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>

<div class="container py-5">
    <a href="<?= APP_URL ?>/admin/provider-applications"
       class="text-decoration-none">
        <i class="bi bi-arrow-left"></i>
        Back to applications
    </a>

    <div class="card border-0 shadow-sm rounded-4 mt-4">
        <div class="card-body p-4 p-md-5">

            <h2 class="fw-bold mb-4">
                Provider Application Details
            </h2>

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Applicant Name</label>
                    <div class="fw-semibold">
                        <?= htmlspecialchars(
                            $application['applicant_name']
                        ) ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Email</label>
                    <div class="fw-semibold">
                        <?= htmlspecialchars(
                            $application['applicant_email']
                        ) ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Phone</label>
                    <div class="fw-semibold">
                        <?= htmlspecialchars(
                            $application['applicant_phone'] ?? 'Not provided'
                        ) ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Business Name</label>
                    <div class="fw-semibold">
                        <?= htmlspecialchars(
                            $application['business_name']
                        ) ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Service Category</label>
                    <div class="fw-semibold">
                        <?= htmlspecialchars(
                            $application['category_name'] ?? 'Not specified'
                        ) ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Pincode</label>
                    <div class="fw-semibold">
                        <?= htmlspecialchars(
                            $application['pincode']
                        ) ?>
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Business Description</label>
                    <div class="border rounded-3 p-3 mt-1">
                        <?= nl2br(
                            htmlspecialchars(
                                $application['description']
                            )
                        ) ?>
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Business Address</label>
                    <div class="fw-semibold">
                        <?= htmlspecialchars(
                            $application['address']
                        ) ?>,
                        <?= htmlspecialchars(
                            $application['city']
                        ) ?>,
                        <?= htmlspecialchars(
                            $application['state']
                        ) ?>
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Application Status</label>
                    <div>
                        <span class="badge bg-warning text-dark">
                            <?= htmlspecialchars(
                                ucfirst(
                                    $application['application_status']
                                )
                            ) ?>
                        </span>
                    </div>
                </div>

            </div>

            <?php if (
                $application['application_status'] === 'pending'
            ): ?>

                <hr class="my-4">

                <div class="row g-4">

                    <div class="col-md-6">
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

                            <button type="submit"
                                    class="btn btn-success w-100">
                                <i class="bi bi-check-circle me-1"></i>
                                Approve Application
                            </button>
                        </form>
                    </div>

                    <div class="col-md-6">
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
                                required
                                placeholder="Explain why this application is rejected..."
                            ></textarea>

                            <button type="submit"
                                    class="btn btn-danger w-100">
                                <i class="bi bi-x-circle me-1"></i>
                                Reject Application
                            </button>
                        </form>
                    </div>

                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
