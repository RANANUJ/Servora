<?php
$pageTitle = $pageTitle ?? 'User Management';
$activePage = $activePage ?? 'users';

require APP_ROOT . '/app/views/admin/layouts/header.php';

$result = $_GET['result'] ?? '';
?>

<style>
    .users-intro {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .users-count {
        min-width: 150px;
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 12px 18px;
    }

    .users-filter {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) 170px 170px auto auto;
        gap: 10px;
        align-items: center;
    }

    .users-filter .form-control,
    .users-filter .form-select {
        min-height: 43px;
        border-color: var(--border-color);
        border-radius: 9px;
        font-size: 13px;
    }

    .users-table th {
        color: #788397;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .users-table td {
        font-size: 13px;
        vertical-align: middle;
    }

    .user-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #FCE7E6;
        color: var(--safety-red);
        font-weight: 800;
        flex-shrink: 0;
    }

    .status-pill {
        display: inline-block;
        border-radius: 30px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .status-active { background: #E7F6ED; color: #187A3D; }
    .status-suspended { background: #FCE8E8; color: #B4232B; }
    .role-pill { background: #EEF1F6; color: #344054; }

    @media (max-width: 1000px) {
        .users-filter {
            grid-template-columns: 1fr 1fr;
        }
        .users-filter .search-field {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 560px) {
        .users-filter { grid-template-columns: 1fr; }
        .users-filter .search-field { grid-column: auto; }
    }
</style>

<div class="users-intro">
    <div>
        <h2 class="fw-bold mb-1">User Management</h2>
        <p class="admin-muted mb-0">
            View registered accounts and manage their access to Servora.
        </p>
    </div>

    <div class="users-count">
        <div class="admin-muted">Matching accounts</div>
        <div class="fs-4 fw-bold"><?= number_format((int) $totalUsers) ?></div>
    </div>
</div>

<?php if ($result === 'updated'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>
        User account status updated successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($result === 'failed'): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        The account could not be updated. Admin accounts and your own account cannot be changed here.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="admin-card mb-4">
    <form method="GET" action="<?= APP_URL ?>/admin/users" class="users-filter">
        <div class="search-field">
            <input
                type="search"
                name="search"
                class="form-control"
                placeholder="Search name, email or phone..."
                value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <select name="role" class="form-select">
            <option value="">All account roles</option>
            <option value="customer" <?= ($roleFilter ?? '') === 'customer' ? 'selected' : '' ?>>Customer</option>
            <option value="provider" <?= ($roleFilter ?? '') === 'provider' ? 'selected' : '' ?>>Provider</option>
            <option value="admin" <?= ($roleFilter ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>

        <select name="status" class="form-select">
            <option value="">All statuses</option>
            <option value="active" <?= ($statusFilter ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="suspended" <?= ($statusFilter ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
        </select>

        <button type="submit" class="btn btn-danger px-4">
            <i class="bi bi-search me-1"></i> Filter
        </button>

        <a href="<?= APP_URL ?>/admin/users" class="btn btn-outline-secondary px-3">
            Reset
        </a>
    </form>
</div>

<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h3 class="admin-section-title mb-1">Registered Accounts</h3>
            <p class="admin-muted mb-0">Showing up to 20 accounts per page.</p>
        </div>
        <span class="badge rounded-pill text-bg-light border px-3 py-2">
            <?= count($users ?? []) ?> displayed
        </span>
    </div>

    <?php if (!empty($users)): ?>
        <div class="table-responsive">
            <table class="table users-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="py-3">User</th>
                        <th class="py-3">Account role</th>
                        <th class="py-3">Provider profile</th>
                        <th class="py-3">Joined</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar">
                                        <?= htmlspecialchars(strtoupper(substr($user['name'] ?? 'U', 0, 1))) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">
                                            <?= htmlspecialchars($user['name'] ?? 'Unknown') ?>
                                        </div>
                                        <div class="admin-muted">
                                            <?= htmlspecialchars($user['email'] ?? '') ?>
                                        </div>
                                        <div class="admin-muted">
                                            <?= htmlspecialchars($user['phone'] ?? 'No phone number') ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="status-pill role-pill">
                                    <?= htmlspecialchars(ucfirst($user['role'] ?? 'unknown')) ?>
                                </span>
                            </td>

                            <td>
                                <?php if (!empty($user['business_name'])): ?>
                                    <div class="fw-semibold">
                                        <?= htmlspecialchars($user['business_name']) ?>
                                    </div>
                                    <div class="admin-muted">
                                        Application:
                                        <?= htmlspecialchars(ucfirst($user['application_status'] ?? 'unknown')) ?>
                                    </div>
                                <?php else: ?>
                                    <span class="admin-muted">No provider profile</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= !empty($user['created_at'])
                                    ? htmlspecialchars(date('d M Y', strtotime($user['created_at'])))
                                    : '—' ?>
                            </td>

                            <td>
                                <span class="status-pill status-<?= htmlspecialchars($user['status'] ?? 'suspended') ?>">
                                    <?= htmlspecialchars(ucfirst($user['status'] ?? 'unknown')) ?>
                                </span>
                            </td>

                            <td class="text-end">
                                <?php if (($user['role'] ?? '') !== 'admin' && (int) $user['id'] !== (int) ($_SESSION['user_id'] ?? 0)): ?>
                                    <form method="POST" action="<?= APP_URL ?>/admin/users/update-status" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to <?= ($user['status'] ?? '') === 'active' ? 'suspend' : 'activate' ?> this account?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                                        <input type="hidden" name="status" value="<?= ($user['status'] ?? '') === 'active' ? 'suspended' : 'active' ?>">

                                        <?php if (($user['status'] ?? '') === 'active'): ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-person-slash me-1"></i> Suspend
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-person-check me-1"></i> Activate
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                <?php else: ?>
                                    <span class="admin-muted">Protected account</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (($totalPages ?? 1) > 1): ?>
            <?php
            $queryParams = [
                'search' => $search ?? '',
                'role' => $roleFilter ?? '',
                'status' => $statusFilter ?? ''
            ];
            ?>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-4">
                <span class="admin-muted">
                    Page <?= (int) $currentPage ?> of <?= (int) $totalPages ?>
                </span>

                <div class="d-flex gap-2">
                    <?php if ($currentPage > 1): ?>
                        <a class="btn btn-sm btn-outline-secondary"
                           href="<?= APP_URL ?>/admin/users?<?= htmlspecialchars(http_build_query($queryParams + ['page' => $currentPage - 1])) ?>">
                            Previous
                        </a>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a class="btn btn-sm btn-outline-secondary"
                           href="<?= APP_URL ?>/admin/users?<?= htmlspecialchars(http_build_query($queryParams + ['page' => $currentPage + 1])) ?>">
                            Next
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-people display-4 text-secondary"></i>
            <h5 class="fw-bold mt-3">No accounts found</h5>
            <p class="admin-muted mb-0">
                Try changing your search text or filters.
            </p>
        </div>
    <?php endif; ?>
</div>

<?php
require APP_ROOT . '/app/views/admin/layouts/footer.php';
?>
