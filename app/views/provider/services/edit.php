
<?php
$serviceId = (int) ($service['id'] ?? 0);
$currentMainCategoryId = (int) ($service['main_category_id'] ?? 0);
$currentSubcategoryId = (int) ($service['category_id'] ?? 0);
$currentPriceType = $service['price_type'] ?? 'fixed';

// Find the existing category names.
// The controller should supply the joined category names.
$mainCategoryName = $service['main_category_name']
    ?? $service['main_category']
    ?? 'Main category';

$subcategoryName = $service['subcategory_name']
    ?? $service['category_name']
    ?? 'Subcategory';

require APP_ROOT . '/app/views/provider/layouts/header.php';
?>

<style>
/* =====================================================
   SERVORA - EDIT SERVICE PAGE
===================================================== */

.provider-edit-page {
    color: #0E1A30;
    padding: 28px 0 45px;
}

.provider-edit-container {
    width: 100%;
    max-width: 1120px;
    margin: 0 auto;
}

.provider-edit-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    margin-bottom: 25px;
}

.provider-edit-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #D21216;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 9px;
}

.provider-edit-heading h1 {
    color: #0E1A30;
    font-size: 30px;
    font-weight: 800;
    margin: 0 0 8px;
}

.provider-edit-heading p {
    color: #7B8491;
    font-size: 13px;
    margin: 0;
}

.provider-edit-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    border: 1px solid #E5B8B5;
    border-radius: 9px;
    color: #D21216;
    background: #FFFFFF;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: .2s ease;
}

.provider-edit-back:hover {
    color: #FFFFFF;
    background: #D21216;
    border-color: #D21216;
}

.provider-edit-wrapper {
    background: #FFFFFF;
    border: 1px solid #E9E5DF;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(14, 26, 48, .045);
}

.provider-edit-top {
    padding: 22px 28px;
    background: linear-gradient(110deg, #0E1A30, #192B49);
    display: flex;
    align-items: center;
    gap: 16px;
}

.provider-edit-top-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    color: #FFFFFF;
    background: #D21216;
    border-radius: 13px;
    font-size: 21px;
}

.provider-edit-top h3 {
    color: #FFFFFF;
    font-size: 17px;
    font-weight: 750;
    margin: 0 0 5px;
}

.provider-edit-top p {
    color: rgba(255,255,255,.68);
    font-size: 11px;
    margin: 0;
}

.provider-edit-form {
    padding: 28px;
}

.provider-edit-section {
    margin-bottom: 28px;
}

.provider-edit-section:last-of-type {
    margin-bottom: 0;
}

.provider-edit-section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.provider-edit-section-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    color: #D21216;
    background: #FCE9E8;
    border-radius: 10px;
    font-size: 17px;
}

.provider-edit-section-heading h4 {
    color: #0E1A30;
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 4px;
}

.provider-edit-section-heading p {
    color: #89919D;
    font-size: 11px;
    margin: 0;
}

.provider-edit-divider {
    border: 0;
    border-top: 1px solid #EEEAE5;
    margin: 25px 0;
    opacity: 1;
}

.provider-edit-form .form-label {
    display: block;
    color: #26344A;
    font-size: 12px;
    font-weight: 750;
    margin-bottom: 8px;
}

.provider-edit-form .required-mark {
    color: #D21216;
}

.provider-edit-form .form-control,
.provider-edit-form .form-select {
    width: 100%;
    min-height: 46px;
    padding: 11px 13px;
    color: #26344A;
    background-color: #FFFFFF;
    border: 1px solid #E1E4E8;
    border-radius: 9px;
    font-size: 12px;
    box-shadow: none;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.provider-edit-form textarea.form-control {
    min-height: 135px;
    resize: vertical;
    line-height: 1.7;
}

.provider-edit-form .form-control:focus,
.provider-edit-form .form-select:focus {
    border-color: #D21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .09);
}

.provider-edit-form .form-control::placeholder {
    color: #A5ACB7;
}

.provider-edit-help {
    display: block;
    color: #8A929F;
    font-size: 10px;
    line-height: 1.6;
    margin-top: 7px;
}

/* Existing categories - read only */

.provider-category-display {
    height: 100%;
    padding: 17px;
    background: #FAF9F7;
    border: 1px solid #EEEAE5;
    border-radius: 12px;
}

.provider-category-display .form-label {
    margin-bottom: 9px;
}

.provider-category-value {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 46px;
    padding: 11px 13px;
    color: #26344A;
    background: #FFFFFF;
    border: 1px solid #E1E4E8;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
}

.provider-category-value i {
    color: #D21216;
    font-size: 15px;
}

.provider-category-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-top: 15px;
    padding: 11px 13px;
    color: #687487;
    background: #F4F2EE;
    border-radius: 9px;
    font-size: 10px;
    line-height: 1.6;
}

.provider-category-note i {
    color: #D21216;
    font-size: 14px;
    flex-shrink: 0;
    margin-top: 1px;
}

/* Price section */

.provider-price-box {
    padding: 17px;
    background: #FAF9F7;
    border: 1px solid #EEEAE5;
    border-radius: 12px;
}

.provider-price-box .form-label {
    margin-bottom: 9px;
}

.provider-price-indicator {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #697586;
    font-size: 11px;
    margin-top: 12px;
}

.provider-price-indicator i {
    color: #D21216;
    font-size: 15px;
}

/* Image section */

.provider-current-image-box {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 15px;
    background: #FAF9F7;
    border: 1px solid #EEEAE5;
    border-radius: 12px;
    margin-bottom: 17px;
}

.provider-current-image {
    width: 155px;
    height: 115px;
    flex-shrink: 0;
    object-fit: cover;
    border-radius: 9px;
    border: 1px solid #E7E2DC;
    background: #FFFFFF;
}

.provider-current-image-info h5 {
    color: #0E1A30;
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 6px;
}

.provider-current-image-info p {
    color: #89919D;
    font-size: 11px;
    line-height: 1.6;
    margin: 0;
}

.provider-image-upload {
    padding: 19px;
    background: #FFFFFF;
    border: 1px dashed #D9C9C5;
    border-radius: 12px;
}

.provider-image-upload .form-control {
    background: #FAF9F7;
}

.provider-edit-form .alert {
    border-radius: 10px;
    font-size: 12px;
}

/* Footer actions */

.provider-edit-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    padding-top: 23px;
    margin-top: 28px;
    border-top: 1px solid #EEEAE5;
}

.provider-edit-actions-note {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #8A929F;
    font-size: 10px;
}

.provider-edit-actions-note i {
    color: #247647;
    font-size: 14px;
}

.provider-edit-buttons {
    display: flex;
    gap: 10px;
}

.provider-edit-buttons .btn {
    min-height: 42px;
    padding: 10px 19px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 750;
}

.provider-edit-buttons .btn-save {
    color: #FFFFFF;
    background: #D21216;
    border: 1px solid #D21216;
}

.provider-edit-buttons .btn-save:hover {
    color: #FFFFFF;
    background: #AD1014;
    border-color: #AD1014;
}

.provider-edit-buttons .btn-cancel {
    color: #536174;
    background: #FFFFFF;
    border: 1px solid #DDE1E6;
}

.provider-edit-buttons .btn-cancel:hover {
    color: #0E1A30;
    background: #F4F2EE;
}

/* Responsive */

@media (max-width: 768px) {
    .provider-edit-container {
        padding: 0 15px;
    }

    .provider-edit-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .provider-edit-heading h1 {
        font-size: 25px;
    }

    .provider-edit-form {
        padding: 20px;
    }

    .provider-edit-top {
        padding: 18px 20px;
    }

    .provider-current-image-box {
        align-items: flex-start;
        flex-direction: column;
    }

    .provider-current-image {
        width: 100%;
        height: 190px;
    }
}

@media (max-width: 480px) {
    .provider-edit-actions {
        align-items: stretch;
        flex-direction: column;
    }

    .provider-edit-buttons {
        width: 100%;
    }

    .provider-edit-buttons .btn {
        flex: 1;
    }
}
</style>

<section class="provider-edit-page">

    <div class="provider-edit-container">

        <!-- PAGE HEADING -->
        <div class="provider-edit-heading">
            <div>
                <span class="provider-edit-eyebrow">
                    <i class="bi bi-shop"></i>
                    BUSINESS MANAGEMENT
                </span>

                <h1>Edit Service</h1>

                <p>
                    Update your service details, pricing and image.
                </p>
            </div>

            <a href="<?= APP_URL ?>/provider/services"
               class="provider-edit-back">
                <i class="bi bi-arrow-left"></i>
                Back to Services
            </a>
        </div>

        <!-- MAIN FORM WRAPPER -->
        <div class="provider-edit-wrapper">

            <div class="provider-edit-top">
                <div class="provider-edit-top-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>

                <div>
                    <h3>Update Your Service</h3>
                    <p>
                        Make changes to your service listing and save them.
                    </p>
                </div>
            </div>

            <form
                action="<?= APP_URL ?>/provider/services/update"
                method="POST"
                enctype="multipart/form-data"
                class="provider-edit-form"
            >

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

                <!-- CSRF TOKEN -->
                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <!-- SERVICE ID -->
                <input type="hidden"
                       name="service_id"
                       value="<?= $serviceId ?>">

                <!-- KEEP EXISTING CATEGORY IDS -->
                <input type="hidden"
                       name="main_category_id"
                       value="<?= $currentMainCategoryId ?>">

                <input type="hidden"
                       name="category_id"
                       value="<?= $currentSubcategoryId ?>">

                <!-- ==================================
                     SECTION 1: SERVICE INFORMATION
                =================================== -->

                <div class="provider-edit-section">

                    <div class="provider-edit-section-heading">
                        <div class="provider-edit-section-icon">
                            <i class="bi bi-card-text"></i>
                        </div>

                        <div>
                            <h4>Service Information</h4>
                            <p>Enter the basic details of your service.</p>
                        </div>
                    </div>

                    <div class="row g-3">

                        <!-- TITLE -->
                        <div class="col-12">
                            <label class="form-label">
                                Service Title <span class="required-mark">*</span>
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                maxlength="180"
                                placeholder="e.g. Professional Home Electrical Repair"
                                value="<?= htmlspecialchars($service['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >

                            <small class="provider-edit-help">
                                Choose a clear title that tells customers what you offer.
                            </small>
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="col-12">
                            <label class="form-label">
                                Service Description <span class="required-mark">*</span>
                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="5"
                                placeholder="Describe your service, what is included, your experience and what customers can expect..."
                                required
                            ><?= htmlspecialchars($service['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                            <small class="provider-edit-help">
                                Provide useful details so customers understand your service.
                            </small>
                        </div>

                    </div>
                </div>

                <hr class="provider-edit-divider">

                <!-- ==================================
                     SECTION 2: EXISTING CATEGORY
                     AND PRICING
                =================================== -->

                <div class="provider-edit-section">

                    <div class="provider-edit-section-heading">
                        <div class="provider-edit-section-icon">
                            <i class="bi bi-tags"></i>
                        </div>

                        <div>
                            <h4>Service Category & Pricing</h4>
                            <p>
                                Your selected categories are displayed below.
                                You can update your pricing.
                            </p>
                        </div>
                    </div>

                    <div class="row g-3">

                        <!-- EXISTING MAIN CATEGORY -->
                        <div class="col-md-6">
                            <div class="provider-category-display">

                                <label class="form-label">
                                    Main Category
                                </label>

                                <div class="provider-category-value">
                                    <i class="bi bi-grid"></i>

                                    <?= htmlspecialchars($mainCategoryName, ENT_QUOTES, 'UTF-8') ?>
                                </div>

                            </div>
                        </div>

                        <!-- EXISTING SUBCATEGORY -->
                        <div class="col-md-6">
                            <div class="provider-category-display">

                                <label class="form-label">
                                    Subcategory
                                </label>

                                <div class="provider-category-value">
                                    <i class="bi bi-tag"></i>

                                    <?= htmlspecialchars($subcategoryName, ENT_QUOTES, 'UTF-8') ?>
                                </div>

                            </div>
                        </div>

                        <!-- CATEGORY INFORMATION -->
                        <div class="col-12">
                            <div class="provider-category-note">
                                <i class="bi bi-info-circle"></i>

                                <span>
                                    These categories were selected when you created
                                    this service. They will remain unchanged when
                                    you save your edits.
                                </span>
                            </div>
                        </div>

                        <!-- PRICE TYPE -->
                        <div class="col-md-6">

                            <div class="provider-price-box h-100">

                                <label class="form-label">
                                    Price Type <span class="required-mark">*</span>
                                </label>

                                <select
                                    name="price_type"
                                    id="priceType"
                                    class="form-select"
                                    required
                                >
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

                                <div class="provider-price-indicator">
                                    <i class="bi bi-info-circle"></i>
                                    Choose how customers will be charged.
                                </div>

                            </div>
                        </div>

                        <!-- PRICE -->
                        <div class="col-md-6" id="priceField">

                            <div class="provider-price-box h-100">

                                <label class="form-label">
                                    Service Price (₹)
                                    <span class="required-mark"
                                          id="priceRequiredMark">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="price"
                                    id="servicePrice"
                                    class="form-control"
                                    min="0"
                                    max="99999999.99"
                                    step="0.01"
                                    value="<?= htmlspecialchars((string) ($service['price'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>"
                                >

                                <div class="provider-price-indicator">
                                    <i class="bi bi-currency-rupee"></i>
                                    Enter the amount you charge for this service.
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                <hr class="provider-edit-divider">

                <!-- ==================================
                     SECTION 3: SERVICE IMAGE
                =================================== -->

                <div class="provider-edit-section">

                    <div class="provider-edit-section-heading">
                        <div class="provider-edit-section-icon">
                            <i class="bi bi-image"></i>
                        </div>

                        <div>
                            <h4>Service Image</h4>
                            <p>Use a clear image that represents your service.</p>
                        </div>
                    </div>

                    <!-- CURRENT IMAGE -->
                    <?php if (!empty($service['service_image'])): ?>

                        <div class="provider-current-image-box">

                            <img
                                src="<?= APP_URL . '/' . htmlspecialchars(ltrim($service['service_image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                                alt="Current service image"
                                class="provider-current-image"
                            >

                            <div class="provider-current-image-info">
                                <h5>
                                    <i class="bi bi-check-circle-fill me-1"
                                       style="color:#247647;"></i>
                                    Current Service Image
                                </h5>

                                <p>
                                    This image is currently displayed with your service.
                                    Upload a new image below if you want to replace it.
                                </p>
                            </div>

                        </div>

                    <?php else: ?>

                        <div class="provider-current-image-box">

                            <div class="provider-current-image d-flex align-items-center
                                        justify-content-center"
                                 style="background:#FCEDEA;color:#D21216;font-size:35px;">

                                <i class="bi bi-image"></i>
                            </div>

                            <div class="provider-current-image-info">
                                <h5>No Current Image</h5>

                                <p>
                                    You can upload an image to make your service listing
                                    more attractive to customers.
                                </p>
                            </div>

                        </div>

                    <?php endif; ?>

                    <!-- IMAGE UPLOAD -->
                    <div class="provider-image-upload">

                        <label class="form-label">
                            Upload New Service Image
                        </label>

                        <input
                            type="file"
                            name="service_image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="provider-edit-help">
                            Accepted formats: JPG, JPEG, PNG and WEBP.
                            Maximum file size: 3 MB. Leave empty to keep the current image.
                        </small>

                    </div>

                </div>

                <!-- FORM ACTIONS -->
                <div class="provider-edit-actions">

                    <div class="provider-edit-actions-note">
                        <i class="bi bi-shield-check"></i>
                        Your changes will be saved to your service listing.
                    </div>

                    <div class="provider-edit-buttons">

                        <a href="<?= APP_URL ?>/provider/services"
                           class="btn btn-cancel">
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-save">
                            <i class="bi bi-check-circle me-2"></i>
                            Save Changes
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const priceType = document.getElementById('priceType');
    const priceField = document.getElementById('priceField');
    const servicePrice = document.getElementById('servicePrice');
    const priceRequiredMark = document.getElementById('priceRequiredMark');

    // Show or hide price according to selected price type.
    function updatePriceField() {

        const isNegotiable = priceType.value === 'negotiable';

        priceField.style.display = isNegotiable ? 'none' : 'block';

        servicePrice.required = !isNegotiable;

        if (priceRequiredMark) {
            priceRequiredMark.style.display =
                isNegotiable ? 'none' : 'inline';
        }
    }

    priceType.addEventListener('change', updatePriceField);

    updatePriceField();

});
</script>

<?php require APP_ROOT . '/app/views/provider/layouts/footer.php'; ?>
