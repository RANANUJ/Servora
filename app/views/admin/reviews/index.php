
<?php

$pageTitle = $pageTitle ?? 'Admin';
$activePage = $activePage ?? '';

require APP_ROOT . '/app/views/admin/layouts/header.php';

$result = $_GET['result'] ?? '';

$e = function ($v) {
    return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
};

$badge = function ($v) use ($e) {
    $v = (string) $v;

    $cls = in_array($v, ['active', 'approved', 'completed', 'published', 'replied'], true)
        ? 'success'
        : (
            in_array($v, ['pending', 'new', 'read', 'in_progress'], true)
                ? 'warning'
                : (
                    in_array($v, ['suspended', 'rejected', 'hidden', 'cancelled', 'inactive', 'closed'], true)
                        ? 'secondary'
                        : 'light'
                )
        );

    return '<span class="badge text-bg-' . $cls . '">'
        . $e(ucwords(str_replace('_', ' ', $v)))
        . '</span>';
};

$csrf = $e($csrfToken ?? '');

?>

<style>
    .admin-page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .admin-panel {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 13px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .admin-table {
        min-width: 760px;
    }

    .admin-table th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #718096;
        background: #faf9f7;
        white-space: nowrap;
    }

    .admin-table td {
        font-size: 13px;
        vertical-align: middle;
    }

    .admin-table td,
    .admin-table th {
        padding: 13px 12px;
    }

    .admin-filter {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .admin-filter .form-control,
    .admin-filter .form-select {
        max-width: 250px;
        min-height: 40px;
        font-size: 13px;
    }

    .admin-action-form {
        display: inline-flex;
        gap: 5px;
        align-items: center;
    }

    .admin-action-form .form-select {
        width: auto;
        min-width: 125px;
        font-size: 12px;
    }

    .admin-stat {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 18px;
    }

    .admin-stat strong {
        font-size: 25px;
        display: block;
        color: var(--deep-navy);
    }

    .admin-stat span {
        font-size: 12px;
        color: var(--text-muted);
    }

    .admin-empty {
        padding: 40px;
        text-align: center;
        color: var(--text-muted);
    }

    @media (max-width: 650px) {
        .admin-panel {
            padding: 14px;
        }

        .admin-filter > * {
            max-width: none !important;
            width: 100%;
        }

        .admin-page-head h2 {
            font-size: 20px;
        }
    }
</style>


<!-- Result Messages -->
<?php if ($result && !in_array($result, ['updated', 'saved', 'profile_saved', 'password_saved'], true)): ?>

    <div class="alert alert-warning py-2">
        The requested action could not be completed.
        Please check the information and try again.
    </div>

<?php elseif ($result): ?>

    <div class="alert alert-success py-2">
        Changes saved successfully.
    </div>

<?php endif; ?>


<!-- Page Heading -->
<div class="admin-page-head">

    <div>

        <h2 class="fw-bold mb-1">
            Review Management
        </h2>

        <p class="admin-muted mb-0">
            Moderate customer feedback while retaining review history.
        </p>

    </div>

</div>


<!-- Review Status Filter -->
<div class="admin-panel">

    <form class="admin-filter" method="get">

        <select class="form-select" name="status">

            <option value="">
                All reviews
            </option>

            <option
                value="published"
                <?= $statusFilter === 'published' ? 'selected' : '' ?>
            >
                Published
            </option>

            <option
                value="hidden"
                <?= $statusFilter === 'hidden' ? 'selected' : '' ?>
            >
                Hidden
            </option>

        </select>


        <!-- Filter Button -->
        <button class="btn btn-dark btn-sm">
            Filter
        </button>


        <!-- Reset Button -->
        <a
            class="btn btn-outline-secondary btn-sm"
            href="<?= APP_URL ?>/admin/reviews"
        >
            Reset
        </a>

    </form>

</div>


<!-- Reviews Table -->
<div class="admin-panel">

    <div class="table-responsive">

        <table class="table admin-table mb-0">

            <thead>

                <tr>
                    <th>Customer / Review</th>
                    <th>Service / Provider</th>
                    <th>Booking</th>
                    <th>Rating</th>
                    <th>Date</th>
                    <th>Status / Action</th>
                </tr>

            </thead>


            <tbody>

                <?php foreach (($reviews ?? []) as $r): ?>

                    <tr>

                        <!-- Customer and Review Comment -->
                        <td>

                            <strong>
                                <?= $e($r['customer_name'] ?? 'Customer') ?>
                            </strong>

                            <div
                                class="admin-muted"
                                style="max-width: 360px; white-space: normal"
                            >
                                <?= $e($r['comment'] ?? 'No written comment') ?>
                            </div>

                        </td>


                        <!-- Service and Provider -->
                        <td>

                            <?= $e($r['service_title'] ?? '—') ?>

                            <div class="admin-muted">
                                <?= $e($r['business_name'] ?? '—') ?>
                            </div>

                        </td>


                        <!-- Booking Number -->
                        <td>
                            <?= $e($r['booking_number'] ?? '—') ?>
                        </td>


                        <!-- Rating -->
                        <td>

                            <span class="text-warning">★</span>

                            <?= (int) $r['rating'] ?>/5

                        </td>


                        <!-- Review Date -->
                        <td>
                            <?= $e(date('d M Y', strtotime($r['created_at']))) ?>
                        </td>


                        <!-- Review Status and Update Form -->
                        <td>

                            <?= $badge($r['status']) ?>


                            <form
                                class="admin-action-form mt-2"
                                method="post"
                                action="<?= APP_URL ?>/admin/reviews/update-status"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= $csrf ?>"
                                >

                                <input
                                    type="hidden"
                                    name="review_id"
                                    value="<?= (int) $r['id'] ?>"
                                >


                                <!-- Status Selection -->
                                <select
                                    class="form-select form-select-sm"
                                    name="status"
                                >

                                    <option
                                        value="published"
                                        <?= $r['status'] === 'published' ? 'selected' : '' ?>
                                    >
                                        Published
                                    </option>

                                    <option
                                        value="hidden"
                                        <?= $r['status'] === 'hidden' ? 'selected' : '' ?>
                                    >
                                        Hidden
                                    </option>

                                </select>


                                <!-- Save Status -->
                                <button class="btn btn-sm btn-outline-dark">
                                    Save
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>


                <!-- Empty State -->
                <?php if (empty($reviews)): ?>

                    <tr>

                        <td colspan="6" class="admin-empty">
                            No reviews found.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php require APP_ROOT . '/app/views/admin/layouts/footer.php'; ?>
