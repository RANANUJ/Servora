
<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>

<?php
$serviceId = (int) ($service['id'] ?? 0);
$currentMainCategoryId = (int) ($service['main_category_id'] ?? 0);
$currentSubcategoryId = (int) ($service['category_id'] ?? 0);
$currentPriceType = $service['price_type'] ?? 'fixed';
?>

<style>
.service-edit-card {
    border: 1px solid #E8EDF5;
    border-radius: 14px;
}

.service-edit-card .form-label {
    font-weight: 600;
    color: #17243A;
}

.service-edit-card .form-control,
.service-edit-card .form-select {
    padding: 11px 13px;
    border-color: #DCE3ED;
    border-radius: 8px;
}

.service-edit-card .form-control:focus,
.service-edit-card .form-select:focus {
    border-color: #2457D6;
    box-shadow: 0 0 0 0.2rem rgba(36, 87, 214, 0.10);
}

.current-service-image {
    width: 180px;
    height: 130px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #E8EDF5;
}
</style>

<section class="customer-dashboard py-5">

    <div class="container">

        <!-- PAGE HEADING -->
        <div class="dashboard-welcome mb-4">

            <div>
                <span class="dashboard-eyebrow">
                    <i class="bi bi-pencil-square"></i>
                    BUSINESS MANAGEMENT
                </span>

                <h1>Edit Service</h1>

                <p>
                    Update your service information, category and pricing.
                </p>
            </div>

            <a href="<?= APP_URL ?>/provider/services"
               class="btn btn-outline-primary">

                <i class="bi bi-arrow-left me-2"></i>
                Back to Services

            </a>

        </div>


        <!-- EDIT FORM CARD -->
        <div class="dashboard-card service-edit-card p-4">

            <!-- ERROR MESSAGE -->
            <?php if (!empty($serviceError)): ?>

                <div class="alert alert-danger alert-dismissible fade show"
                     role="alert">

                    <i class="bi bi-exclamation-circle me-2"></i>

                    <?= htmlspecialchars($serviceError, ENT_QUOTES, 'UTF-8') ?>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>

            <?php endif; ?>


            <form action="<?= APP_URL ?>/provider/services/update"
                  method="POST"
                  enctype="multipart/form-data">

                <!-- CSRF TOKEN -->
                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <!-- SERVICE ID -->
                <input type="hidden"
                       name="service_id"
                       value="<?= $serviceId ?>">


                <!-- SERVICE TITLE -->
                <div class="mb-4">

                    <label class="form-label">
                        Service Title
                    </label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           maxlength="180"
                           placeholder="Enter service title"
                           value="<?= htmlspecialchars($service['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           required>

                </div>


                <!-- MAIN CATEGORY -->
                <div class="mb-4">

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
                                <?= (int) $category['id'] === $currentMainCategoryId ? 'selected' : '' ?>
                            >

                                <?= htmlspecialchars(
                                    $category['name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- SUBCATEGORY -->
                <div class="mb-4">

                    <label class="form-label">
                        Subcategory
                    </label>

                    <select name="category_id"
                            id="subCategory"
                            class="form-select"
                            required
                            disabled>

                        <option value="">
                            Loading subcategories...
                        </option>

                    </select>

                    <small class="text-muted">
                        Select a subcategory belonging to the selected main category.
                    </small>

                </div>


                <!-- DESCRIPTION -->
                <div class="mb-4">

                    <label class="form-label">
                        Service Description
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="5"
                              placeholder="Describe the service you provide"
                              required><?= htmlspecialchars($service['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                </div>


                <!-- PRICE TYPE -->
                <div class="mb-4">

                    <label class="form-label">
                        Price Type
                    </label>

                    <select name="price_type"
                            id="priceType"
                            class="form-select"
                            required>

                        <option value="fixed"
                            <?= $currentPriceType === 'fixed' ? 'selected' : '' ?>>
                            Fixed Price
                        </option>

                        <option value="starting_from"
                            <?= $currentPriceType === 'starting_from' ? 'selected' : '' ?>>
                            Starting From
                        </option>

                        <option value="hourly"
                            <?= $currentPriceType === 'hourly' ? 'selected' : '' ?>>
                            Hourly
                        </option>

                        <option value="negotiable"
                            <?= $currentPriceType === 'negotiable' ? 'selected' : '' ?>>
                            Negotiable
                        </option>

                    </select>

                </div>


                <!-- PRICE -->
                <div class="mb-4" id="priceField">

                    <label class="form-label">
                        Price (₹)
                    </label>

                    <input type="number"
                           name="price"
                           id="servicePrice"
                           class="form-control"
                           min="0"
                           max="99999999.99"
                           step="0.01"
                           value="<?= htmlspecialchars((string) ($service['price'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>">

                </div>


                <!-- CURRENT IMAGE -->
                <?php if (!empty($service['service_image'])): ?>

                    <div class="mb-4">

                        <label class="form-label">
                            Current Service Image
                        </label>

                        <div>
                            <img
                                src="<?= APP_URL . '/' . htmlspecialchars(ltrim($service['service_image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                                alt="Current service image"
                                class="current-service-image"
                            >
                        </div>

                    </div>

                <?php endif; ?>


                <!-- NEW IMAGE -->
                <div class="mb-4">

                    <label class="form-label">
                        Change Service Image
                    </label>

                    <input type="file"
                           name="service_image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        JPG, PNG or WEBP. Maximum size: 3 MB.
                        Leave empty to keep the current image.
                    </small>

                </div>


                <hr class="my-4">


                <!-- FORM BUTTONS -->
                <div class="d-flex flex-wrap gap-2">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-check-circle me-2"></i>
                        Save Changes

                    </button>

                    <a href="<?= APP_URL ?>/provider/services"
                       class="btn btn-outline-secondary">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</section>


<!-- CATEGORY AND PRICE JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const mainCategory = document.getElementById('mainCategory');
    const subCategory = document.getElementById('subCategory');

    const priceType = document.getElementById('priceType');
    const priceField = document.getElementById('priceField');
    const servicePrice = document.getElementById('servicePrice');

    // Existing service subcategory ID
    const currentSubcategoryId = "<?= $currentSubcategoryId ?>";


    // LOAD SUBCATEGORIES
    function loadSubcategories(parentId, selectedId = '') {

        subCategory.innerHTML =
            '<option value="">Loading subcategories...</option>';

        subCategory.disabled = true;

        if (!parentId) {

            subCategory.innerHTML =
                '<option value="">Select Subcategory</option>';

            subCategory.disabled = false;

            return;
        }

        const url =
            '<?= APP_URL ?>/dashboard/provider-subcategories?parent_id='
            + encodeURIComponent(parentId);

        fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        })

        .then(function (response) {

            return response.json();

        })

        .then(function (data) {

            // Check controller response
            if (!data.success) {

                throw new Error(
                    data.message || 'Unable to load subcategories.'
                );

            }

            // Controller returns data.subcategories
            const subcategories = data.subcategories || [];

            subCategory.innerHTML =
                '<option value="">Select Subcategory</option>';

            subcategories.forEach(function (item) {

                const option = document.createElement('option');

                option.value = item.id;
                option.textContent = item.name;

                // Select existing subcategory
                if (String(item.id) === String(selectedId)) {

                    option.selected = true;

                }

                subCategory.appendChild(option);

            });


            if (subcategories.length === 0) {

                subCategory.innerHTML =
                    '<option value="">No subcategories available</option>';

            }

            subCategory.disabled = false;

        })

        .catch(function (error) {

            console.error('Subcategory loading error:', error);

            subCategory.innerHTML =
                '<option value="">Unable to load subcategories</option>';

            subCategory.disabled = false;

        });

    }


    // LOAD EXISTING SUBCATEGORY WHEN EDIT PAGE OPENS
    loadSubcategories(
        mainCategory.value,
        currentSubcategoryId
    );


    // LOAD SUBCATEGORIES WHEN MAIN CATEGORY CHANGES
    mainCategory.addEventListener('change', function () {

        loadSubcategories(this.value);

    });


    // PRICE TYPE HANDLING
    function updatePriceField() {

        const isNegotiable = priceType.value === 'negotiable';

        priceField.style.display = isNegotiable ? 'none' : 'block';

        servicePrice.required = !isNegotiable;

    }

    priceType.addEventListener('change', updatePriceField);

    updatePriceField();

});
</script>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
