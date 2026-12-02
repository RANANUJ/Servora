
<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Provider Applications</h2>
            <p class="text-muted mb-0">
                Review and manage provider applications.
            </p>
        </div>
    </div>

    <?php
    $result = $_GET['result'] ?? '';

    $messages = [
        'approved' => ['success', 'Provider application approved.'],
        'rejected' => ['success', 'Provider application rejected.'],
        'failed' => ['danger', 'The application could not be updated.'],
        'missing' => ['warning', 'Please provide a rejection reason.']
    ];
    ?>

    <?php if (isset($messages[$result])): ?>
        <div class="alert alert-<?= $messages[$result][0] ?>">
            <?= htmlspecialchars($messages[$result][1]) ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">

            <?php if (empty($applications)): ?>

                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted"
                       style="font-size: 3rem;"></i>

                    <h5 class="mt-3">No pending applications</h5>

                    <p class="text-muted mb-0">
                        New provider applications will appear here.
                    </p>
                </div>

            <?php else: ?>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Applicant</th>
                                <th>Business</th>
                                <th>Category</th>
                                <th>Submitted</th>
                                <th class="text-end px-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($applications as $application): ?>
                                <tr>
                                    <td class="px-4">
                                        <div class="fw-semibold">
                                            <?= htmlspecialchars(
                                                $application['applicant_name']
                                            ) ?>
                                        </div>

                                        <small class="text-muted">
                                            <?= htmlspecialchars(
                                                $application['applicant_email']
                                            ) ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $application['business_name']
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $application['category_name']
                                            ?? 'Not specified'
                                        ) ?>
                                    </td>

                                    <td>
                                        <small class="text-muted">
                                            <?= htmlspecialchars(
                                                $application['application_submitted_at']
                                                ?? ''
                                            ) ?>
                                        </small>
                                    </td>

                                    <td class="text-end px-4">
                                        <a
                                            href="<?= APP_URL ?>/admin/provider-application/details?user_id=<?= (int) $application['user_id'] ?>"
                                            class="btn btn-sm btn-primary"
                                        >
                                            Review
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
