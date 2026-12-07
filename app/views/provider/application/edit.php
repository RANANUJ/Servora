<?php

/**
 * Provider Application Edit & Resubmission Page
 *
 * Providers can update their rejected application and submit it
 * again for admin review.
 *
 * Only the main service category is required.
 */

// Escape output safely.
if (!function_exists('applicationEscape')) {
    function applicationEscape($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

// Form values.
$oldInput = $oldInput ?? [];
$errors = $errors ?? [];
$categories = $categories ?? [];
$provider = $provider ?? [];

$businessName = $oldInput['business_name']
    ?? $provider['business_name']
    ?? '';

$description = $oldInput['description']
    ?? $provider['description']
    ?? '';

$address = $oldInput['address']
    ?? $provider['address']
    ?? '';

$city = $oldInput['city']
    ?? $provider['city']
    ?? '';

$state = $oldInput['state']
    ?? $provider['state']
    ?? '';

$pincode = $oldInput['pincode']
    ?? $provider['pincode']
    ?? '';

$resubmissionNote = $oldInput['resubmission_note'] ?? '';

$selectedMainCategoryId = (int) (
    $oldInput['main_category_id']
    ?? $provider['category_id']
    ?? 0
);

$rejectionReason = $provider['rejection_reason']
    ?? 'No rejection reason was provided.';

$csrfToken = $csrfToken ?? Csrf::token();
$locationSelection = $locationSelection ?? ['state_id' => 0, 'district_id' => 0, 'post_office_id' => 0];

require APP_ROOT . '/app/views/layouts/header.php';

?>

<style>
    :root {
        --servora-red: #D21216;
        --servora-navy: #0E1A30;
        --servora-coral: #EF988F;
        --servora-white: #FFFFFF;
        --servora-bg: #F4F2EE;
        --servora-border: #E7E3DD;
        --servora-muted: #737B89;
    }

    .application-page {
        background: var(--servora-bg);
        min-height: 85vh;
        padding: 55px 15px;
    }

    .application-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .application-card {
        background: var(--servora-white);
        border: 1px solid var(--servora-border);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(14, 26, 48, 0.07);
    }

    .application-header {
        background: var(--servora-navy);
        color: white;
        padding: 30px;
    }

    .application-header h2 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .application-header p {
        color: rgba(255,255,255,.75);
        margin: 0;
        font-size: 14px;
    }

    .application-body {
        padding: 35px;
    }

    .section-heading {
        color: var(--servora-navy);
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--servora-border);
    }

    .form-label {
        color: var(--servora-navy);
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        min-height: 47px;
        border: 1px solid var(--servora-border);
        border-radius: 9px;
        font-size: 14px;
        padding: 11px 13px;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--servora-red);
        box-shadow: 0 0 0 3px rgba(210, 18, 22, .09);
    }

    .rejection-box {
        background: #FFF2F1;
        border: 1px solid #F3C8C5;
        border-left: 4px solid var(--servora-red);
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 30px;
    }

    .rejection-box h6 {
        color: var(--servora-red);
        font-weight: 700;
        margin-bottom: 8px;
    }

    .rejection-box p {
        color: #5F3333;
        font-size: 14px;
        margin-bottom: 0;
        line-height: 1.6;
    }

    .resubmission-info {
        background: #FFF8EA;
        border: 1px solid #F2E2BD;
        border-radius: 10px;
        padding: 15px;
        color: #75551C;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .form-hint {
        color: var(--servora-muted);
        font-size: 12px;
        margin-top: 6px;
    }

    .required-star {
        color: var(--servora-red);
    }

    .btn-resubmit {
        background: var(--servora-red);
        border: 1px solid var(--servora-red);
        color: white;
        padding: 12px 25px;
        border-radius: 9px;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-resubmit:hover {
        background: #AE1014;
        border-color: #AE1014;
        color: white;
    }

    .btn-cancel {
        background: white;
        border: 1px solid var(--servora-border);
        color: var(--servora-navy);
        padding: 12px 22px;
        border-radius: 9px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: var(--servora-bg);
        color: var(--servora-navy);
    }

    .error-list {
        border-radius: 10px;
        font-size: 14px;
    }

    @media (max-width: 576px) {
        .application-page {
            padding: 25px 10px;
        }

        .application-header,
        .application-body {
            padding: 22px;
        }

        .application-header h2 {
            font-size: 21px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }
    }
</style>
        }

        .form-actions a,
        .form-actions button {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="application-page">

    <div class="application-container">

        <div class="application-card">

            <!-- PAGE HEADER -->
            <div class="application-header">

                <h2>
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit Provider Application
                </h2>

                <p>
                    Update your business information and resubmit your
                    application for admin review.
                </p>

            </div>

            <div class="application-body">

                <!-- REJECTION REASON -->
                <div class="rejection-box">

                    <h6>
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        Reason for Rejection
                    </h6>

                    <p>
                        <?= applicationEscape($rejectionReason) ?>
                    </p>

                </div>

                <!-- INFORMATION -->
                <div class="resubmission-info">

                    <i class="bi bi-info-circle-fill me-2"></i>

                    Please review the rejection reason carefully.
                    Correct the required information and provide a
                    detailed explanation of the changes you have made
                    before resubmitting your application.

                </div>

                <!-- VALIDATION ERRORS -->
                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger error-list">

                        <strong>
                            Please correct the following errors:
                        </strong>

                        <ul class="mb-0 mt-2">

                            <?php foreach ($errors as $error): ?>

                                <li>
                                    <?= applicationEscape($error) ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                <?php endif; ?>

                <!-- APPLICATION FORM -->
                <form
                    action="<?= APP_URL ?>/provider/application/resubmit"
                    method="POST"
                    id="providerApplicationEditForm"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= applicationEscape($csrfToken) ?>"
                    >

                    <!-- BUSINESS INFORMATION -->
                    <h5 class="section-heading">
                        <i class="bi bi-building me-2"></i>
                        Business Information
                    </h5>

                    <!-- BUSINESS NAME -->
                    <div class="mb-4">

                        <label for="business_name" class="form-label">
                            Business Name
                            <span class="required-star">*</span>
                        </label>

                        <input
                            type="text"
                            name="business_name"
                            id="business_name"
                            class="form-control"
                            maxlength="150"
                            value="<?= applicationEscape($businessName) ?>"
                            placeholder="Enter your business name"
                            required
                        >

                    </div>

                    <!-- MAIN CATEGORY ONLY -->
                    <div class="mb-4">

                        <label for="main_category_id" class="form-label">
                            Main Service Category
                            <span class="required-star">*</span>
                        </label>

                        <select
                            name="main_category_id"
                            id="main_category_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select Main Category
                            </option>

                            <?php foreach ($categories as $category): ?>

                                <option
                                    value="<?= (int) $category['id'] ?>"
                                    <?= $selectedMainCategoryId === (int) $category['id']
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= applicationEscape($category['name']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                        <div class="form-hint">
                            Select the main category that best describes
                            your business. You do not need to select a
                            subcategory.
                        </div>

                    </div>

                    <!-- BUSINESS DESCRIPTION -->
                    <div class="mb-4">

                        <label for="description" class="form-label">
                            Business Description
                            <span class="required-star">*</span>
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            class="form-control"
                            minlength="30"
                            maxlength="2000"
                            placeholder="Describe your business, experience and services..."
                            required
                        ><?= applicationEscape($description) ?></textarea>

                        <div class="form-hint">
                            Enter between 30 and 2000 characters.
                        </div>

                    </div>

                    <!-- LOCATION INFORMATION -->
                    <h5 class="section-heading mt-5">

                        <i class="bi bi-geo-alt me-2"></i>
                        Business Location

                    </h5>

                    <!-- ADDRESS -->
                    <div class="mb-4">

                        <label for="address" class="form-label">
                            Full Address
                            <span class="required-star">*</span>
                        </label>

                        <textarea
                            name="address"
                            id="address"
                            class="form-control"
                            placeholder="Enter your complete business address"
                            required
                        ><?= applicationEscape($address) ?></textarea>

                    </div>

                    <div class="mb-4 location-picker" id="providerLocationPicker"
                         data-state-id="<?= (int) $locationSelection['state_id'] ?>"
                         data-district-id="<?= (int) $locationSelection['district_id'] ?>"
                         data-post-office-id="<?= (int) $locationSelection['post_office_id'] ?>">

                        <div class="mb-4">
                            <label for="locationState" class="form-label">State <span class="required-star">*</span></label>
                            <input type="search" id="locationStateSearch" class="form-control mb-2" placeholder="Search state..." autocomplete="off">
                            <select name="state_id" id="locationState" class="form-select" required>
                                <option value="">Loading states...</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="locationDistrict" class="form-label">District <span class="required-star">*</span></label>
                            <input type="search" id="locationDistrictSearch" class="form-control mb-2" placeholder="Search district..." autocomplete="off" disabled>
                            <select name="district_id" id="locationDistrict" class="form-select" required disabled>
                                <option value="">Select a state first</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="locationPostOffice" class="form-label">City / Area / Post Office <span class="required-star">*</span></label>
                            <input type="search" id="locationPostOfficeSearch" class="form-control mb-2" placeholder="Search city, area or post office..." autocomplete="off" disabled>
                            <select name="post_office_id" id="locationPostOffice" class="form-select" required disabled>
                                <option value="">Select a district first</option>
                            </select>
                            <div class="form-hint">Choose the relevant post office or area. The matching PIN code will be filled automatically.</div>
                        </div>

                        <div class="mb-4">
                            <label for="locationPincode" class="form-label">PIN Code</label>
                            <input type="text" id="locationPincode" class="form-control" value="<?= applicationEscape($pincode) ?>" readonly placeholder="Auto-filled from selected area">
                        </div>
                                                <input type="hidden" name="city" id="locationCityValue" value="<?= applicationEscape($city) ?>">
                        <input type="hidden" name="state" id="locationStateValue" value="<?= applicationEscape($state) ?>">
                        <input type="hidden" name="pincode" id="locationPincodeValue" value="<?= applicationEscape($pincode) ?>">
                    </div>

                    <!-- RESUBMISSION EXPLANATION -->
                    <h5 class="section-heading mt-5">

                        <i class="bi bi-chat-left-text me-2"></i>
                        Resubmission Explanation

                    </h5>

                    <div class="mb-4">

                        <label for="resubmission_note" class="form-label">
                            Explain the Changes
                            <span class="required-star">*</span>
                        </label>

                        <textarea
                            name="resubmission_note"
                            id="resubmission_note"
                            class="form-control"
                            minlength="20"
                            maxlength="2000"
                            placeholder="Explain what you have corrected or updated in your application..."
                            required
                        ><?= applicationEscape($resubmissionNote) ?></textarea>

                        <div class="form-hint">
                            Enter at least 20 characters explaining
                            the changes made to your application.
                        </div>

                    </div>

                    <!-- FORM BUTTONS -->
                    <div class="d-flex justify-content-end gap-3 form-actions">

                        <a
                            href="<?= APP_URL ?>/provider/application/status"
                            class="btn-cancel"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="btn-resubmit"
                            id="resubmitButton"
                        >

                            <i class="bi bi-send me-2"></i>
                            Resubmit Application

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById(
        'providerApplicationEditForm'
    );

    const button = document.getElementById('resubmitButton');

    if (!form || !button) {
        return;
    }

    const picker = document.getElementById('providerLocationPicker');
    const stateSelect = document.getElementById('locationState');
    const districtSelect = document.getElementById('locationDistrict');
    const officeSelect = document.getElementById('locationPostOffice');
    const stateSearch = document.getElementById('locationStateSearch');
    const districtSearch = document.getElementById('locationDistrictSearch');
    const officeSearch = document.getElementById('locationPostOfficeSearch');
    const pinDisplay = document.getElementById('locationPincode');
    const cityValue = document.getElementById('locationCityValue');
    const stateValue = document.getElementById('locationStateValue');
    const pinValue = document.getElementById('locationPincodeValue');

    const initial = {
        state: picker.dataset.stateId,
        district: picker.dataset.districtId,
        office: picker.dataset.postOfficeId
    };

    function resetSelect(select, text) {
        select.innerHTML = '';

        const option = document.createElement('option');
        option.value = '';
        option.textContent = text;

        select.appendChild(option);
    }

    function fillSelect(select, rows, placeholder, label) {
        resetSelect(select, placeholder);

        rows.forEach(row => {
            const option = document.createElement('option');

            option.value = row.id;
            option.textContent = label(row);

            if (row.name) {
                option.dataset.name = row.name;
            }

            if (row.pincode) {
                option.dataset.pincode = row.pincode;
            }

            select.appendChild(option);
        });
    }

    async function loadRows(url) {
        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to load locations.'
            );
        }

        return result.data || [];
    }

    function searchOptions(input, select) {
        input.addEventListener('input', function () {
            const term = this.value.toLowerCase().trim();

            Array.from(select.options).forEach((option, index) => {
                option.hidden =
                    index > 0 &&
                    term !== '' &&
                    !option.textContent.toLowerCase().includes(term);
            });
        });
    }

    searchOptions(stateSearch, stateSelect);
    searchOptions(districtSearch, districtSelect);
    searchOptions(officeSearch, officeSelect);

    async function loadInitialLocation() {
        try {
            const states = await loadRows(
                '<?= APP_URL ?>/locations/states'
            );

            fillSelect(
                stateSelect,
                states,
                'Select State',
                row => row.name
            );

            if (!initial.state) {
                return;
            }

            stateSelect.value = initial.state;

            await loadDistricts(initial.district);
            await loadPostOffices(initial.office);

        } catch (error) {
            resetSelect(
                stateSelect,
                'Unable to load states. Refresh the page.'
            );

            console.error(error);
        }
    }

    async function loadDistricts(selectedId) {
        resetSelect(
            districtSelect,
            'Loading districts...'
        );

        resetSelect(
            officeSelect,
            'Select a district first'
        );

        districtSelect.disabled = true;
        officeSelect.disabled = true;
        districtSearch.disabled = true;
        officeSearch.disabled = true;

        if (!stateSelect.value) {
            return;
        }

        const rows = await loadRows(
            '<?= APP_URL ?>/locations/districts?state_id=' +
            encodeURIComponent(stateSelect.value)
        );

        fillSelect(
            districtSelect,
            rows,
            'Select District',
            row => row.name
        );

        districtSelect.disabled = false;
        districtSearch.disabled = false;

        if (selectedId) {
            districtSelect.value = selectedId;
        }

        stateValue.value =
            stateSelect.selectedOptions[0].textContent;
    }

    async function loadPostOffices(selectedId) {
        resetSelect(
            officeSelect,
            'Loading areas and post offices...'
        );

        officeSelect.disabled = true;
        officeSearch.disabled = true;

        if (!districtSelect.value) {
            return;
        }

        const rows = await loadRows(
            '<?= APP_URL ?>/locations/post-offices?district_id=' +
            encodeURIComponent(districtSelect.value)
        );

        fillSelect(
            officeSelect,
            rows,
            'Select City / Area / Post Office',
            row => row.name + ' — ' + row.pincode
        );

        officeSelect.disabled = false;
        officeSearch.disabled = false;

        if (selectedId) {
            officeSelect.value = selectedId;
        }

        updateSelectedOffice();
    }

    function updateSelectedOffice() {
        const option = officeSelect.selectedOptions[0];

        if (!option || !option.value) {
            cityValue.value = '';
            pinValue.value = '';
            pinDisplay.value = '';

            return;
        }

        cityValue.value =
            option.dataset.name ||
            option.textContent.split(' — ')[0];

        stateValue.value =
            stateSelect.selectedOptions[0].textContent;

        pinValue.value = option.dataset.pincode || '';
        pinDisplay.value = pinValue.value;
    }

    stateSelect.addEventListener('change', async function () {
        cityValue.value = '';
        stateValue.value = '';
        pinValue.value = '';
        pinDisplay.value = '';

        try {
            await loadDistricts();
        } catch (error) {
            console.error(error);
        }
    });

    districtSelect.addEventListener('change', async function () {
        cityValue.value = '';
        pinValue.value = '';
        pinDisplay.value = '';

        try {
            await loadPostOffices();
        } catch (error) {
            console.error(error);
        }
    });

    officeSelect.addEventListener(
        'change',
        updateSelectedOffice
    );

    loadInitialLocation();

    form.addEventListener('submit', function (event) {

        updateSelectedOffice();

        if (
            !stateSelect.value ||
            !districtSelect.value ||
            !officeSelect.value ||
            !pinValue.value
        ) {
            event.preventDefault();

            alert(
                'Please select your state, district and city/area from the location lists.'
            );

            return;
        }

        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();

            return;
        }

        button.disabled = true;

        button.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>' +
            'Submitting Application...';

    });

});
</script>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>