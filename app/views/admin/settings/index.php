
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


<!-- Page heading -->
<div class="admin-page-head">

    <div>
        <h2 class="fw-bold mb-1">Admin Settings</h2>

        <p class="admin-muted mb-0">
            Update your administrator profile and account password.
        </p>
    </div>

</div>


<!-- Settings forms -->
<div class="row g-4">

    <!-- Administrator profile -->
    <div class="col-lg-6">

        <div class="admin-panel">

            <h5 class="fw-bold mb-3">
                Administrator profile
            </h5>

            <form
                method="post"
                action="<?= APP_URL ?>/admin/settings/profile"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $csrf ?>"
                >

                <div class="mb-3">

                    <label class="form-label">
                        Full name
                    </label>

                    <input
                        required
                        maxlength="100"
                        class="form-control"
                        name="name"
                        value="<?= $e($adminAccount['name'] ?? '') ?>"
                    >

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Email address
                    </label>

                    <input
                        required
                        type="email"
                        class="form-control"
                        name="email"
                        value="<?= $e($adminAccount['email'] ?? '') ?>"
                    >

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Phone
                    </label>

                    <input
                        class="form-control"
                        name="phone"
                        value="<?= $e($adminAccount['phone'] ?? '') ?>"
                    >

                </div>


                <button class="btn btn-danger">
                    Save profile
                </button>

            </form>

        </div>

    </div>


    <!-- Change password -->
    <div class="col-lg-6">

        <div class="admin-panel">

            <h5 class="fw-bold mb-3">
                Change password
            </h5>

            <form
                method="post"
                action="<?= APP_URL ?>/admin/settings/password"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $csrf ?>"
                >

                <div class="mb-3">

                    <label class="form-label">
                        Current password
                    </label>

                    <input
                        required
                        type="password"
                        class="form-control"
                        name="current_password"
                        autocomplete="current-password"
                    >

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        New password
                    </label>

                    <input
                        required
                        minlength="8"
                        type="password"
                        class="form-control"
                        name="new_password"
                        autocomplete="new-password"
                    >

                    <div class="form-text">
                        Use at least 8 characters.
                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Confirm new password
                    </label>

                    <input
                        required
                        minlength="8"
                        type="password"
                        class="form-control"
                        name="confirm_password"
                        autocomplete="new-password"
                    >

                </div>


                <button class="btn btn-dark">
                    Update password
                </button>

            </form>

        </div>

    </div>

</div>


<!-- Admin account creation date -->
<div class="admin-muted">
    Admin account created:
    <?= $e(isset($adminAccount['created_at']) ? date('d M Y', strtotime($adminAccount['created_at'])) : '—') ?>
</div>


<?php require APP_ROOT . '/app/views/admin/layouts/footer.php'; ?>
