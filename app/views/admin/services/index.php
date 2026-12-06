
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

<!-- Result message -->
<?php if ($result && !in_array($result, ['updated', 'saved', 'profile_saved', 'password_saved'], true)): ?>

    <div class="alert alert-warning py-2">
        The requested action could not be completed. Please check the information and try again.
    </div>

<?php elseif ($result): ?>

    <div class="alert alert-success py-2">
        Changes saved successfully.
    </div>

<?php endif; ?>


<!-- Page heading and service count -->
<div class="admin-page-head">

    <div>
        <h2 class="fw-bold mb-1">Service Management</h2>

        <p class="admin-muted mb-0">
            Review services listed by approved providers and control listing visibility.
        </p>
    </div>

    <div class="admin-stat">
        <strong><?= count($services ?? []) ?></strong>
        <span>Matching services</span>
    </div>

</div>


<!-- Search and status filters -->
<div class="admin-panel">

    <form class="admin-filter" method="get">

        <input
            class="form-control"
            name="search"
            value="<?= $e($search) ?>"
            placeholder="Search service, provider or owner"
        >

        <select class="form-select" name="status">

            <option value="">All statuses</option>

            <option
                value="active"
                <?= $statusFilter === 'active' ? 'selected' : '' ?>
            >
                Active
            </option>

            <option
                value="inactive"
                <?= $statusFilter === 'inactive' ? 'selected' : '' ?>
            >
                Inactive
            </option>

        </select>

        <button class="btn btn-dark btn-sm">
            Filter
        </button>

        <a
            class="btn btn-outline-secondary btn-sm"
            href="<?= APP_URL ?>/admin/services"
        >
            Reset
        </a>

    </form>

</div>


<!-- Services table -->
<div class="admin-panel">

    <div class="table-responsive">

        <table class="table admin-table mb-0">

            <thead>
                <tr>
                    <th>Service</th>
                    <th>Provider</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach (($services ?? []) as $s): ?>

                    <tr>

                        <!-- Service details -->
                        <td>
                            <strong>
                                <?= $e($s['title']) ?>
                            </strong>

                            <div class="admin-muted">
                                Added <?= $e(date('d M Y', strtotime($s['created_at']))) ?>
                            </div>
                        </td>


                        <!-- Provider details -->
                        <td>
                            <?= $e($s['business_name']) ?>

                            <div class="admin-muted">
                                <?= $e($s['owner_name']) ?>
                            </div>
                        </td>


                        <!-- Category -->
                        <td>
                            <?= $e($s['category_name'] ?? '—') ?>
                        </td>


                        <!-- Service price -->
                        <td>
                            ₹<?= number_format((float) $s['price'], 2) ?>

                            <div class="admin-muted">
                                <?= $e(str_replace('_', ' ', $s['price_type'])) ?>
                            </div>
                        </td>


                        <!-- Current status -->
                        <td>
                            <?= $badge($s['status']) ?>
                        </td>


                        <!-- Update service status -->
                        <td>

                            <form
                                class="admin-action-form"
                                method="post"
                                action="<?= APP_URL ?>/admin/services/update-status"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= $csrf ?>"
                                >

                                <input
                                    type="hidden"
                                    name="service_id"
                                    value="<?= (int) $s['id'] ?>"
                                >

                                <select
                                    class="form-select form-select-sm"
                                    name="status"
                                >

                                    <option
                                        value="active"
                                        <?= $s['status'] === 'active' ? 'selected' : '' ?>
                                    >
                                        Active
                                    </option>

                                    <option
                                        value="inactive"
                                        <?= $s['status'] === 'inactive' ? 'selected' : '' ?>
                                    >
                                        Inactive
                                    </option>

                                </select>

                                <button class="btn btn-sm btn-outline-dark">
                                    Save
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>


                <!-- Empty state -->
                <?php if (empty($services)): ?>

                    <tr>
                        <td colspan="6" class="admin-empty">
                            No services match these filters.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php require APP_ROOT . '/app/views/admin/layouts/footer.php'; ?>
