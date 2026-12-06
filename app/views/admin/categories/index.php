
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
        <h2 class="fw-bold mb-1">Category Management</h2>

        <p class="admin-muted mb-0">
            Create and organize main categories and subcategories.
        </p>
    </div>

</div>


<!-- Add Category Form -->
<div class="admin-panel">

    <h5 class="fw-bold mb-3">Add a category</h5>

    <form
        method="post"
        action="<?= APP_URL ?>/admin/categories/save"
        class="row g-3"
    >

        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

        <!-- Category Name -->
        <div class="col-md-4">

            <label class="form-label">Category name *</label>

            <input
                required
                maxlength="120"
                class="form-control"
                name="name"
            >

        </div>


        <!-- Parent Category -->
        <div class="col-md-3">

            <label class="form-label">Parent category</label>

            <select class="form-select" name="parent_id">

                <option value="0">Main category</option>

                <?php foreach (($parentCategories ?? []) as $c): ?>

                    <option value="<?= (int) $c['id'] ?>">
                        <?= $e($c['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- Sort Order -->
        <div class="col-md-2">

            <label class="form-label">Sort order</label>

            <input
                type="number"
                class="form-control"
                name="sort_order"
                value="0"
            >

        </div>


        <!-- Status -->
        <div class="col-md-3">

            <label class="form-label">Status</label>

            <select class="form-select" name="status">

                <option value="active">Active</option>
                <option value="inactive">Inactive</option>

            </select>

        </div>


        <!-- Description -->
        <div class="col-12">

            <label class="form-label">Description</label>

            <textarea
                class="form-control"
                rows="2"
                name="description"
            ></textarea>

        </div>


        <!-- Submit Button -->
        <div class="col-12">

            <button class="btn btn-danger">
                Add category
            </button>

        </div>

    </form>

</div>


<!-- Existing Categories -->
<div class="admin-panel">

    <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3">

        <h5 class="fw-bold mb-0">
            Existing categories
        </h5>


        <!-- Search Form -->
        <form class="admin-filter" method="get">

            <input
                class="form-control"
                name="search"
                value="<?= $e($search) ?>"
                placeholder="Search category"
            >

            <button class="btn btn-dark btn-sm">
                Search
            </button>

            <a
                class="btn btn-outline-secondary btn-sm"
                href="<?= APP_URL ?>/admin/categories"
            >
                Reset
            </a>

        </form>

    </div>


    <!-- Categories Table -->
    <div class="table-responsive">

        <table class="table admin-table mb-0">

            <thead>

                <tr>
                    <th>Category</th>
                    <th>Parent</th>
                    <th>Slug</th>
                    <th>Sort</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

            </thead>


            <tbody>

                <?php foreach (($categories ?? []) as $c): ?>

                    <tr>

                        <!-- Category Details -->
                        <td>

                            <strong>
                                <?= $e($c['name']) ?>
                            </strong>

                            <div class="admin-muted">
                                <?= $e($c['description'] ?? '') ?>
                            </div>

                        </td>


                        <!-- Parent Category -->
                        <td>
                            <?= $e($c['parent_name'] ?? 'Main category') ?>
                        </td>


                        <!-- Slug -->
                        <td>
                            <?= $e($c['slug']) ?>
                        </td>


                        <!-- Sort Order -->
                        <td>
                            <?= (int) $c['sort_order'] ?>
                        </td>


                        <!-- Status -->
                        <td>
                            <?= $badge($c['status']) ?>
                        </td>


                        <!-- Edit Category -->
                        <td>

                            <details>

                                <summary class="btn btn-sm btn-outline-dark">
                                    Edit
                                </summary>


                                <form
                                    class="mt-2 p-3 border rounded bg-light"
                                    style="min-width: 260px"
                                    method="post"
                                    action="<?= APP_URL ?>/admin/categories/save"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= $csrf ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="category_id"
                                        value="<?= (int) $c['id'] ?>"
                                    >


                                    <!-- Category Name -->
                                    <label class="form-label">
                                        Name
                                    </label>

                                    <input
                                        required
                                        maxlength="120"
                                        class="form-control form-control-sm mb-2"
                                        name="name"
                                        value="<?= $e($c['name']) ?>"
                                    >


                                    <!-- Parent Category -->
                                    <label class="form-label">
                                        Parent
                                    </label>

                                    <select
                                        class="form-select form-select-sm mb-2"
                                        name="parent_id"
                                    >

                                        <option value="0">
                                            Main category
                                        </option>

                                        <?php foreach (($parentCategories ?? []) as $pc): ?>

                                            <?php if ((int) $pc['id'] !== (int) $c['id']): ?>

                                                <option
                                                    value="<?= (int) $pc['id'] ?>"
                                                    <?= (int) $c['parent_id'] === (int) $pc['id'] ? 'selected' : '' ?>
                                                >
                                                    <?= $e($pc['name']) ?>
                                                </option>

                                            <?php endif; ?>

                                        <?php endforeach; ?>

                                    </select>


                                    <!-- Description -->
                                    <label class="form-label">
                                        Description
                                    </label>

                                    <textarea
                                        class="form-control form-control-sm mb-2"
                                        name="description"
                                        rows="2"
                                    ><?= $e($c['description'] ?? '') ?></textarea>


                                    <!-- Sort Order and Status -->
                                    <div class="row g-2">

                                        <div class="col-6">

                                            <label class="form-label">
                                                Sort
                                            </label>

                                            <input
                                                type="number"
                                                class="form-control form-control-sm"
                                                name="sort_order"
                                                value="<?= (int) $c['sort_order'] ?>"
                                            >

                                        </div>


                                        <div class="col-6">

                                            <label class="form-label">
                                                Status
                                            </label>

                                            <select
                                                class="form-select form-select-sm"
                                                name="status"
                                            >

                                                <option
                                                    value="active"
                                                    <?= $c['status'] === 'active' ? 'selected' : '' ?>
                                                >
                                                    Active
                                                </option>

                                                <option
                                                    value="inactive"
                                                    <?= $c['status'] === 'inactive' ? 'selected' : '' ?>
                                                >
                                                    Inactive
                                                </option>

                                            </select>

                                        </div>

                                    </div>


                                    <!-- Save Button -->
                                    <button class="btn btn-sm btn-danger mt-2">
                                        Save changes
                                    </button>

                                </form>

                            </details>

                        </td>

                    </tr>

                <?php endforeach; ?>


                <!-- Empty State -->
                <?php if (empty($categories)): ?>

                    <tr>

                        <td colspan="6" class="admin-empty">
                            No categories found.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php require APP_ROOT . '/app/views/admin/layouts/footer.php'; ?>
