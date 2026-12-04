
<?php
$activePage = 'services';
$pageTitle = 'Add New Service';

require APP_ROOT . '/app/views/provider/layouts/header.php';

$csrfToken = $csrfToken ?? '';

$escape = function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>

<div class="provider-page provider-service-form-page">

    <div class="provider-page-heading">

        <div>
            <span class="provider-eyebrow">
                <i class="bi bi-briefcase"></i>
                SERVICE MANAGEMENT
            </span>

            <h1>Create New Service</h1>

            <p>
                Add a service to your Servora business and make it available to customers.
            </p>
        </div>

        <a href="<?= APP_URL ?>/provider/services"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>
            Back to My Services

        </a>

    </div>

    <?php if (!empty($_SESSION['service_error'])): ?>
        <div class="alert alert-danger">
            <?= $escape($_SESSION['service_error']) ?>
        </div>
        <?php unset($_SESSION['service_error']); ?>
    <?php endif; ?>

    <div class="provider-panel-card">

        <div class="provider-panel-heading">

            <div>
                <span class="provider-section-label">
                    SERVICE INFORMATION
                </span>

                <h2>Tell customers about your service</h2>

                <p>
                    Complete the details below to create your service listing.
                </p>
            </div>

            <div class="provider-panel-icon">
                <i class="bi bi-tools"></i>
            </div>

        </div>

        <form action="<?= APP_URL ?>/provider/services/store"
              method="POST"
              enctype="multipart/form-data"
              id="createServiceForm">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $escape($csrfToken) ?>">

            <div class="row g-4">

                <div class="col-12">

                    <label for="title" class="form-label">
                        Service Title
                    </label>

                    <input type="text"
                           class="form-control"
                           id="title"
                           name="title"
                           placeholder="Example: Professional Home Electrical Repair"
                           maxlength="180"
                           required>

                    <small class="provider-field-help">
                        Use a clear title that explains the service you provide.
                    </small>

                </div>

                <div class="col-md-6">

                    <label for="mainCategory" class="form-label">
                        Main Category
                    </label>

                    <select class="form-select"
                            id="mainCategory"
                            name="main_category_id"
                            required>

                        <option value="">Select Main Category</option>

                        <?php foreach ($categories as $category): ?>

                            <option value="<?= (int) $category['id'] ?>">
                                <?= $escape($category['name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-md-6">

                    <label for="subcategory" class="form-label">
                        Subcategory
                    </label>

                    <select class="form-select"
                            id="subcategory"
                            name="category_id"
                            required
                            disabled>

                        <option value="">
                            Select Main Category First
                        </option>

                    </select>

                    <small class="provider-field-help" id="subcategoryHelp">
                        Select a main category first.
                    </small>

                </div>

                <div class="col-12">

                    <label for="description" class="form-label">
                        Service Description
                    </label>

                    <textarea class="form-control"
                              id="description"
                              name="description"
                              rows="5"
                              placeholder="Describe your service, experience, and what customers can expect..."
                              required></textarea>

                </div>

                <div class="col-md-6">

                    <label for="price" class="form-label">
                        Price (₹)
                    </label>

                    <input type="number"
                           class="form-control"
                           id="price"
                           name="price"
                           min="0"
                           max="99999999.99"
                           step="0.01"
                           placeholder="Enter service price"
                           required>

                </div>

                <div class="col-md-6">

                    <label for="price_type" class="form-label">
                        Price Type
                    </label>

                    <select class="form-select"
                            id="price_type"
                            name="price_type"
                            required>

                        <option value="fixed">Fixed Price</option>
                        <option value="starting_from">Starting From</option>
                        <option value="hourly">Hourly</option>
                        <option value="negotiable">Negotiable</option>

                    </select>

                </div>

                <div class="col-12">

                    <label for="serviceImage" class="form-label">
                        Service Image
                    </label>

                    <input type="file"
                           class="form-control"
                           id="serviceImage"
                           name="service_image"
                           accept="image/jpeg,image/png,image/webp">

                    <small class="provider-field-help">
                        JPG, PNG, or WEBP. Maximum file size: 3 MB.
                    </small>

                    <div class="provider-image-preview"
                         id="imagePreviewContainer"
                         hidden>

                        <img id="imagePreview"
                             src=""
                             alt="Service image preview">

                    </div>

                </div>

                <div class="col-12">

                    <div class="provider-form-actions">

                        <a href="<?= APP_URL ?>/provider/services"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-primary"
                                id="createServiceButton">

                            <i class="bi bi-plus-lg me-2"></i>
                            Create Service

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const mainCategory = document.getElementById('mainCategory');
    const subcategory = document.getElementById('subcategory');
    const subcategoryHelp = document.getElementById('subcategoryHelp');

    let activeRequest = null;

    mainCategory.addEventListener('change', async function () {

        const parentId = this.value;

        subcategory.innerHTML = '';
        subcategory.disabled = true;

        if (activeRequest) {
            activeRequest.abort();
            activeRequest = null;
        }

        if (!parentId) {
            subcategory.innerHTML =
                '<option value="">Select Main Category First</option>';

            subcategoryHelp.textContent =
                'Select a main category first.';

            return;
        }

        subcategory.innerHTML =
            '<option value="">Loading subcategories...</option>';

        subcategoryHelp.textContent =
            'Please wait while we load the subcategories.';

        activeRequest = new AbortController();

        try {

            const response = await fetch(
                '<?= APP_URL ?>/provider/subcategories?parent_id=' +
                encodeURIComponent(parentId),
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: activeRequest.signal
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success ||
                !Array.isArray(data.subcategories)) {

                throw new Error(
                    data.message || 'Unable to load subcategories.'
                );
            }

            subcategory.innerHTML = '';

            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = 'Select Subcategory';

            subcategory.appendChild(defaultOption);

            data.subcategories.forEach(function (item) {

                const option = document.createElement('option');

                option.value = item.id;
                option.textContent = item.name;

                subcategory.appendChild(option);

            });

            if (data.subcategories.length > 0) {

                subcategory.disabled = false;

                subcategoryHelp.textContent =
                    'Choose the subcategory for this service.';

            } else {

                subcategory.disabled = true;

                subcategory.innerHTML =
                    '<option value="">No subcategories available</option>';

                subcategoryHelp.textContent =
                    'There are no active subcategories under this category.';

            }

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error('Subcategory loading error:', error);

            subcategory.innerHTML =
                '<option value="">Unable to load subcategories</option>';

            subcategory.disabled = true;

            subcategoryHelp.textContent =
                error.message || 'Please try selecting the category again.';

        } finally {
            activeRequest = null;
        }

    });


    // Service image preview
    const serviceImage = document.getElementById('serviceImage');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewContainer =
        document.getElementById('imagePreviewContainer');

    let previousImageUrl = null;

    serviceImage.addEventListener('change', function () {

        const file = this.files[0];

        if (previousImageUrl) {
            URL.revokeObjectURL(previousImageUrl);
            previousImageUrl = null;
        }

        if (!file) {
            imagePreview.src = '';
            imagePreviewContainer.hidden = true;
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, PNG, or WEBP image.');
            this.value = '';
            imagePreviewContainer.hidden = true;
            return;
        }

        if (file.size > 3 * 1024 * 1024) {
            alert('Image size must not exceed 3 MB.');
            this.value = '';
            imagePreviewContainer.hidden = true;
            return;
        }

        previousImageUrl = URL.createObjectURL(file);

        imagePreview.src = previousImageUrl;
        imagePreviewContainer.hidden = false;

    });

});
</script>

<?php require APP_ROOT . '/app/views/provider/layouts/footer.php'; ?>
