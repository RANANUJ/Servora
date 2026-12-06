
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


<!-- Page Heading and Notification Count -->
<div class="admin-page-head">

    <div>

        <h2 class="fw-bold mb-1">
            Notifications
        </h2>

        <p class="admin-muted mb-0">
            Recent notifications recorded for Servora users.
            This screen is a read-only activity view.
        </p>

    </div>


    <!-- Notification Statistics -->
    <div class="admin-stat">

        <strong>
            <?= count($notifications ?? []) ?>
        </strong>

        <span>
            Latest records (up to 200)
        </span>

    </div>

</div>


<!-- Notifications Table -->
<div class="admin-panel">

    <div class="table-responsive">

        <table class="table admin-table mb-0">

            <thead>

                <tr>
                    <th>Notification</th>
                    <th>Recipient</th>
                    <th>Type</th>
                    <th>Read state</th>
                    <th>Date</th>
                </tr>

            </thead>


            <tbody>

                <?php foreach (($notifications ?? []) as $n): ?>

                    <tr>

                        <!-- Notification Details -->
                        <td>

                            <strong>
                                <?= $e($n['title']) ?>
                            </strong>

                            <div
                                class="admin-muted"
                                style="white-space: normal; max-width: 520px"
                            >
                                <?= $e($n['message']) ?>
                            </div>

                        </td>


                        <!-- Recipient Details -->
                        <td>

                            <?= $e($n['recipient_name'] ?? 'Unknown user') ?>

                            <div class="admin-muted">
                                <?= $e($n['email'] ?? '') ?>
                            </div>

                        </td>


                        <!-- Notification Type -->
                        <td>
                            <?= $badge($n['type']) ?>
                        </td>


                        <!-- Read Status -->
                        <td>

                            <?= (int) $n['is_read'] === 1
                                ? $badge('read')
                                : $badge('new')
                            ?>

                        </td>


                        <!-- Notification Date -->
                        <td>
                            <?= $e(date('d M Y, h:i A', strtotime($n['created_at']))) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>


                <!-- Empty State -->
                <?php if (empty($notifications)): ?>

                    <tr>

                        <td colspan="5" class="admin-empty">
                            No notifications have been recorded yet.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php require APP_ROOT . '/app/views/admin/layouts/footer.php'; ?>
