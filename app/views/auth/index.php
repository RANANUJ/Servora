<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$activeTab = $activeTab ?? 'login';

if (!in_array($activeTab, ['login', 'register'], true)) {
    $activeTab = 'login';
}

include APP_ROOT . '/app/views/layouts/header.php';

?>

<section class="auth-page">
    <div class="auth-container">

        <div class="auth-card">

            <div class="auth-heading">
                <span class="auth-eyebrow">SERVORA</span>

                <h1 id="authHeading">
                    <?= $activeTab === 'register' ? 'Create your account' : 'Welcome back' ?>
                </h1>

                <p id="authDescription">
                    <?= $activeTab === 'register'
                        ? 'Create an account to get started with Servora.'
                        : 'Sign in to manage your bookings, services and reviews.' ?>
                </p>
            </div>

            <div id="authMessage" class="auth-message" role="alert"
                 aria-live="polite" style="display:none;"></div>

            <!-- LOGIN FORM -->
            <div id="loginPanel"
                 class="auth-form-panel"
                 style="<?= $activeTab === 'login' ? 'display:block;' : 'display:none;' ?>">

                <form id="loginForm" method="POST" novalidate>

                    <input type="hidden" name="csrf_token"
                           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                    <div class="auth-form-group">
                        <label for="loginEmail">Email Address</label>
                        <input type="email" id="loginEmail" name="email"
                               maxlength="254" autocomplete="email"
                               placeholder="Enter your email" required>
                        <small id="loginEmailFeedback" class="field-feedback"></small>
                    </div>

                    <div class="auth-form-group">
                        <label for="loginPassword">Password</label>

                        <div class="password-input-wrapper">
                            <input type="password" id="loginPassword" name="password"
                                   autocomplete="current-password"
                                   placeholder="Enter your password" required>

                            <button type="button" class="toggle-password"
                                    data-target="loginPassword"
                                    aria-label="Show password"
                                    aria-pressed="false">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <small id="loginPasswordFeedback" class="field-feedback"></small>
                    </div>

                    <div class="text-end mb-3">
                        <a href="<?= APP_URL ?>/forgot-password"
                           style="color:#D21216;font-size:13px;font-weight:700;text-decoration:none;">
                            Forgot Password?
                        </a>
                    </div>
                    <button type="submit" class="auth-submit" id="loginButton">
                        Sign in <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

                <div class="auth-switch">
                    Don't have an account?
                    <a href="<?= APP_URL ?>/register" id="showRegister">Create an account</a>
                </div>
            </div>

            <!-- REGISTRATION FORM -->
            <div id="registerPanel"
                 class="auth-form-panel"
                 style="<?= $activeTab === 'register' ? 'display:block;' : 'display:none;' ?>">

                <form id="registerForm" method="POST"
                      action="<?= APP_URL ?>/register" novalidate>

                    <input type="hidden" name="csrf_token"
                           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                    <!-- ACCOUNT TYPE -->
                    <div class="form-section">

                        <h3>Account type</h3>
                        <p class="section-description">
                            Choose how you would like to use Servora.
                        </p>

                        <div class="account-type-grid">

                            <label class="account-type-option">
                                <input type="radio" name="account_type"
                                       value="customer" checked>

                                <span class="account-type-card">
                                    <i class="bi bi-person"></i>
                                    <strong>Customer</strong>
                                    <small>Book services</small>
                                </span>
                            </label>

                            <label class="account-type-option">
                                <input type="radio" name="account_type"
                                       value="provider">

                                <span class="account-type-card">
                                    <i class="bi bi-tools"></i>
                                    <strong>Service Provider</strong>
                                    <small>Offer services</small>
                                </span>
                            </label>

                        </div>
                    </div>

                    <!-- PERSONAL INFORMATION -->
                    <div class="form-section">

                        <h3>Personal information</h3>
                        <p class="section-description">
                            Enter your contact details.
                        </p>

                        <div class="auth-form-group">
                            <label for="registerName">Full Name</label>
                            <input type="text" id="registerName" name="name"
                                   minlength="2" maxlength="50"
                                   autocomplete="name"
                                   placeholder="Enter your full name" required>
                            <small id="nameFeedback" class="field-feedback"></small>
                        </div>

                        <div class="form-row">

                            <div class="auth-form-group">
                                <label for="registerEmail">Email Address</label>
                                <input type="email" id="registerEmail" name="email"
                                       maxlength="254" autocomplete="email"
                                       placeholder="you@example.com" required>
                                <small id="emailFeedback" class="field-feedback"></small>
                            </div>

                            <div class="auth-form-group">
                                <label for="registerPhone">Mobile Number</label>

                                <div class="phone-input-wrapper">
                                    <span class="phone-prefix">+91</span>
                                    <input type="tel" id="registerPhone" name="phone"
                                           minlength="10" maxlength="10"
                                           inputmode="numeric"
                                           autocomplete="tel-national"
                                           placeholder="10-digit number" required>
                                </div>

                                <small id="phoneFeedback" class="field-feedback"></small>
                            </div>

                        </div>
                    </div>

                    <!-- PROVIDER INFORMATION -->
                    <div id="providerFields" class="provider-section d-none">

                        <div class="form-section">

                            <h3>Business information</h3>
                            <p class="section-description">
                                Provide some details about your business.
                            </p>

                            <div class="provider-note">
                                <i class="bi bi-info-circle"></i>
                                Your provider application will be reviewed by the Servora admin team.
                                You can access provider features after approval.
                            </div>

                            <div class="auth-form-group">
                                <label for="mainCategory">Main Service Category</label>

                                <select id="mainCategory" name="main_category_id">
                                    <option value="">Select your service category</option>

                                    <?php foreach (($mainCategories ?? []) as $category): ?>
                                        <option
                                            value="<?= (int) $category['id'] ?>"
                                            data-subcategories="<?= htmlspecialchars(
                                                json_encode(
                                                    $category['subcategories'] ?? [],
                                                    JSON_HEX_TAG | JSON_HEX_APOS |
                                                    JSON_HEX_QUOT | JSON_HEX_AMP
                                                ),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>">
                                            <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>

                                <small id="categoryFeedback" class="field-feedback"></small>

                                <div id="categoryHelp" class="category-help">
                                    Select a category to see the services included in it.
                                </div>
                            </div>

                            <div class="auth-form-group">
                                <label for="businessName">Business Name</label>
                                <input type="text" id="businessName" name="business_name"
                                       maxlength="150"
                                       placeholder="Enter your business name">
                                <small id="businessNameFeedback" class="field-feedback"></small>
                            </div>

                            <div class="auth-form-group">
                                <label for="providerDescription">Business Description</label>
                                <textarea id="providerDescription" name="description"
                                          rows="4" minlength="30" maxlength="2000"
                                          placeholder="Describe your experience and services"></textarea>
                                <small id="descriptionFeedback" class="field-feedback"></small>
                                <small class="input-hint">30â€“2000 characters.</small>
                            </div>

                            <div class="auth-form-group">
                                <label for="providerAddress">Business Address</label>
                                <textarea id="providerAddress" name="address"
                                          rows="2" maxlength="255"
                                          placeholder="Enter your complete business address"></textarea>
                                <small id="addressFeedback" class="field-feedback"></small>
                            </div>

                        </div>

                        <!-- BUSINESS LOCATION -->
                        <div class="form-section">

                            <h3>Business location</h3>
                            <p class="section-description">
                                Select your location. Your PIN Code will be filled automatically.
                            </p>

                            <div class="auth-form-group">
                                <label for="providerStateSelect">State</label>
                                <select id="providerStateSelect"
                                        name="state_id"
                                        class="searchable-location-select"
                                        disabled>
                                    <option value="">Loading states...</option>
                                </select>
                                <small id="stateFeedback" class="field-feedback"></small>
                            </div>

                            <div class="auth-form-group">
                                <label for="providerDistrictSelect">District</label>
                                <select id="providerDistrictSelect"
                                        name="district_id"
                                        class="searchable-location-select"
                                        disabled>
                                    <option value="">Select a state first</option>
                                </select>
                                <small id="districtFeedback" class="field-feedback"></small>
                            </div>

                            <div class="auth-form-group">
                                <label for="providerPostOfficeSelect">City / Area / Post Office</label>
                                <select id="providerPostOfficeSelect"
                                        name="post_office_id"
                                        class="searchable-location-select"
                                        disabled>
                                    <option value="">Select a district first</option>
                                </select>
                                <small id="cityFeedback" class="field-feedback"></small>
                            </div>

                            <div class="auth-form-group">
                                <label for="providerPincodeDisplay">PIN Code</label>
                                <input type="text" id="providerPincodeDisplay"
                                       placeholder="Automatically filled"
                                       readonly>
                                <small id="pincodeFeedback" class="field-feedback"></small>
                            </div>

                            <input type="hidden" id="providerCity" name="city">
                            <input type="hidden" id="providerState" name="state">
                            <input type="hidden" id="providerPincode" name="pincode">

                        </div>
                    </div>

                    <!-- PASSWORD SECTION: ALWAYS AT THE BOTTOM -->
                    <div class="form-section password-section">

                        <h3>Set your password</h3>
                        <p class="section-description">
                            Choose a password to keep your account secure.
                        </p>

                        <div class="auth-form-group">
                            <label for="registerPassword">Password</label>

                            <div class="password-input-wrapper">
                                <input type="password" id="registerPassword"
                                       name="password" minlength="8" maxlength="64"
                                       autocomplete="new-password"
                                       placeholder="Create a password" required>

                                <button type="button" class="toggle-password"
                                        data-target="registerPassword"
                                        aria-label="Show password"
                                        aria-pressed="false">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            <small id="passwordFeedback" class="field-feedback"></small>

                            <div class="password-requirements">
                                <small id="passwordLength" class="password-rule">
                                    <i class="bi bi-circle"></i> At least 8 characters
                                </small>
                                <small id="passwordLower" class="password-rule">
                                    <i class="bi bi-circle"></i> One lowercase letter
                                </small>
                                <small id="passwordUpper" class="password-rule">
                                    <i class="bi bi-circle"></i> One uppercase letter
                                </small>
                                <small id="passwordNumber" class="password-rule">
                                    <i class="bi bi-circle"></i> One number
                                </small>
                                <small id="passwordSpecial" class="password-rule">
                                    <i class="bi bi-circle"></i> One special character
                                </small>
                            </div>
                        </div>

                        <div class="auth-form-group">
                            <label for="confirmPassword">Confirm Password</label>

                            <div class="password-input-wrapper">
                                <input type="password" id="confirmPassword"
                                       name="confirm_password"
                                       autocomplete="new-password"
                                       placeholder="Enter your password again" required>

                                <button type="button" class="toggle-password"
                                        data-target="confirmPassword"
                                        aria-label="Show password"
                                        aria-pressed="false">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            <small id="confirmPasswordFeedback" class="field-feedback"></small>
                        </div>

                    </div>

                    <button type="submit" class="auth-submit" id="registerButton">
                        Create Account <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

                <div class="auth-switch">
                    Already have an account?
                    <a href="<?= APP_URL ?>/login" id="showLogin">Sign in</a>
                </div>

            </div>

            <div class="auth-back">
                <a href="<?= APP_URL ?>/">
                    <i class="bi bi-arrow-left"></i> Back to homepage
                </a>
            </div>

        </div>
    </div>
</section>

<!-- REGISTRATION SUCCESS MODAL -->
<div id="registrationSuccessModal" class="registration-modal"
     aria-hidden="true" role="dialog" aria-modal="true"
     aria-labelledby="registrationSuccessTitle">

    <div class="registration-modal-content">

        <div class="registration-success-icon">
            <i class="bi bi-check-lg"></i>
        </div>

        <h3 id="registrationSuccessTitle">Registration Successful!</h3>

        <p id="registrationSuccessMessage">
            Your account has been created successfully. You can now log in to Servora.
        </p>

        <a href="<?= APP_URL ?>/login" class="registration-login-button">
            Login Now <i class="bi bi-arrow-right"></i>
        </a>

    </div>
</div>

<!-- REGISTRATION ERROR MODAL -->
<div id="registrationErrorModal"
     class="registration-modal registration-error-modal"
     aria-hidden="true" role="alertdialog" aria-modal="true"
     aria-labelledby="registrationErrorTitle">

    <div class="registration-modal-content registration-error-content">

        <button type="button" class="registration-modal-close"
                id="closeRegistrationError" aria-label="Close">
            <i class="bi bi-x-lg"></i>
        </button>

        <div class="registration-error-icon">
            <i class="bi bi-exclamation-lg"></i>
        </div>

        <h3 id="registrationErrorTitle">Please check your details</h3>

        <p id="registrationErrorMessage">
            Please correct the highlighted fields and try again.
        </p>

        <button type="button" class="registration-login-button"
                id="registrationErrorOk">
            Okay
        </button>

    </div>
</div>

<style>
:root {
    --servora-red: #D21216;
    --servora-red-dark: #A90F13;
    --servora-navy: #0E1A30;
    --servora-bg: #F4F2EE;
    --servora-border: #E3E6EA;
    --servora-muted: #77808D;
}

/* Page */
.auth-page {
    min-height: calc(100vh - 80px);
    padding: 45px 18px;
    background: var(--servora-bg);
}

.auth-container {
    width: 100%;
    max-width: 720px;
    margin: 0 auto;
}

.auth-card {
    padding: 38px 44px;
    background: #fff;
    border: 1px solid var(--servora-border);
    border-radius: 14px;
    box-shadow: 0 8px 30px rgba(14, 26, 48, .06);
}

/* Heading */
.auth-heading {
    margin-bottom: 30px;
    text-align: center;
}

.auth-eyebrow {
    display: inline-block;
    margin-bottom: 9px;
    color: var(--servora-red);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.auth-heading h1 {
    margin: 0 0 9px;
    color: var(--servora-navy);
    font-size: 30px;
    font-weight: 750;
    letter-spacing: -.7px;
}

.auth-heading p {
    margin: 0;
    color: var(--servora-muted);
    font-size: 13px;
    line-height: 1.6;
}

/* Sections */
.form-section {
    padding: 23px 0;
    border-bottom: 1px solid #ECEEF1;
}

.form-section:first-child {
    padding-top: 0;
}

.form-section h3 {
    margin: 0 0 5px;
    color: var(--servora-navy);
    font-size: 16px;
    font-weight: 750;
}

.section-description {
    margin: 0 0 19px;
    color: var(--servora-muted);
    font-size: 12px;
    line-height: 1.5;
}

/* Fields */
.auth-form-group {
    min-width: 0;
    margin-bottom: 17px;
}

.auth-form-group:last-child {
    margin-bottom: 0;
}

.auth-form-group label {
    display: block;
    margin-bottom: 7px;
    color: var(--servora-navy);
    font-size: 12px;
    font-weight: 700;
}

#loginForm input,
#registerForm input:not([type="radio"]),
#registerForm select,
#registerForm textarea {
    width: 100%;
    min-height: 46px;
    padding: 11px 13px;
    border: 1px solid var(--servora-border);
    border-radius: 7px;
    outline: none;
    background: #fff;
    color: var(--servora-navy);
    font-family: inherit;
    font-size: 13px;
    transition: border-color .2s, box-shadow .2s;
}

#registerForm textarea {
    min-height: 95px;
    resize: vertical;
    line-height: 1.6;
}

#loginForm input:focus,
#registerForm input:focus,
#registerForm select:focus,
#registerForm textarea:focus {
    border-color: var(--servora-red);
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .08);
}

#loginForm input::placeholder,
#registerForm input::placeholder,
#registerForm textarea::placeholder {
    color: #A1A8B1;
}

#registerForm input[readonly] {
    background: #F3F4F6;
    color: #667085;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

/* Account type */
.account-type-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.account-type-option {
    position: relative;
    display: block;
    margin: 0;
    cursor: pointer;
}

.account-type-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.account-type-card {
    min-height: 88px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 13px;
    border: 1px solid var(--servora-border);
    border-radius: 8px;
    background: #fff;
    text-align: center;
    transition: border-color .2s, background .2s;
}

.account-type-card > i {
    color: var(--servora-navy);
    font-size: 20px;
}

.account-type-card strong {
    color: var(--servora-navy);
    font-size: 13px;
    font-weight: 700;
}

.account-type-card small {
    color: var(--servora-muted);
    font-size: 11px;
}

.account-type-option input:checked + .account-type-card {
    border-color: var(--servora-red);
    background: #FFF8F7;
}

.account-type-option input:checked + .account-type-card > i,
.account-type-option input:checked + .account-type-card strong {
    color: var(--servora-red);
}

/* Phone */
.phone-input-wrapper {
    display: flex;
    min-height: 46px;
    overflow: hidden;
    border: 1px solid var(--servora-border);
    border-radius: 7px;
}

.phone-input-wrapper:focus-within {
    border-color: var(--servora-red);
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .08);
}

.phone-prefix {
    min-width: 53px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-right: 1px solid var(--servora-border);
    background: #F7F8F9;
    color: var(--servora-navy);
    font-size: 13px;
    font-weight: 700;
}

.phone-input-wrapper input {
    min-width: 0;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

/* Password */
.password-input-wrapper {
    position: relative;
}

.password-input-wrapper input {
    padding-right: 45px !important;
}

.toggle-password {
    position: absolute;
    top: 50%;
    right: 9px;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: translateY(-50%);
    border: 0;
    border-radius: 5px;
    background: transparent;
    color: #7B8490;
    cursor: pointer;
    font-size: 16px;
}

.toggle-password:hover {
    color: var(--servora-red);
    background: #F5F5F5;
}

.password-requirements {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px 12px;
    padding: 12px;
    margin-top: 10px;
    border: 1px solid #ECEEF1;
    border-radius: 7px;
    background: #F8F9FA;
}

.password-rule {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #858D98;
    font-size: 11px;
}

.password-rule.valid {
    color: #198754;
}

.password-rule.invalid {
    color: #DC3545;
}

/* Provider information */
.provider-note {
    display: flex;
    gap: 9px;
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #E7E9ED;
    border-radius: 7px;
    background: #F7F8FA;
    color: #586477;
    font-size: 12px;
    line-height: 1.6;
}

.provider-note i {
    color: var(--servora-red);
    font-size: 16px;
}

.category-help {
    padding: 11px 12px;
    margin-top: 8px;
    border-radius: 7px;
    background: #F6F7F8;
    color: var(--servora-muted);
    font-size: 12px;
    line-height: 1.6;
}

.category-help strong {
    color: var(--servora-navy);
}

.category-help ul {
    margin: 7px 0 0;
    padding-left: 18px;
    columns: 2;
}

.category-help li {
    padding: 2px 0;
}

.input-hint {
    display: block;
    margin-top: 6px;
    color: #89919B;
    font-size: 11px;
}

/* Select2 location dropdowns */
#registerForm .select2-container {
    width: 100% !important;
}

#registerForm .select2-container--default .select2-selection--single {
    height: 46px;
    display: flex;
    align-items: center;
    border: 1px solid var(--servora-border);
    border-radius: 7px;
    background: #fff;
}

#registerForm .select2-container--default .select2-selection__rendered {
    padding-left: 13px;
    padding-right: 35px;
    color: var(--servora-navy);
    font-size: 13px;
    line-height: normal;
}

#registerForm .select2-container--default .select2-selection__placeholder {
    color: #A1A8B1;
}

#registerForm .select2-container--default .select2-selection__arrow {
    height: 44px;
    right: 7px;
}

#registerForm .select2-container--default.select2-container--focus
.select2-selection--single,
#registerForm .select2-container--default.select2-container--open
.select2-selection--single {
    border-color: var(--servora-red);
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .08);
}

#registerForm .select2-container--default.select2-container--disabled
.select2-selection--single {
    background: #F3F4F6;
}

.select2-dropdown {
    overflow: hidden;
    border: 1px solid var(--servora-border) !important;
    border-radius: 7px !important;
    z-index: 99999;
}

.select2-container--default .select2-search--dropdown {
    padding: 8px;
}

.select2-container--default .select2-search--dropdown .select2-search__field {
    min-height: 38px;
    padding: 8px 10px;
    border: 1px solid var(--servora-border);
    border-radius: 5px;
    outline: none;
    font-size: 12px;
}

.select2-container--default .select2-results__option {
    padding: 9px 12px;
    color: var(--servora-navy);
    font-size: 12px;
}

.select2-container--default .select2-results__option--highlighted {
    background: var(--servora-red);
    color: #fff;
}

.select2-container--default .select2-results__option--selected {
    background: #FFF0EF;
    color: var(--servora-red);
}

/* Validation */
.field-feedback {
    display: block;
    margin-top: 6px;
    font-size: 11px;
    font-weight: 600;
}

.field-feedback:empty {
    display: none;
}

.field-feedback.valid {
    color: #198754;
}

.field-feedback.invalid {
    color: #DC3545;
}

#loginForm input.is-invalid,
#registerForm input.is-invalid,
#registerForm select.is-invalid,
#registerForm textarea.is-invalid {
    border-color: #DC3545 !important;
}

#loginForm input.is-valid,
#registerForm input.is-valid,
#registerForm select.is-valid,
#registerForm textarea.is-valid {
    border-color: #198754 !important;
}

.phone-input-wrapper:has(input.is-invalid) {
    border-color: #DC3545;
}

.phone-input-wrapper:has(input.is-valid) {
    border-color: #198754;
}

#registerForm select.is-invalid + .select2 .select2-selection {
    border-color: #DC3545 !important;
}

#registerForm select.is-valid + .select2 .select2-selection {
    border-color: #198754 !important;
}

/* Submit button */
.auth-submit {
    width: 100%;
    min-height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    margin-top: 22px;
    padding: 12px 18px;
    border: 0;
    border-radius: 7px;
    background: var(--servora-red);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s, transform .2s;
}

.auth-submit:hover {
    background: var(--servora-red-dark);
}

.auth-submit:active {
    transform: translateY(1px);
}

.auth-submit:disabled {
    opacity: .65;
    cursor: wait;
}

/* Links */
.auth-switch {
    margin-top: 22px;
    color: var(--servora-muted);
    font-size: 12px;
    text-align: center;
}

.auth-switch a {
    color: var(--servora-red);
    font-weight: 700;
    text-decoration: none;
}

.auth-switch a:hover {
    text-decoration: underline;
}

.auth-back {
    padding-top: 18px;
    margin-top: 24px;
    border-top: 1px solid #ECEEF1;
    text-align: center;
}

.auth-back a {
    color: var(--servora-muted);
    font-size: 12px;
    text-decoration: none;
}

.auth-back a:hover {
    color: var(--servora-red);
}

/* Login messages */
.auth-message {
    padding: 12px 14px;
    margin-bottom: 18px;
    border-radius: 7px;
    font-size: 12px;
    line-height: 1.5;
}

.auth-message.success {
    border: 1px solid #B7E4C7;
    background: #EAF7EF;
    color: #146C43;
}

.auth-message.error {
    border: 1px solid #F5C2C7;
    background: #FFF0F1;
    color: #B42318;
}

/* Success and error modals */
.registration-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 99999;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(14, 26, 48, .65);
}

.registration-modal.show {
    display: flex;
}

.registration-modal-content {
    position: relative;
    width: 100%;
    max-width: 410px;
    padding: 32px 27px;
    border-radius: 12px;
    background: #fff;
    text-align: center;
    box-shadow: 0 15px 50px rgba(0, 0, 0, .2);
}

.registration-modal-content h3 {
    margin: 0 0 10px;
    color: var(--servora-navy);
    font-size: 21px;
    font-weight: 750;
}

.registration-modal-content p {
    margin: 0 0 21px;
    color: var(--servora-muted);
    font-size: 12px;
    line-height: 1.7;
}

.registration-success-icon,
.registration-error-icon {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 17px;
    border-radius: 50%;
    font-size: 27px;
}

.registration-success-icon {
    background: #E8F8EF;
    color: #198754;
}

.registration-error-content {
    border-top: 4px solid var(--servora-red);
}

.registration-error-icon {
    background: #FFF0EF;
    color: var(--servora-red);
}

.registration-login-button {
    width: 100%;
    min-height: 45px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 16px;
    border: 0;
    border-radius: 7px;
    background: var(--servora-red);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.registration-login-button:hover {
    background: var(--servora-red-dark);
    color: #fff;
}

.registration-modal-close {
    position: absolute;
    top: 11px;
    right: 11px;
    width: 30px;
    height: 30px;
    border: 0;
    border-radius: 5px;
    background: #F1F2F4;
    color: var(--servora-navy);
    cursor: pointer;
}

/* Responsive layout */
@media (max-width: 650px) {
    .auth-page {
        padding: 25px 12px;
    }

    .auth-card {
        padding: 29px 22px;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
}

@media (max-width: 420px) {
    .auth-card {
        padding: 25px 16px;
    }

    .auth-heading h1 {
        font-size: 25px;
    }

    .account-type-grid {
        gap: 8px;
    }

    .account-type-card {
        padding: 11px 6px;
    }

    .account-type-card strong {
        font-size: 12px;
    }

    .account-type-card small {
        font-size: 10px;
    }

    .password-requirements {
        grid-template-columns: 1fr;
    }

    .category-help ul {
        columns: 1;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const appUrl = <?= json_encode(APP_URL) ?>;

    // Main panels and headings.
    const loginPanel = document.getElementById('loginPanel');
    const registerPanel = document.getElementById('registerPanel');
    const authHeading = document.getElementById('authHeading');
    const authDescription = document.getElementById('authDescription');
    const authMessage = document.getElementById('authMessage');

    const showRegisterLink = document.getElementById('showRegister');
    const showLoginLink = document.getElementById('showLogin');

    // Forms.
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    // Login fields.
    const loginEmail = document.getElementById('loginEmail');
    const loginPassword = document.getElementById('loginPassword');

    // Registration fields.
    const nameInput = document.getElementById('registerName');
    const emailInput = document.getElementById('registerEmail');
    const phoneInput = document.getElementById('registerPhone');
    const passwordInput = document.getElementById('registerPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');

    // Provider fields.
    const providerFields = document.getElementById('providerFields');
    const accountTypeInputs = document.querySelectorAll(
        'input[name="account_type"]'
    );

    const mainCategory = document.getElementById('mainCategory');
    const categoryHelp = document.getElementById('categoryHelp');

    const businessName = document.getElementById('businessName');
    const providerDescription = document.getElementById('providerDescription');
    const providerAddress = document.getElementById('providerAddress');

    // Location dropdowns.
    const stateSelect = document.getElementById('providerStateSelect');
    const districtSelect = document.getElementById('providerDistrictSelect');
    const postOfficeSelect = document.getElementById('providerPostOfficeSelect');

    const pincodeDisplay = document.getElementById('providerPincodeDisplay');

    const providerCity = document.getElementById('providerCity');
    const providerState = document.getElementById('providerState');
    const providerPincode = document.getElementById('providerPincode');

    // Modals.
    const successModal = document.getElementById('registrationSuccessModal');
    const errorModal = document.getElementById('registrationErrorModal');
    const errorModalMessage = document.getElementById('registrationErrorMessage');

    const closeErrorModalButton = document.getElementById('closeRegistrationError');
    const errorModalOkButton = document.getElementById('registrationErrorOk');

    // --------------------------------------------------
    // GENERAL HELPERS
    // --------------------------------------------------


/**
 * Safely reads and parses JSON returned by PHP.
 * Handles BOM and invisible characters at the beginning.
 */
async function parseServerResponse(response, requestName = 'Request') {

    const responseText = await response.text();

    // Remove BOM and invisible characters from the beginning.
    const cleanResponse = responseText.replace(
        /^[\s\uFEFF\u200B\u2060]+/u,
        ''
    );

    try {
        return JSON.parse(cleanResponse);

    } catch (error) {

        console.error(requestName + ' JSON parsing failed:', error);
        console.error(requestName + ' HTTP status:', response.status);
        console.error(
            requestName + ' Content-Type:',
            response.headers.get('content-type')
        );

        console.error(
            requestName + ' Actual server response:',
            JSON.stringify(responseText)
        );

        console.error(
            requestName + ' Cleaned server response:',
            JSON.stringify(cleanResponse)
        );

        throw new Error(
            requestName + ': The server returned invalid JSON.'
        );
    }
}


    function showMessage(message, success) {
        authMessage.textContent = message;
        authMessage.style.display = 'block';
        authMessage.classList.remove('success', 'error');
        authMessage.classList.add(success ? 'success' : 'error');
    }

    function hideMessage() {
        authMessage.style.display = 'none';
        authMessage.textContent = '';
        authMessage.classList.remove('success', 'error');
    }

    function setFieldFeedback(input, feedbackId, message, valid) {
        const feedback = document.getElementById(feedbackId);

        if (!input || !feedback) {
            return;
        }

        input.classList.remove('is-valid', 'is-invalid');
        feedback.classList.remove('valid', 'invalid');

        if (!message) {
            feedback.textContent = '';
            return;
        }

        input.classList.add(valid ? 'is-valid' : 'is-invalid');
        feedback.classList.add(valid ? 'valid' : 'invalid');
        feedback.textContent = message;
    }

    function showInputError(input, feedbackId, message) {
        setFieldFeedback(input, feedbackId, message, false);
    }

    function showInputSuccess(input, feedbackId, message) {
        setFieldFeedback(input, feedbackId, message, true);
    }

    function showRegistrationError(message) {
        errorModalMessage.textContent = message ||
            'Please review your information and try again.';

        errorModal.classList.add('show');
        errorModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        errorModalOkButton.focus();
    }

    function closeRegistrationError() {
        errorModal.classList.remove('show');
        errorModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    closeErrorModalButton.addEventListener('click', closeRegistrationError);
    errorModalOkButton.addEventListener('click', closeRegistrationError);

    errorModal.addEventListener('click', function (event) {
        if (event.target === errorModal) {
            closeRegistrationError();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            errorModal.classList.contains('show')
        ) {
            closeRegistrationError();
        }
    });

    function isValidEmail(value) {
        return value.length <= 254 &&
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    function focusFirstInvalidField() {
        const firstInvalid = Array.from(
            registerForm.querySelectorAll('.is-invalid')
        ).find(function (field) {
            return field.type !== 'radio' &&
                field.getClientRects().length > 0 &&
                !field.disabled;
        });

        if (!firstInvalid) {
            return;
        }

        firstInvalid.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        setTimeout(function () {
            if (
                firstInvalid.classList.contains('select2-hidden-accessible') &&
                window.jQuery &&
                jQuery.fn.select2
            ) {
                jQuery(firstInvalid).select2('open');
            } else {
                firstInvalid.focus({ preventScroll: true });
            }
        }, 350);
    }

    // --------------------------------------------------
    // LOGIN / REGISTRATION PANEL SWITCHING
    // --------------------------------------------------

    showRegisterLink.addEventListener('click', function (event) {
        event.preventDefault();

        loginPanel.style.display = 'none';
        registerPanel.style.display = 'block';

        authHeading.textContent = 'Create your account';
        authDescription.textContent =
            'Create an account to get started with Servora.';

        hideMessage();

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    showLoginLink.addEventListener('click', function (event) {
        event.preventDefault();

        registerPanel.style.display = 'none';
        loginPanel.style.display = 'block';

        authHeading.textContent = 'Welcome back';
        authDescription.textContent =
            'Sign in to manage your bookings, services and reviews.';

        hideMessage();

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // --------------------------------------------------
    // SELECT2 INITIALIZATION
    // --------------------------------------------------

    const hasSelect2 =
        typeof window.jQuery !== 'undefined' &&
        typeof jQuery.fn.select2 === 'function';

    if (hasSelect2) {
        jQuery('.searchable-location-select').select2({
            width: '100%',
            minimumResultsForSearch: 0,
            placeholder: 'Select an option',
            allowClear: true,
            language: {
                noResults: function () {
                    return 'No matching locations found.';
                },
                searching: function () {
                    return 'Searching...';
                }
            }
        });
    } else {
        console.error('Select2 is not available. Check your layout scripts.');
    }

    function refreshSelect(select) {
        if (hasSelect2) {
            jQuery(select).trigger('change.select2');
        }
    }

    function resetLocationSelect(select, placeholder) {
        select.innerHTML = '';

        const option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;

        select.appendChild(option);
        select.value = '';

        refreshSelect(select);
    }

    function populateLocationSelect(select, rows, placeholder, labelCallback) {
        resetLocationSelect(select, placeholder);

        rows.forEach(function (row) {
            const option = document.createElement('option');

            option.value = row.id;
            option.textContent = labelCallback(row);
            option.dataset.name = row.name || '';

            if (row.pincode) {
                option.dataset.pincode = row.pincode;
            }

            select.appendChild(option);
        });

        select.value = '';
        refreshSelect(select);
    }

    /**
 * Fetches location information from the PHP backend.
 */
async function fetchLocations(url) {

    const response = await fetch(url, {
        method: 'GET',
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json'
        }
    });

    const result = await parseServerResponse(
        response,
        'Location loading'
    );

    if (!response.ok || !result.success) {
        throw new Error(
            result.message || 'Unable to load location information.'
        );
    }

    return result.data || [];
}



       const responseText = await response.text();

const cleanResponse = responseText
    .replace(/^\uFEFF/, '')
    .trim();

let result;

try {
    result = JSON.parse(cleanResponse);
} catch (error) {
    console.error('Registration JSON parsing error:', error);
    console.error('Actual registration response:', cleanResponse);

    showRegistrationError(
        'The server returned an invalid response. Please contact support or try again later.'
    );

    return;
}

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to load location information.'
            );
        }

        return result.data || [];
    }

    function clearProviderLocationValues() {
        providerCity.value = '';
        providerState.value = '';
        providerPincode.value = '';
        pincodeDisplay.value = '';

        pincodeDisplay.classList.remove('is-valid', 'is-invalid');

        const feedback = document.getElementById('pincodeFeedback');
        feedback.textContent = '';
        feedback.classList.remove('valid', 'invalid');
    }

    function updateProviderStateValue() {
        const selectedOption = stateSelect.selectedOptions[0];

        providerState.value =
            selectedOption && stateSelect.value
                ? selectedOption.textContent.trim()
                : '';
    }

    // --------------------------------------------------
    // INDIA POST LOCATION LOADING
    // --------------------------------------------------

    async function loadProviderStates() {
        try {
            resetLocationSelect(stateSelect, 'Loading states...');

            const states = await fetchLocations(
                appUrl + '/locations/states'
            );

            populateLocationSelect(
                stateSelect,
                states,
                'Select State',
                function (row) {
                    return row.name;
                }
            );

            stateSelect.disabled = false;
            refreshSelect(stateSelect);

        } catch (error) {
            console.error('State loading error:', error);

            resetLocationSelect(
                stateSelect,
                'Unable to load states. Refresh the page.'
            );

            stateSelect.disabled = true;
            refreshSelect(stateSelect);

            showMessage(
                'Unable to load location information. Please refresh the page.',
                false
            );
        }
    }

    async function loadProviderDistricts() {
        resetLocationSelect(districtSelect, 'Loading districts...');
        resetLocationSelect(postOfficeSelect, 'Select a district first');

        districtSelect.disabled = true;
        postOfficeSelect.disabled = true;

        clearProviderLocationValues();

        if (!stateSelect.value) {
            resetLocationSelect(districtSelect, 'Select a state first');
            resetLocationSelect(postOfficeSelect, 'Select a district first');

            updateProviderStateValue();
            return;
        }

        updateProviderStateValue();

        try {
            const districts = await fetchLocations(
                appUrl + '/locations/districts?state_id=' +
                encodeURIComponent(stateSelect.value)
            );

            populateLocationSelect(
                districtSelect,
                districts,
                'Select District',
                function (row) {
                    return row.name;
                }
            );

            districtSelect.disabled = false;
            refreshSelect(districtSelect);

        } catch (error) {
            console.error('District loading error:', error);

            resetLocationSelect(districtSelect, 'Unable to load districts');
            districtSelect.disabled = true;
            refreshSelect(districtSelect);

            showInputError(
                stateSelect,
                'stateFeedback',
                'Unable to load districts. Please select the state again.'
            );
        }
    }

    async function loadProviderPostOffices() {
        resetLocationSelect(
            postOfficeSelect,
            'Loading areas and post offices...'
        );

        postOfficeSelect.disabled = true;
        clearProviderLocationValues();

        if (!districtSelect.value) {
            resetLocationSelect(
                postOfficeSelect,
                'Select a district first'
            );
            return;
        }

        try {
            const offices = await fetchLocations(
                appUrl + '/locations/post-offices?district_id=' +
                encodeURIComponent(districtSelect.value)
            );

            populateLocationSelect(
                postOfficeSelect,
                offices,
                'Select City / Area / Post Office',
                function (row) {
                    return row.name + ' â€” ' + row.pincode;
                }
            );

            postOfficeSelect.disabled = false;
            refreshSelect(postOfficeSelect);

        } catch (error) {
            console.error('Post office loading error:', error);

            resetLocationSelect(postOfficeSelect, 'Unable to load areas');
            postOfficeSelect.disabled = true;
            refreshSelect(postOfficeSelect);

            showInputError(
                districtSelect,
                'districtFeedback',
                'Unable to load areas. Please select the district again.'
            );
        }
    }

    function updateProviderLocationValues() {
        const stateOption = stateSelect.selectedOptions[0];
        const officeOption = postOfficeSelect.selectedOptions[0];

        providerState.value =
            stateOption && stateSelect.value
                ? stateOption.textContent.trim()
                : '';

        if (!districtSelect.value) {
            providerCity.value = '';
            providerPincode.value = '';
            pincodeDisplay.value = '';
            return;
        }

        if (!officeOption || !postOfficeSelect.value) {
            providerCity.value = '';
            providerPincode.value = '';
            pincodeDisplay.value = '';
            return;
        }

        providerCity.value = officeOption.dataset.name || '';
        providerPincode.value = officeOption.dataset.pincode || '';
        pincodeDisplay.value = providerPincode.value;

        showInputSuccess(
            stateSelect,
            'stateFeedback',
            'State selected.'
        );

        showInputSuccess(
            districtSelect,
            'districtFeedback',
            'District selected.'
        );

        showInputSuccess(
            postOfficeSelect,
            'cityFeedback',
            'Area selected successfully.'
        );

        if (providerPincode.value) {
            showInputSuccess(
                pincodeDisplay,
                'pincodeFeedback',
                'PIN Code filled automatically.'
            );
        }
    }

    if (hasSelect2) {
        jQuery(stateSelect).on('change', async function () {
            await loadProviderDistricts();
            updateProviderLocationValues();
        });

        jQuery(districtSelect).on('change', async function () {
            await loadProviderPostOffices();
            updateProviderLocationValues();
        });

        jQuery(postOfficeSelect).on('change', function () {
            updateProviderLocationValues();
        });
    } else {
        stateSelect.addEventListener('change', async function () {
            await loadProviderDistricts();
            updateProviderLocationValues();
        });

        districtSelect.addEventListener('change', async function () {
            await loadProviderPostOffices();
            updateProviderLocationValues();
        });

        postOfficeSelect.addEventListener('change', updateProviderLocationValues);
    }



    // --------------------------------------------------
    // ACCOUNT TYPE AND PROVIDER FIELD VISIBILITY
    // --------------------------------------------------

    function updateAccountType() {
        const selected = document.querySelector(
            'input[name="account_type"]:checked'
        );

        const isProvider = selected && selected.value === 'provider';

        providerFields.classList.toggle('d-none', !isProvider);

        // Load locations only when Service Provider is selected.
        if (isProvider && stateSelect.options.length <= 1) {
            loadProviderStates();
        }

        const providerRequiredFields = [
            mainCategory,
            businessName,
            providerDescription,
            providerAddress,
            stateSelect,
            districtSelect,
            postOfficeSelect
        ];

        providerRequiredFields.forEach(function (field) {
            field.required = Boolean(isProvider);
        });
    }

    accountTypeInputs.forEach(function (input) {
        input.addEventListener('change', updateAccountType);
    });

    updateAccountType();

    // --------------------------------------------------
    // REGISTRATION VALIDATION
    // --------------------------------------------------

    function validateName() {
        const value = nameInput.value.trim();

        const valid = /^[\p{L}\p{M}][\p{L}\p{M} .'-]{1,49}$/u.test(value);

        setFieldFeedback(
            nameInput,
            'nameFeedback',
            valid ? 'Name looks good.' : 'Enter a name using 2â€“50 characters.',
            valid
        );

        return valid;
    }

    function validateEmail() {
        const valid = isValidEmail(emailInput.value.trim());

        setFieldFeedback(
            emailInput,
            'emailFeedback',
            valid ? 'Email address looks valid.' : 'Enter a valid email address.',
            valid
        );

        return valid;
    }

    function validatePhone() {
        const valid = /^[6-9][0-9]{9}$/.test(phoneInput.value);

        setFieldFeedback(
            phoneInput,
            'phoneFeedback',
            valid
                ? 'Mobile number looks valid.'
                : 'Enter a valid 10-digit Indian mobile number.',
            valid
        );

        return valid;
    }

    function updatePasswordRule(ruleId, valid) {
        const rule = document.getElementById(ruleId);
        const icon = rule.querySelector('i');

        rule.classList.toggle('valid', valid);
        rule.classList.toggle('invalid', !valid);

        icon.className = valid
            ? 'bi bi-check-circle-fill'
            : 'bi bi-circle';
    }

    function validatePassword() {
        const password = passwordInput.value;

        const rules = {
            length: password.length >= 8 && password.length <= 64,
            lower: /[a-z]/.test(password),
            upper: /[A-Z]/.test(password),
            number: /[0-9]/.test(password),
            special: /[^A-Za-z0-9]/.test(password)
        };

        updatePasswordRule('passwordLength', rules.length);
        updatePasswordRule('passwordLower', rules.lower);
        updatePasswordRule('passwordUpper', rules.upper);
        updatePasswordRule('passwordNumber', rules.number);
        updatePasswordRule('passwordSpecial', rules.special);

        const valid = Object.values(rules).every(Boolean);

        if (password.length === 0) {
            passwordInput.classList.remove('is-valid', 'is-invalid');

            const feedback = document.getElementById('passwordFeedback');
            feedback.textContent = '';
            feedback.classList.remove('valid', 'invalid');

        } else if (valid) {
            showInputSuccess(
                passwordInput,
                'passwordFeedback',
                'Strong password.'
            );

        } else {
            showInputError(
                passwordInput,
                'passwordFeedback',
                'Password does not meet all the requirements.'
            );
        }

        if (confirmPasswordInput.value.length > 0) {
            validateConfirmPassword();
        }

        return valid;
    }

    function validateConfirmPassword() {
        const confirmation = confirmPasswordInput.value;
        const valid = confirmation.length > 0 &&
            passwordInput.value === confirmation;

        if (!confirmation) {
            confirmPasswordInput.classList.remove('is-valid', 'is-invalid');

            const feedback = document.getElementById(
                'confirmPasswordFeedback'
            );

            feedback.textContent = '';
            feedback.classList.remove('valid', 'invalid');

            return false;
        }

        setFieldFeedback(
            confirmPasswordInput,
            'confirmPasswordFeedback',
            valid ? 'Passwords match.' : 'Passwords do not match.',
            valid
        );

        return valid;
    }

    function validateCategory() {
        const valid = mainCategory.value !== '';

        setFieldFeedback(
            mainCategory,
            'categoryFeedback',
            valid ? 'Category selected.' : 'Please select a service category.',
            valid
        );

        return valid;
    }

    // Show subcategory examples for the selected main category.
    mainCategory.addEventListener('change', function () {
        const selectedOption = mainCategory.options[
            mainCategory.selectedIndex
        ];

        if (!selectedOption || !selectedOption.dataset.subcategories) {
            categoryHelp.textContent =
                'Select a category to see the services included in it.';

            validateCategory();
            return;
        }

        let subcategories = [];

        try {
            subcategories = JSON.parse(
                selectedOption.dataset.subcategories
            );
        } catch (error) {
            console.error('Could not read category examples:', error);
        }

        if (!subcategories.length) {
            categoryHelp.textContent =
                'No service examples are available for this category.';

            validateCategory();
            return;
        }

        const heading = document.createElement('strong');
        heading.textContent =
            'Services included in ' + selectedOption.textContent.trim();

        const list = document.createElement('ul');

        subcategories.forEach(function (item) {
            const listItem = document.createElement('li');
            listItem.textContent = item.name;
            list.appendChild(listItem);
        });

        categoryHelp.replaceChildren(heading, list);
        validateCategory();
    });

    function validateProviderFields() {
        let valid = true;

        if (!validateCategory()) {
            valid = false;
        }

        const businessNameValue = businessName.value.trim();

        if (
            businessNameValue.length < 1 ||
            businessNameValue.length > 150
        ) {
            showInputError(
                businessName,
                'businessNameFeedback',
                'Please enter a business name (maximum 150 characters).'
            );
            valid = false;
        } else {
            showInputSuccess(
                businessName,
                'businessNameFeedback',
                'Looks good.'
            );
        }

        const descriptionValue = providerDescription.value.trim();

        if (
            descriptionValue.length < 30 ||
            descriptionValue.length > 2000
        ) {
            showInputError(
                providerDescription,
                'descriptionFeedback',
                'Description must contain 30 to 2000 characters.'
            );
            valid = false;
        } else {
            showInputSuccess(
                providerDescription,
                'descriptionFeedback',
                'Description looks good.'
            );
        }

        const addressValue = providerAddress.value.trim();

        if (
            addressValue.length < 1 ||
            addressValue.length > 255
        ) {
            showInputError(
                providerAddress,
                'addressFeedback',
                'Please enter your business address.'
            );
            valid = false;
        } else {
            showInputSuccess(
                providerAddress,
                'addressFeedback',
                'Address looks good.'
            );
        }

        if (!stateSelect.value) {
            showInputError(
                stateSelect,
                'stateFeedback',
                'Please select a state.'
            );
            valid = false;
        }

        if (!districtSelect.value) {
            showInputError(
                districtSelect,
                'districtFeedback',
                'Please select a district.'
            );
            valid = false;
        }

        if (!postOfficeSelect.value) {
            showInputError(
                postOfficeSelect,
                'cityFeedback',
                'Please select a city, area or post office.'
            );
            valid = false;
        }

        if (!/^[0-9]{6}$/.test(providerPincode.value)) {
            showInputError(
                pincodeDisplay,
                'pincodeFeedback',
                'Please select a valid PIN Code.'
            );
            valid = false;
        }

        return valid;
    }

    // --------------------------------------------------
    // LIVE VALIDATION EVENTS
    // --------------------------------------------------

    nameInput.addEventListener('input', validateName);
    emailInput.addEventListener('input', validateEmail);

    phoneInput.addEventListener('input', function () {
        phoneInput.value = phoneInput.value
            .replace(/\D/g, '')
            .slice(0, 10);

        validatePhone();
    });

    passwordInput.addEventListener('input', validatePassword);
    confirmPasswordInput.addEventListener('input', validateConfirmPassword);

    businessName.addEventListener('input', function () {
        const value = this.value.trim();

        if (value.length > 0 && value.length <= 150) {
            showInputSuccess(
                this,
                'businessNameFeedback',
                'Looks good.'
            );
        } else {
            showInputError(
                this,
                'businessNameFeedback',
                'Enter a business name (maximum 150 characters).'
            );
        }
    });

    providerDescription.addEventListener('input', function () {
        const value = this.value.trim();

        if (value.length >= 30 && value.length <= 2000) {
            showInputSuccess(
                this,
                'descriptionFeedback',
                'Description looks good.'
            );
        } else {
            showInputError(
                this,
                'descriptionFeedback',
                'Description must contain 30 to 2000 characters.'
            );
        }
    });

    providerAddress.addEventListener('input', function () {
        const value = this.value.trim();

        if (value.length > 0 && value.length <= 255) {
            showInputSuccess(
                this,
                'addressFeedback',
                'Address looks good.'
            );
        } else {
            showInputError(
                this,
                'addressFeedback',
                'Please enter your business address.'
            );
        }
    });

    // --------------------------------------------------
    // LOGIN VALIDATION
    // --------------------------------------------------

    loginEmail.addEventListener('input', function () {
        const value = this.value.trim();

        if (!value) {
            this.classList.remove('is-valid', 'is-invalid');

            const feedback = document.getElementById('loginEmailFeedback');
            feedback.textContent = '';
            feedback.classList.remove('valid', 'invalid');

            return;
        }

        const valid = isValidEmail(value);

        setFieldFeedback(
            this,
            'loginEmailFeedback',
            valid ? 'Email format looks valid.' : 'Enter a valid email address.',
            valid
        );
    });

    loginPassword.addEventListener('input', function () {
        if (this.value.length > 0) {
            this.classList.remove('is-invalid');

            const feedback = document.getElementById(
                'loginPasswordFeedback'
            );

            feedback.textContent = '';
            feedback.classList.remove('valid', 'invalid');
        }
    });

    // --------------------------------------------------
    // PASSWORD VISIBILITY
    // --------------------------------------------------

    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');

            if (!target || !icon) {
                return;
            }

            const showPassword = target.type === 'password';

            target.type = showPassword ? 'text' : 'password';

            icon.className = showPassword
                ? 'bi bi-eye-slash'
                : 'bi bi-eye';

            this.setAttribute(
                'aria-label',
                showPassword ? 'Hide password' : 'Show password'
            );

            this.setAttribute(
                'aria-pressed',
                showPassword ? 'true' : 'false'
            );
        });
    });


/**
 * Safely parse JSON responses from the server.
 * Removes BOM and invisible characters before parsing.
 */
async function parseServerResponse(response, requestName = 'Request') {

    const responseText = await response.text();

    // Remove BOM and invisible characters at the beginning.
    const cleanResponse = responseText.replace(
        /^[\s\uFEFF\u200B\u2060]+/,
        ''
    );

    try {
        return JSON.parse(cleanResponse);

    } catch (error) {

        console.error(requestName + ' JSON parsing failed:', error);

        console.error(
            requestName + ' HTTP status:',
            response.status
        );

        console.error(
            requestName + ' Content-Type:',
            response.headers.get('content-type')
        );

        console.error(
            requestName + ' Actual response:',
            responseText
        );

        throw error;
    }
}


    // --------------------------------------------------
    // LOGIN AJAX SUBMISSION
    // --------------------------------------------------

  // --------------------------------------------------
// LOGIN AJAX SUBMISSION
// --------------------------------------------------

loginForm.addEventListener('submit', async function (event) {

    event.preventDefault();

    const button = document.getElementById('loginButton');
    const originalText = button.innerHTML;

    const email = loginEmail.value.trim();
    const emailValid = isValidEmail(email);
    const passwordValid = loginPassword.value.length > 0;

    setFieldFeedback(
        loginEmail,
        'loginEmailFeedback',
        emailValid ? '' : 'Please enter a valid email address.',
        emailValid
    );

    setFieldFeedback(
        loginPassword,
        'loginPasswordFeedback',
        passwordValid ? '' : 'Please enter your password.',
        passwordValid
    );

    if (!emailValid || !passwordValid) {

        const firstInvalid = loginForm.querySelector('.is-invalid');

        if (firstInvalid) {
            firstInvalid.focus();
        }

        return;
    }

    button.disabled = true;
    button.textContent = 'Signing in...';

    hideMessage();

    try {

        const response = await fetch(appUrl + '/login', {
            method: 'POST',
            body: new FormData(loginForm),
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        const result = await parseServerResponse(
            response,
            'Login'
        );

        if (!response.ok || !result.success) {

            showMessage(
                result.message || 'Unable to log in. Please try again.',
                false
            );

            return;
        }

        showMessage(
            result.message || 'Login successful!',
            true
        );

        if (result.redirect) {
            window.location.assign(result.redirect);
        }

    } catch (error) {

        console.error('Login error:', error);

        showMessage(
            'We could not process the login response. Please try again.',
            false
        );

    } finally {

        button.disabled = false;
        button.innerHTML = originalText;
    }
});
    // --------------------------------------------------
    // RESET REGISTRATION FORM AFTER SUCCESS
    // --------------------------------------------------

    function resetRegistrationForm() {
        registerForm.reset();

        updateAccountType();
        clearProviderLocationValues();

        resetLocationSelect(
            districtSelect,
            'Select a state first'
        );

        resetLocationSelect(
            postOfficeSelect,
            'Select a district first'
        );

        districtSelect.disabled = true;
        postOfficeSelect.disabled = true;

        if (hasSelect2) {
            jQuery(districtSelect).trigger('change.select2');
            jQuery(postOfficeSelect).trigger('change.select2');
        }

        registerForm.querySelectorAll('.is-valid, .is-invalid')
            .forEach(function (field) {
                field.classList.remove('is-valid', 'is-invalid');
            });

        registerForm.querySelectorAll('.field-feedback')
            .forEach(function (feedback) {
                feedback.textContent = '';
                feedback.classList.remove('valid', 'invalid');
            });

        document.querySelectorAll('.password-rule')
            .forEach(function (rule) {
                rule.classList.remove('valid', 'invalid');

                const icon = rule.querySelector('i');

                if (icon) {
                    icon.className = 'bi bi-circle';
                }
            });

        document.querySelectorAll('.toggle-password')
            .forEach(function (button) {
                const target = document.getElementById(button.dataset.target);
                const icon = button.querySelector('i');

                if (target) {
                    target.type = 'password';
                }

                if (icon) {
                    icon.className = 'bi bi-eye';
                }

                button.setAttribute('aria-label', 'Show password');
                button.setAttribute('aria-pressed', 'false');
            });

        categoryHelp.textContent =
            'Select a category to see the services included in it.';
    }

    // --------------------------------------------------
    // REGISTRATION AJAX SUBMISSION
    // --------------------------------------------------

   // --------------------------------------------------
// REGISTRATION AJAX SUBMISSION
// --------------------------------------------------

registerForm.addEventListener('submit', async function (event) {

    event.preventDefault();

    const button = document.getElementById('registerButton');
    const originalText = button.innerHTML;

    const selectedAccount = document.querySelector(
        'input[name="account_type"]:checked'
    );

    const selectedType = selectedAccount
        ? selectedAccount.value
        : '';

    // Validate all registration fields.
    const nameValid = validateName();
    const emailValid = validateEmail();
    const phoneValid = validatePhone();
    const passwordValid = validatePassword();
    const confirmValid = validateConfirmPassword();

    const providerValid = selectedType !== 'provider'
        ? true
        : validateProviderFields();

    if (
        !nameValid ||
        !emailValid ||
        !phoneValid ||
        !passwordValid ||
        !confirmValid ||
        !providerValid
    ) {

        showRegistrationError(
            'Some required information is missing or incorrect. Please review the highlighted fields and try again.'
        );

        focusFirstInvalidField();

        return;
    }

    button.disabled = true;
    button.textContent = 'Creating account...';

    hideMessage();

    try {

        const response = await fetch(registerForm.action, {
            method: 'POST',
            body: new FormData(registerForm),
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        // Prevent unexpected redirects.
        if (response.redirected) {

            console.error(
                'Registration was redirected to:',
                response.url
            );

            showRegistrationError(
                'The server redirected your registration request instead of returning a confirmation. Please refresh the page and check whether your account was created.'
            );

            return;
        }

        // Parse the response using the common JSON parser.
        const result = await parseServerResponse(
            response,
            'Registration'
        );

        if (!response.ok || !result.success) {

            const message = result.message ||
                'Unable to create your account. Please check your details and try again.';

            showRegistrationError(message);

            const lowerMessage = message.toLowerCase();

            if (lowerMessage.includes('email')) {

                showInputError(
                    emailInput,
                    'emailFeedback',
                    message
                );

            } else if (
                lowerMessage.includes('mobile') ||
                lowerMessage.includes('phone')
            ) {

                showInputError(
                    phoneInput,
                    'phoneFeedback',
                    message
                );
            }

            focusFirstInvalidField();

            return;
        }

        // Registration was successful.
        const successDescription = document.getElementById(
            'registrationSuccessMessage'
        );

        if (result.email_sent === true) {

            if (selectedType === 'provider') {

                successDescription.textContent =
                    'Your provider application has been submitted successfully. ' +
                    'A verification email has been sent to your inbox. ' +
                    'Please verify your email address before logging in. ' +
                    'Your provider application will then await admin review.';

            } else {

                successDescription.textContent =
                    'Your customer account has been created successfully. ' +
                    'A verification email has been sent to your inbox. ' +
                    'Please verify your email address before logging in to Servora.';
            }

        } else {

            successDescription.textContent =
                result.message ||
                'Your account was created, but the verification email could not be sent. Please try again later.';
        }

        // Display the success modal.
        successModal.classList.add('show');

        successModal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        // Reset the registration form.
        resetRegistrationForm();

    } catch (error) {

        console.error('Registration error:', error);

        showRegistrationError(
            'We could not read the server response. Your account may already have been created. Please check your email before trying to register again.'
        );

    } finally {

        button.disabled = false;
        button.innerHTML = originalText;
    }
});


// Remove whitespace and BOM characters from the beginning.
const cleanResponse = responseText.replace(/^[\s\uFEFF]+/, '');

let result;

try {
    result = JSON.parse(cleanResponse);
} catch (error) {
    console.error('Registration JSON parsing error:', error);
    console.error('Actual registration response:', responseText);
    console.error('Cleaned registration response:', cleanResponse);

    showRegistrationError(
        'The server returned an invalid response. Please try again later.'
    );

    return;
}

            if (!response.ok || !result.success) {
                const message = result.message ||
                    'Unable to create your account. Please check your details and try again.';

                showRegistrationError(message);

                const lowerMessage = message.toLowerCase();

                if (lowerMessage.includes('email')) {
                    showInputError(
                        emailInput,
                        'emailFeedback',
                        message
                    );
                } else if (
                    lowerMessage.includes('mobile') ||
                    lowerMessage.includes('phone')
                ) {
                    showInputError(
                        phoneInput,
                        'phoneFeedback',
                        message
                    );
                }

                focusFirstInvalidField();
                return;
            }

            // Registration succeeds without automatically logging in.

// Registration succeeds without automatically logging in.
const successDescription = document.getElementById(
    'registrationSuccessMessage'
);

if (result.email_sent === true) {

    if (selectedType === 'provider') {
        successDescription.textContent =
            'Your provider application has been submitted successfully. ' +
            'A verification email has been sent to your inbox. ' +
            'Please verify your email address before logging in. ' +
            'Your provider application will then await admin review.';
    } else {
        successDescription.textContent =
            'Your customer account has been created successfully. ' +
            'A verification email has been sent to your inbox. ' +
            'Please verify your email address before logging in to Servora.';
    }

} else {

    successDescription.textContent =
        result.message ||
        'Your account was created, but the verification email could not be sent. Please try again later.';
}

successModal.classList.add('show');
successModal.setAttribute('aria-hidden', 'false');
document.body.style.overflow = 'hidden';

resetRegistrationForm();

        } catch (error) {
            console.error('Registration error:', error);

            showRegistrationError(
                'We could not complete your registration because of a connection or server error. Your account has not been confirmed. Please try again.'
            );

        } finally {
            button.disabled = false;
            button.innerHTML = originalText;
        }
    });

    // --------------------------------------------------
    // INITIAL SCREEN
    // --------------------------------------------------

    const initialTab = <?= json_encode($activeTab) ?>;

    if (initialTab === 'register') {
        loginPanel.style.display = 'none';
        registerPanel.style.display = 'block';

        authHeading.textContent = 'Create your account';
        authDescription.textContent =
            'Create an account to get started with Servora.';
    } else {
        registerPanel.style.display = 'none';
        loginPanel.style.display = 'block';

        authHeading.textContent = 'Welcome back';
        authDescription.textContent =
            'Sign in to manage your bookings, services and reviews.';
    }


    // Display password reset result after returning to login.
    const passwordResetStatus = new URLSearchParams(
        window.location.search
    ).get('password_reset');

    if (passwordResetStatus === 'success') {
        showMessage(
            'Your password has been reset successfully. You can now log in to Servora.',
            true
        );
    }

    // Display email verification result after returning to login.
    const verificationStatus = new URLSearchParams(
        window.location.search
    ).get('verified');

    if (verificationStatus === 'success') {
        showMessage(
            'Your email address has been verified successfully. You can now log in to Servora.',
            true
        );
    } else if (verificationStatus === 'invalid') {
        showMessage(
            'This verification link is invalid or has expired. Please request a new verification email.',
            false
        );
    } else if (verificationStatus === 'error') {
        showMessage(
            'We could not verify your email address because of a server error. Please try again later.',
            false
        );
    }

});
</script>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
