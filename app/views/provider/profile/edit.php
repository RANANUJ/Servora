
<?php

require APP_ROOT . '/app/views/layouts/header.php';

$escape = function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$selectedMainCategoryId = $mainCategory['id'] ?? '';

?>

<section class="customer-dashboard">

    <div class="container">

        <!-- PAGE HEADING -->
        <div class="dashboard-welcome">

            <div>

                <span class="dashboard-eyebrow">
                    <i class="bi bi-briefcase"></i>
                    BUSINESS SETTINGS
                </span>

                <h1>Edit Business Profile</h1>

                <p>
                    Keep your business information accurate and up to date.
                </p>

            </div>

            <div class="dashboard-account-status">
                <span class="status-dot"></span>
                Provider Active
            </div>

        </div>


        <!-- SUCCESS MESSAGE -->
        <?php if (!empty($profileMessage)): ?>

            <div class="alert alert-success alert-dismissible fade show">
                <?= $escape($profileMessage) ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>

        <?php endif; ?>


        <!-- ERROR MESSAGE -->
        <?php if (!empty($profileError)): ?>

            <div class="alert alert-danger alert-dismissible fade show">
                <?= $escape($profileError) ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>

        <?php endif; ?>


        <div class="row g-4">

            <!-- EDIT FORM -->
            <div class="col-lg-8">

                <div class="dashboard-card profile-card">

                    <div class="dashboard-card-heading">

                        <div>
                            <span class="section-eyebrow">
                                BUSINESS INFORMATION
                            </span>

                            <h2>Edit your details</h2>
                        </div>

                        <span class="card-heading-icon">
                            <i class="bi bi-pencil-square"></i>
                        </span>

                    </div>


                    <form method="POST"
                          action="<?= APP_URL ?>/provider/profile/update">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= $escape($csrfToken) ?>">

                        <div class="row g-3">

                            <!-- BUSINESS NAME -->
                            <div class="col-12">

                                <label class="form-label">
                                    Business Name
                                </label>

                                <input type="text"
                                       name="business_name"
                                       class="form-control"
                                       value="<?= $escape($provider['business_name']) ?>"
                                       maxlength="150"
                                       required>

                            </div>


                            <!-- MAIN CATEGORY -->
                            <div class="col-md-6">

                                <label class="form-label">
                                    Main Category
                                </label>

                                <select name="main_category_id"
                                        id="mainCategory"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Select Main Category
                                    </option>

                                    <?php foreach ($categories as $category): ?>

                                        <option
                                            value="<?= (int) $category['id'] ?>"
                                            <?= (string) $selectedMainCategoryId === (string) $category['id'] ? 'selected' : '' ?>
                                        >
                                            <?= $escape($category['name']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <!-- SUBCATEGORY -->
                            <div class="col-md-6">

                                <label class="form-label">
                                    Subcategory
                                </label>

                                <select name="category_id"
                                        id="subcategory"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Select Subcategory
                                    </option>

                                    <?php foreach ($subcategories as $subcategory): ?>

                                        <option
                                            value="<?= (int) $subcategory['id'] ?>"
                                            <?= (string) $provider['category_id'] === (string) $subcategory['id'] ? 'selected' : '' ?>
                                        >
                                            <?= $escape($subcategory['name']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <!-- DESCRIPTION -->
                            <div class="col-12">

                                <label class="form-label">
                                    Business Description
                                </label>

                                <textarea name="description"
                                          class="form-control"
                                          rows="5"
                                          minlength="30"
                                          maxlength="2000"
                                          required><?= $escape($provider['description']) ?></textarea>

                                <small class="text-muted">
                                    Describe your business and the services you provide.
                                    Minimum 30 characters.
                                </small>

                            </div>


                            <!-- ADDRESS -->
                            <div class="col-12">

                                <label class="form-label">
                                    Business Address
                                </label>

                                <textarea name="address"
                                          class="form-control"
                                          rows="3"
                                          maxlength="255"
                                          required><?= $escape($provider['address']) ?></textarea>

                            </div>


                            <!-- CITY -->
                            <div class="col-md-4">

                                <label class="form-label">
                                    City
                                </label>

                                <input type="text"
                                       name="city"
                                       class="form-control"
                                       maxlength="100"
                                       value="<?= $escape($provider['city']) ?>"
                                       required>

                            </div>


                            <!-- STATE -->
                            <div class="col-md-4">

                                <label class="form-label">
                                    State
                                </label>

                                <input type="text"
                                       name="state"
                                       class="form-control"
                                       maxlength="100"
                                       value="<?= $escape($provider['state']) ?>"
                                       required>

                            </div>


                            <!-- PINCODE -->
                            <div class="col-md-4">

                                <label class="form-label">
                                    Pincode
                                </label>

                                <input type="text"
                                       name="pincode"
                                       class="form-control"
                                       maxlength="6"
                                       pattern="[0-9]{6}"
                                       inputmode="numeric"
                                       value="<?= $escape($provider['pincode']) ?>"
                                       required>

                            </div>


                            <!-- BUTTONS -->
                            <div class="col-12 mt-4">

                                <div class="d-flex flex-wrap gap-3">

                                    <button type="submit"
                                            class="btn btn-primary">
                                        <i class="bi bi-check-circle me-2"></i>
                                        Save Changes
                                    </button>

                                    <a href="<?= APP_URL ?>/provider/dashboard"
                                       class="btn btn-outline-secondary">
                                        Cancel
                                    </a>

                                </div>

                            </div>

                        </div>

                    </form>

                </div>

            </div>


            <!-- PROFILE INFORMATION -->
            <div class="col-lg-4">

                <div class="dashboard-card activity-card">

                    <div class="activity-card-top">

                        <span class="activity-icon activity-blue">
                            <i class="bi bi-info-circle"></i>
                        </span>

                    </div>

                    <h3>Keep your profile updated</h3>

                    <p>
                        Accurate business information helps customers
                        understand your services and find your business.
                    </p>

                    <hr>

                    <a href="<?= APP_URL ?>/provider/dashboard"
                       class="activity-explore-link">

                        Back to Provider Dashboard

                        <i class="bi bi-arrow-up-right"></i>

                    </a>

                </div>

            </div>

        </div>


        <!-- DANGER ZONE -->
        <div class="dashboard-activity-section">

            <div class="dashboard-card profile-card">

                <div class="dashboard-card-heading">

                    <div>
                        <span class="section-eyebrow">
                            ACCOUNT SETTINGS
                        </span>

                        <h2>Deactivate Provider Profile</h2>
                    </div>

                    <span class="card-heading-icon text-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </span>

                </div>

                <p class="text-muted">
                    Deactivating your provider profile will stop your
                    provider account from being used. Your customer
                    account and existing booking history will remain.
                </p>

                <button type="button"
                        class="btn btn-outline-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#deactivateProviderModal">

                    <i class="bi bi-person-x me-2"></i>
                    Deactivate Provider Profile

                </button>

            </div>

        </div>

    </div>

</section>


<!-- DEACTIVATION CONFIRMATION MODAL -->
<div class="modal fade"
     id="deactivateProviderModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Deactivate Provider Profile?
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <p>
                    Are you sure you want to deactivate your provider profile?
                </p>

                <p class="text-muted mb-0">
                    Your customer account will remain active, but you
                    will no longer be able to manage your provider business.
                    You cannot deactivate while unfinished bookings exist.
                </p>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">

                    Cancel

                </button>

                <form method="POST"
                      action="<?= APP_URL ?>/provider/account/deactivate">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= $escape($csrfToken) ?>">

                    <button type="submit"
                            class="btn btn-danger">

                        Yes, Deactivate

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const mainCategory = document.getElementById('mainCategory');
    const subcategory = document.getElementById('subcategory');

    if (!mainCategory || !subcategory) {
        return;
    }

    // Remember the currently selected subcategory
    const existingSubcategoryId = subcategory.value;

    // Load subcategories for the selected main category
    async function loadSubcategories(parentId, selectedSubcategoryId = '') {

        subcategory.innerHTML =
            '<option value="">Loading subcategories...</option>';

        subcategory.disabled = true;

        if (!parentId) {
            subcategory.innerHTML =
                '<option value="">Select Subcategory</option>';

            subcategory.disabled = false;
            return;
        }

        try {

            const response = await fetch(
                '<?= APP_URL ?>/dashboard/provider-subcategories?parent_id=' +
                encodeURIComponent(parentId),
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load subcategories.');
            }

            const data = await response.json();

            // Support the endpoint's JSON object response
            const items = Array.isArray(data)
                ? data
                : data.subcategories;

            if (data.success === false || !Array.isArray(items)) {
                throw new Error(
                    data.message || 'Invalid subcategory response.'
                );
            }

            subcategory.innerHTML =
                '<option value="">Select Subcategory</option>';

            items.forEach(function (item) {

                const option = document.createElement('option');

                option.value = item.id;
                option.textContent = item.name;

                if (
                    String(item.id) ===
                    String(selectedSubcategoryId)
                ) {
                    option.selected = true;
                }

                subcategory.appendChild(option);

            });

        } catch (error) {

            console.error('Subcategory error:', error);

            subcategory.innerHTML =
                '<option value="">Unable to load subcategories</option>';

        } finally {

            subcategory.disabled = false;

        }
    }


    // When the main category changes, load its subcategories
    mainCategory.addEventListener('change', function () {

        loadSubcategories(this.value);

    });


    // Existing subcategories are already rendered by PHP.
    // Reload them only if the server did not provide any options.
    if (mainCategory.value && subcategory.options.length <= 1) {

        loadSubcategories(
            mainCategory.value,
            existingSubcategoryId
        );

    }

});
</script>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
