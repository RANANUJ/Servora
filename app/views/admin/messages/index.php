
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


<!-- Page Heading and Message Count -->
<div class="admin-page-head">

    <div>

        <h2 class="fw-bold mb-1">
            Contact Messages
        </h2>

        <p class="admin-muted mb-0">
            Read enquiries submitted through the Servora contact form and track their status.
        </p>

    </div>


    <!-- Matching Messages Statistic -->
    <div class="admin-stat">

        <strong>
            <?= count($messages ?? []) ?>
        </strong>

        <span>
            Matching messages
        </span>

    </div>

</div>


<!-- Search and Filter Section -->
<div class="admin-panel">

    <form class="admin-filter" method="get">

        <!-- Search -->
        <input
            class="form-control"
            name="search"
            value="<?= $e($search) ?>"
            placeholder="Search name, email or subject"
        >


        <!-- Status Filter -->
        <select class="form-select" name="status">

            <option value="">
                All statuses
            </option>

            <?php foreach (['new', 'read', 'replied', 'closed'] as $v): ?>

                <option
                    value="<?= $v ?>"
                    <?= $statusFilter === $v ? 'selected' : '' ?>
                >
                    <?= ucfirst($v) ?>
                </option>

            <?php endforeach; ?>

        </select>


        <!-- Filter Button -->
        <button class="btn btn-dark btn-sm">
            Filter
        </button>


        <!-- Reset Button -->
        <a
            class="btn btn-outline-secondary btn-sm"
            href="<?= APP_URL ?>/admin/messages"
        >
            Reset
        </a>

    </form>

</div>


<!-- Contact Messages Table -->
<div class="admin-panel">

    <div class="table-responsive">

        <table class="table admin-table mb-0">

            <thead>

                <tr>
                    <th>Sender</th>
                    <th>Subject / Message</th>
                    <th>Received</th>
                    <th>Status / Update</th>
                </tr>

            </thead>


            <tbody>

                <?php foreach (($messages ?? []) as $m): ?>

                    <tr>

                        <!-- Sender Details -->
                        <td>

                            <strong>
                                <?= $e($m['name']) ?>
                            </strong>

                            <div class="admin-muted">
                                <?= $e($m['email']) ?>
                            </div>

                        </td>


                        <!-- Subject and Message -->
                        <td>

                            <strong>
                                <?= $e($m['subject']) ?>
                            </strong>

                            <div
                                class="admin-muted"
                                style="white-space: normal; max-width: 600px"
                            >
                                <?= nl2br($e($m['message'])) ?>
                            </div>

                        </td>


                        <!-- Received Date -->
                        <td>
                            <?= $e(date('d M Y, h:i A', strtotime($m['created_at']))) ?>
                        </td>


                        <!-- Current Status -->
                        <td>

                            <?= $badge($m['status']) ?>


                            <!-- Update Message Status Form -->
                            <form
                                class="admin-action-form mt-2"
                                method="post"
                                action="<?= APP_URL ?>/admin/messages/update-status"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= $csrf ?>"
                                >

                                <input
                                    type="hidden"
                                    name="message_id"
                                    value="<?= (int) $m['id'] ?>"
                                >


                                <!-- Status Selection -->
                                <select
                                    class="form-select form-select-sm"
                                    name="status"
                                >

                                    <?php foreach (['new', 'read', 'replied', 'closed'] as $v): ?>

                                        <option
                                            value="<?= $v ?>"
                                            <?= $m['status'] === $v ? 'selected' : '' ?>
                                        >
                                            <?= ucfirst($v) ?>
                                        </option>

                                    <?php endforeach; ?>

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
                <?php if (empty($messages)): ?>

                    <tr>

                        <td colspan="4" class="admin-empty">
                            No contact messages found.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php require APP_ROOT . '/app/views/admin/layouts/footer.php'; ?>
