
<?php

require APP_ROOT . '/app/views/provider/layouts/header.php';

$escape = function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$selectedMainCategoryId = $provider['category_id'] ?? '';
?>

<div class="provider-page provider-profile-page">

    <div class="provider-page-heading">
        <div>
            <span class="provider-eyebrow">
                <i class="bi bi-shop"></i>
                BUSINESS SETTINGS
            </span>

            <h1>Edit Business Profile</h1>

            <p>
                Keep your business information accurate and up to date.
            </p>
        </div>

        <span class="provider-profile-status">
            <span></span>
            Provider Active
        </span>
    </div>

    <?php if (!empty($profileMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            <?= $escape($profileMessage) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($profileError)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= $escape($profileError) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- BUSINESS PROFILE PHOTO -->
    <div class="provider-panel-card provider-business-photo-card mb-4">
        <div class="d-flex flex-wrap align-items-center gap-4">

            <div class="provider-business-photo-large">
                <?php if (!empty($provider['business_image'])): ?>
                    <img
                        src="<?= $escape(APP_URL . '/' . ltrim($provider['business_image'], '/')) ?>"
                        alt="Business profile photo"
                        id="businessProfilePhotoPreview"
                    >
                <?php else: ?>
                    <span>
                        <?= $escape(strtoupper(substr(trim($provider['business_name'] ?? 'B'), 0, 1))) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="flex-grow-1">
                <span class="provider-section-label">BUSINESS BRANDING</span>

                <h2 class="h5 mb-2">Business Profile Photo</h2>

                <p class="text-muted mb-3">
                    Add a clear photo or logo so customers can recognize your business.
                </p>

                <form method="POST"
                      action="<?= APP_URL ?>/provider/profile/photo/upload"
                      enctype="multipart/form-data"
                      class="d-flex flex-wrap align-items-center gap-2">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= $escape($csrfToken) ?>">

                    <input type="file"
                           name="business_image"
                           id="businessProfilePhotoInput"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp"
                           required
                           style="max-width: 320px;">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cloud-arrow-up me-2"></i>
                        <?= !empty($provider['business_image']) ? 'Update Photo' : 'Upload Photo' ?>
                    </button>
                </form>

                <small class="text-muted d-block mt-2">
                    JPG, PNG or WebP. Maximum file size: 2 MB.
                </small>

                <?php if (!empty($provider['business_image'])): ?>
                    <form method="POST"
                          action="<?= APP_URL ?>/provider/profile/photo/delete"
                          class="mt-3"
                          onsubmit="return confirm('Are you sure you want to delete your business profile photo?');">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= $escape($csrfToken) ?>">

                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash me-2"></i>
                            Delete Photo
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">

        <div class="col-xl-8">

            <div class="provider-panel-card">

                <div class="provider-panel-heading">
                    <div>
                        <span class="provider-section-label">
                            BUSINESS INFORMATION
                        </span>

                        <h2>Business details</h2>

                        <p>
                            Update the information customers see about your business.
                        </p>
                    </div>

                    <div class="provider-panel-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                </div>

                <form method="POST"
                      action="<?= APP_URL ?>/provider/profile/update">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= $escape($csrfToken) ?>">

                    <div class="row g-4">

                        <div class="col-12">
                            <label for="businessName" class="form-label">
                                Business Name
                            </label>

                            <input type="text"
                                   id="businessName"
                                   name="business_name"
                                   class="form-control"
                                   value="<?= $escape($provider['business_name'] ?? '') ?>"
                                   maxlength="150"
                                   placeholder="Enter your business name"
                                   required>
                        </div>

                        <div class="col-12">
                            <label for="mainCategory" class="form-label">
                                Main Business Category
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
                                        <?= (string) $selectedMainCategoryId === (string) $category['id'] ? 'selected' : '' ?>>
                                        <?= $escape($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>

                            <small class="provider-field-help">
                                Select the main category that best describes your business.
                                Individual services can have their own subcategories.
                            </small>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">
                                Business Description
                            </label>

                            <textarea id="description"
                                      name="description"
                                      class="form-control"
                                      rows="5"
                                      minlength="30"
                                      maxlength="2000"
                                      placeholder="Describe your business and the services you provide..."
                                      required><?= $escape($provider['description'] ?? '') ?></textarea>

                            <small class="provider-field-help">
                                Write at least 30 characters about your business.
                            </small>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">
                                Business Address
                            </label>

                            <textarea id="address"
                                      name="address"
                                      class="form-control"
                                      rows="3"
                                      maxlength="255"
                                      placeholder="Enter your full business address"
                                      required><?= $escape($provider['address'] ?? '') ?></textarea>
                        </div>

                        <div class="col-md-4">
                            <label for="city" class="form-label">
                                City
                            </label>

                            <input type="text"
                                   id="city"
                                   name="city"
                                   class="form-control"
                                   maxlength="100"
                                   value="<?= $escape($provider['city'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label for="state" class="form-label">
                                State
                            </label>

                            <input type="text"
                                   id="state"
                                   name="state"
                                   class="form-control"
                                   maxlength="100"
                                   value="<?= $escape($provider['state'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label for="pincode" class="form-label">
                                Pincode
                            </label>

                            <input type="text"
                                   id="pincode"
                                   name="pincode"
                                   class="form-control"
                                   maxlength="6"
                                   pattern="[0-9]{6}"
                                   inputmode="numeric"
                                   value="<?= $escape($provider['pincode'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="col-12">
                            <div class="provider-form-actions">

                                <a href="<?= APP_URL ?>/provider/dashboard"
                                   class="btn btn-outline-secondary">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Save Changes
                                </button>

                            </div>
                        </div>

                    </div>
                </form>

            </div>
        </div>

        <div class="col-xl-4">

            <div class="provider-profile-info-card">

                <div class="provider-info-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <h3>Keep your profile updated</h3>

                <p>
                    Accurate business information helps customers understand
                    your services, find your business, and contact you with confidence.
                </p>

                <div class="provider-info-divider"></div>

                <div class="provider-info-tip">
                    <i class="bi bi-lightbulb"></i>

                    <span>
                        Use a clear business name and a detailed description
                        to help customers understand what you offer.
                    </span>
                </div>

                <a href="<?= APP_URL ?>/provider/dashboard"
                   class="provider-text-link">
                    Back to Provider Dashboard
                    <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>
        </div>
    </div>

    <div class="provider-danger-card">

        <div class="provider-danger-content">

            <div class="provider-danger-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <div>
                <span class="provider-section-label">
                    ACCOUNT SETTINGS
                </span>

                <h2>Deactivate Provider Profile</h2>

                <p>
                    Deactivating your provider profile will stop your provider
                    business from being used. Your account and existing booking
                    history will remain.
                </p>
            </div>
        </div>

        <button type="button"
                class="btn btn-outline-danger"
                data-bs-toggle="modal"
                data-bs-target="#deactivateProviderModal">

            <i class="bi bi-person-x me-2"></i>
            Deactivate Provider Profile
        </button>
    </div>

</div>

<div class="modal fade"
     id="deactivateProviderModal"
     tabindex="-1"
     aria-labelledby="deactivateProviderTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="deactivateProviderTitle">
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
                    You will no longer be able to manage your provider business.
                    Your existing booking history will remain.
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

                    <button type="submit" class="btn btn-danger">
                        Yes, Deactivate
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

<?php require APP_ROOT . '/app/views/provider/layouts/footer.php'; ?>
