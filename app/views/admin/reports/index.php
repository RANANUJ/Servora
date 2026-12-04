
<?php

// Safely escape output before displaying it in HTML.
$e = static function ($value) {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

// Admin page settings.
$pageTitle = $pageTitle ?? 'Admin';
$activePage = $activePage ?? '';

// Load shared admin header and sidebar.
require APP_ROOT . '/app/views/admin/layouts/header.php';

// Get action result from URL.
$result = $_GET['result'] ?? '';

// Badge helper for displaying statuses.
// use ($e) allows this function to access the escape helper.
$badge = function ($v) use ($e) {

    $v = (string) $v;

    $cls = in_array(
        $v,
        ['active', 'approved', 'completed', 'published', 'replied'],
        true
    )
        ? 'success'
        : (
            in_array(
                $v,
                ['pending', 'new', 'read', 'in_progress'],
                true
            )
                ? 'warning'
                : (
                    in_array(
                        $v,
                        [
                            'suspended',
                            'rejected',
                            'hidden',
                            'cancelled',
                            'inactive',
                            'closed'
                        ],
                        true
                    )
                        ? 'secondary'
                        : 'light'
                )
        );

    return '<span class="badge text-bg-' . $cls . '">'
        . $e(ucwords(str_replace('_', ' ', $v)))
        . '</span>';
};

// CSRF token.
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

<!-- Action result message -->
<?php if (
    $result &&
    !in_array(
        $result,
        ['updated', 'saved', 'profile_saved', 'password_saved'],
        true
    )
): ?>

    <div class="alert alert-warning py-2">
        The requested action could not be completed.
        Please check the information and try again.
    </div>

<?php elseif ($result): ?>

    <div class="alert alert-success py-2">
        Changes saved successfully.
    </div>

<?php endif; ?>


<?php

// Get report data.
$r = $reports ?? [];

$sum = $r['summary'] ?? [];

?>

<!-- Page heading -->
<div class="admin-page-head">

    <div>
        <h2 class="fw-bold mb-1">
            Reports &amp; Analytics
        </h2>

        <p class="admin-muted mb-0">
            Live summaries calculated from Servora database records.
        </p>
    </div>

</div>


<!-- Statistics cards -->
<div class="row g-3 mb-4">

    <?php

    $statistics = [
        ['Customers', $sum['customers'] ?? 0],

        ['Approved providers', $sum['providers'] ?? 0],

        ['Services', $sum['services'] ?? 0],

        ['Bookings', $sum['bookings'] ?? 0],

        [
            'Completed booking value',
            '₹' . number_format(
                (float) ($sum['completed_booking_value'] ?? 0),
                2
            )
        ],

        ['Reviews', $sum['reviews'] ?? 0],

        [
            'Average published rating',
            number_format(
                (float) ($sum['average_rating'] ?? 0),
                2
            ) . '/5'
        ]
    ];

    ?>

    <?php foreach ($statistics as $stat): ?>

        <div class="col-6 col-xl-3">

            <div class="admin-stat h-100">

                <strong>
                    <?= $e($stat[1]) ?>
                </strong>

                <span>
                    <?= $e($stat[0]) ?>
                </span>

            </div>

        </div>

    <?php endforeach; ?>

</div>


<!-- Booking analytics -->
<div class="row g-3">

    <!-- Monthly booking volume -->
    <div class="col-lg-7">

        <div class="admin-panel h-100">

            <h5 class="fw-bold mb-3">
                Booking volume by month
            </h5>

            <?php

            $monthly = $r['monthly'] ?? [];

            $max = 1;

            foreach ($monthly as $m) {
                $max = max($max, (int) $m['total']);
            }

            ?>

            <?php if (!empty($monthly)): ?>

                <?php foreach ($monthly as $m): ?>

                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div style="width:90px;font-size:13px">
                            <?= $e($m['month']) ?>
                        </div>

                        <div
                            class="progress flex-grow-1"
                            style="height:13px"
                        >

                            <div
                                class="progress-bar"
                                role="progressbar"
                                style="width:<?= round(
                                    ((int) $m['total'] / $max) * 100
                                ) ?>%;background:#D21216"
                            ></div>

                        </div>

                        <strong>
                            <?= (int) $m['total'] ?>
                        </strong>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="admin-muted">
                    No booking records are available for the last six months.
                </p>

            <?php endif; ?>

        </div>

    </div>


    <!-- Bookings by status -->
    <div class="col-lg-5">

        <div class="admin-panel h-100">

            <h5 class="fw-bold mb-3">
                Bookings by status
            </h5>

            <?php foreach (($r['statuses'] ?? []) as $st): ?>

                <div class="d-flex justify-content-between border-bottom py-2">

                    <span>
                        <?= $badge($st['status'] ?? '') ?>
                    </span>

                    <strong>
                        <?= (int) ($st['total'] ?? 0) ?>
                    </strong>

                </div>

            <?php endforeach; ?>

            <?php if (empty($r['statuses'])): ?>

                <p class="admin-muted">
                    No booking status data yet.
                </p>

            <?php endif; ?>

        </div>

    </div>


    <!-- Most booked categories -->
    <div class="col-12">

        <div class="admin-panel">

            <h5 class="fw-bold mb-3">
                Most-booked categories
            </h5>

            <div class="table-responsive">

                <table class="table admin-table mb-0">

                    <thead>

                        <tr>
                            <th>Category</th>
                            <th>Bookings</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach (($r['popular'] ?? []) as $cat): ?>

                            <tr>

                                <td>
                                    <?= $e($cat['name'] ?? '') ?>
                                </td>

                                <td>
                                    <?= (int) ($cat['total'] ?? 0) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($r['popular'])): ?>

                            <tr>

                                <td colspan="2" class="admin-muted">
                                    No category records found.
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<?php

// Load shared admin footer.
require APP_ROOT . '/app/views/admin/layouts/footer.php';

?>
