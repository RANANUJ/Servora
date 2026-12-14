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
   <div class="auth-container auth-container--<?= htmlspecialchars($activeTab, ENT_QUOTES, 'UTF-8') ?>">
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
                     <?= $activeTab !== 'login' ? 'hidden' : '' ?>>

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
     <?= $activeTab !== 'register' ? 'hidden' : '' ?>>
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
                               <small class="input-hint">30–2000 characters.</small>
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
                   <!-- PASSWORD SECTION -->
<div class="form-section password-section">

    <h3>Set your password</h3>
    <p class="section-description">
        Choose a password to keep your account secure.
    </p>

    <div class="password-fields-grid">

        <!-- Password -->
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
        </div>

        <!-- Confirm Password -->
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

    <!-- Full-width password checklist -->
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



/* =========================================================
   SERVORA AUTHENTICATION PAGE
   Login | Registration | Customer | Service Provider
========================================================= */

/* -------------------------
   1. GLOBAL AUTHENTICATION
------------------------- */
/* Never display an inactive authentication panel. */
.auth-form-panel[hidden] {
    display: none !important;
}


.auth-page,
.auth-page * {
    box-sizing: border-box;
}

.auth-page {
    --servora-red: #D21216;
    --servora-red-dark: #AC1014;
    --servora-navy: #0E1A30;
    --servora-bg: #F4F2EE;
    --servora-muted: #778092;
    --servora-border: #E6E8ED;
    --servora-input-bg: #FAFAFB;

    width: 100%;
    min-height: calc(100vh - 80px);

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 45px 20px 55px;

    background:
        radial-gradient(
            circle at 8% 10%,
            rgba(210, 18, 22, 0.055),
            transparent 32%
        ),
        radial-gradient(
            circle at 92% 90%,
            rgba(14, 26, 48, 0.06),
            transparent 35%
        ),
        var(--servora-bg);
}

/* -------------------------
   2. MAIN AUTHENTICATION CARD
------------------------- */

.auth-container {
    width: 100%;
    max-width: 620px;
    margin: 0 auto;
}

.auth-card {
    width: 100%;
    padding: 40px 42px;

    background: #FFFFFF;

    border: 1px solid rgba(14, 26, 48, 0.07);
    border-radius: 18px;

    box-shadow:
        0 20px 60px rgba(14, 26, 48, 0.07),
        0 4px 14px rgba(14, 26, 48, 0.035);
}

/* -------------------------
   3. AUTHENTICATION HEADING
------------------------- */

.auth-heading {
    margin-bottom: 30px;
    text-align: center;
}

.auth-eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 7px 14px;
    margin-bottom: 15px;

    border: 1px solid rgba(210, 18, 22, 0.15);
    border-radius: 30px;

    background: #FFF3F3;
    color: var(--servora-red);

    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.auth-heading h1 {
    margin: 0 0 10px;

    color: var(--servora-navy);

    font-size: clamp(25px, 4vw, 32px);
    font-weight: 800;
    line-height: 1.25;
    letter-spacing: -0.8px;
}

.auth-heading p {
    max-width: 420px;
    margin: 0 auto;

    color: var(--servora-muted);

    font-size: 13px;
    line-height: 1.7;
}

/* -------------------------
   4. FORM PANELS
------------------------- */

.auth-form-panel {
    width: 100%;
    min-width: 0;
}

.auth-form-panel form {
    width: 100%;
}

.auth-form-panel .form-group {
    margin-bottom: 19px;
}

.auth-form-panel label,
.auth-form-panel .form-label {
    display: block;

    margin-bottom: 8px;

    color: var(--servora-navy);

    font-size: 12px;
    font-weight: 700;
}

.auth-form-panel label .required,
.auth-form-panel .required {
    color: var(--servora-red);
}

/* -------------------------
   5. INPUT FIELDS
------------------------- */

.auth-form-panel input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
.auth-form-panel select,
.auth-form-panel textarea {
    width: 100%;
    min-height: 47px;

    padding: 11px 14px;

    border: 1px solid var(--servora-border);
    border-radius: 8px;

    outline: none;

    background: var(--servora-input-bg);
    color: var(--servora-navy);

    font-family: inherit;
    font-size: 13px;

    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        background .2s ease;
}

.auth-form-panel textarea {
    min-height: 100px;
    resize: vertical;
}

.auth-form-panel input::placeholder,
.auth-form-panel textarea::placeholder {
    color: #A4AAB5;
    opacity: 1;
}

.auth-form-panel input:focus,
.auth-form-panel select:focus,
.auth-form-panel textarea:focus {
    border-color: var(--servora-red);

    background: #FFFFFF;

    box-shadow: 0 0 0 3px rgba(210, 18, 22, 0.09);
}

.auth-form-panel input:disabled,
.auth-form-panel select:disabled,
.auth-form-panel textarea:disabled {
    background: #F1F2F4;
    cursor: not-allowed;
}

/* -------------------------
   6. INPUT VALIDATION
------------------------- */

.auth-form-panel .is-invalid,
.auth-form-panel input.is-invalid,
.auth-form-panel select.is-invalid,
.auth-form-panel textarea.is-invalid {
    border-color: #DC3545 !important;
    background-color: #FFF8F8;
}

.auth-form-panel .is-valid,
.auth-form-panel input.is-valid,
.auth-form-panel select.is-valid,
.auth-form-panel textarea.is-valid {
    border-color: #198754 !important;
}

.auth-form-panel .invalid-feedback,
.auth-form-panel .error-message {
    display: block;

    margin-top: 6px;

    color: #DC3545;

    font-size: 11px;
    line-height: 1.5;
}

.auth-form-panel .valid-feedback {
    display: block;

    margin-top: 6px;

    color: #198754;

    font-size: 11px;
}

/* -------------------------
   7. PASSWORD FIELDS
------------------------- */

.auth-form-panel .password-wrapper,
.auth-form-panel .password-input-wrapper {
    position: relative;
    width: 100%;
}

.auth-form-panel .password-wrapper input,
.auth-form-panel .password-input-wrapper input {
    padding-right: 48px;
}

.auth-form-panel .password-toggle,
.auth-form-panel .toggle-password {
    position: absolute;
    top: 50%;
    right: 13px;

    display: flex;
    align-items: center;
    justify-content: center;

    transform: translateY(-50%);

    border: 0;
    background: transparent;

    color: #8991A0;

    cursor: pointer;
}

.auth-form-panel .password-toggle:hover,
.auth-form-panel .toggle-password:hover {
    color: var(--servora-red);
}

/* -------------------------
   8. CHECKBOXES
------------------------- */

.auth-form-panel input[type="checkbox"] {
    width: 15px;
    height: 15px;

    accent-color: var(--servora-red);

    cursor: pointer;
}

.auth-form-panel .form-check {
    display: flex;
    align-items: flex-start;
    gap: 9px;

    margin-top: 12px;
}

.auth-form-panel .form-check label {
    margin: 0;

    color: #667085;

    font-size: 11px;
    font-weight: 500;
    line-height: 1.6;
}

/* -------------------------
   9. ACCOUNT TYPE SELECTION
------------------------- */

.account-type-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;

    margin-bottom: 24px;
}

.account-type-card {
    position: relative;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    min-height: 115px;
    padding: 17px 12px;

    border: 1px solid var(--servora-border);
    border-radius: 11px;

    background: #FFFFFF;

    text-align: center;

    cursor: pointer;

    transition:
        border-color .2s ease,
        background .2s ease,
        box-shadow .2s ease,
        transform .2s ease;
}

.account-type-card:hover {
    border-color: rgba(210, 18, 22, 0.45);
    background: #FFFAFA;
    transform: translateY(-2px);
}

.account-type-card.active,
.account-type-card.selected,
.account-type-card:has(input:checked) {
    border-color: var(--servora-red);
    background: #FFF5F5;

    box-shadow: 0 0 0 3px rgba(210, 18, 22, 0.07);
}

.account-type-card input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.account-type-card .account-icon {
    margin-bottom: 10px;

    color: var(--servora-red);

    font-size: 25px;
}

.account-type-card h4 {
    margin: 0 0 5px;

    color: var(--servora-navy);

    font-size: 13px;
    font-weight: 800;
}

.account-type-card p {
    margin: 0;

    color: var(--servora-muted);

    font-size: 10px;
    line-height: 1.5;
}

/* -------------------------
   10. PROVIDER SECTION
------------------------- */

.provider-section {
    width: 100%;
    padding: 20px;

    margin-top: 20px;
    margin-bottom: 20px;

    border: 1px solid #ECEEF2;
    border-radius: 11px;

    background: #FAFAFB;
}

.provider-section h3,
.provider-section h4 {
    color: var(--servora-navy);
    font-weight: 800;
}

.provider-section h3 {
    margin: 0 0 16px;
    font-size: 15px;
}

.provider-section h4 {
    margin: 0 0 12px;
    font-size: 13px;
}

.provider-section.d-none {
    display: none !important;
}

/* -------------------------
   11. FORM SECTIONS
------------------------- */

.form-section {
    padding-top: 20px;
    margin-top: 20px;

    border-top: 1px solid #ECEEF2;
}

.form-section:first-child {
    padding-top: 0;
    margin-top: 0;
    border-top: 0;
}

.form-section-title {
    display: flex;
    align-items: center;
    gap: 9px;

    margin-bottom: 17px;

    color: var(--servora-navy);

    font-size: 14px;
    font-weight: 800;
}

.form-section-title i,
.form-section-title svg {
    color: var(--servora-red);
}

/* -------------------------
   12. GRID LAYOUTS
------------------------- */

.auth-form-panel .row {
    --bs-gutter-x: 14px;
    --bs-gutter-y: 0px;
}

/* -------------------------
   13. SELECT2 LOCATION FIELDS
------------------------- */

.auth-form-panel .select2-container {
    width: 100% !important;
}

.auth-form-panel .select2-container--default .select2-selection--single {
    height: 47px;

    border: 1px solid var(--servora-border);
    border-radius: 8px;

    background: var(--servora-input-bg);
}

.auth-form-panel .select2-container--default .select2-selection--single
.select2-selection__rendered {
    padding-left: 14px;
    padding-right: 35px;

    color: var(--servora-navy);

    font-size: 13px;
    line-height: 45px;
}

.auth-form-panel .select2-container--default .select2-selection--single
.select2-selection__placeholder {
    color: #A4AAB5;
}

.auth-form-panel .select2-container--default .select2-selection--single
.select2-selection__arrow {
    height: 45px;
    right: 9px;
}

.select2-dropdown {
    border: 1px solid var(--servora-border);
    border-radius: 8px;

    overflow: hidden;

    box-shadow: 0 10px 30px rgba(14, 26, 48, 0.1);
}

.select2-container--default .select2-results__option {
    padding: 10px 13px;

    color: var(--servora-navy);
    font-size: 12px;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: var(--servora-red);
    color: #FFFFFF;
}

.select2-container--default .select2-search--dropdown .select2-search__field {
    padding: 9px;

    border: 1px solid var(--servora-border);
    border-radius: 6px;

    outline: none;
}

/* -------------------------
   14. PASSWORD REQUIREMENTS
------------------------- */

.password-requirements {
    padding: 13px 14px;
    margin-top: 10px;

    border: 1px solid #ECEEF2;
    border-radius: 8px;

    background: #FAFAFB;
}

.password-requirements p {
    margin: 0 0 8px;

    color: var(--servora-navy);

    font-size: 11px;
    font-weight: 700;
}

.password-requirements ul {
    padding: 0;
    margin: 0;

    list-style: none;
}

.password-requirements li {
    margin-bottom: 5px;

    color: var(--servora-muted);

    font-size: 10px;
}

.password-requirements li:last-child {
    margin-bottom: 0;
}

.password-requirements li.valid {
    color: #198754;
}

/* -------------------------
   15. SUBMIT BUTTON
------------------------- */

.auth-submit {
    width: 100%;
    min-height: 49px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    padding: 13px 18px;
    margin-top: 22px;

    border: none;
    border-radius: 8px;

    background: var(--servora-red);
    color: #FFFFFF;

    font-family: inherit;
    font-size: 13px;
    font-weight: 800;

    cursor: pointer;

    transition:
        background .2s ease,
        transform .2s ease,
        box-shadow .2s ease;
}

.auth-submit:hover {
    background: var(--servora-red-dark);

    box-shadow: 0 6px 17px rgba(210, 18, 22, 0.19);

    transform: translateY(-1px);
}

.auth-submit:active {
    transform: translateY(0);
}

.auth-submit:disabled {
    opacity: .65;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* -------------------------
   16. FORGOT PASSWORD
------------------------- */

.auth-forgot,
.forgot-password {
    display: block;

    color: var(--servora-red);

    font-size: 11px;
    font-weight: 700;

    text-decoration: none;
}

.auth-forgot:hover,
.forgot-password:hover {
    color: var(--servora-red-dark);
    text-decoration: underline;
}

/* -------------------------
   17. LOGIN / REGISTER SWITCH
------------------------- */

.auth-switch {
    margin-top: 24px;

    color: var(--servora-muted);

    font-size: 12px;
    line-height: 1.7;

    text-align: center;
}

.auth-switch a {
    color: var(--servora-red);
    font-weight: 800;

    text-decoration: none;
}

.auth-switch a:hover {
    text-decoration: underline;
}

/* -------------------------
   18. BACK TO HOME
------------------------- */

.auth-back {
    padding-top: 20px;
    margin-top: 25px;

    border-top: 1px solid #ECEEF2;

    text-align: center;
}

.auth-back a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    color: var(--servora-muted);

    font-size: 11px;
    font-weight: 700;

    text-decoration: none;

    transition: color .2s ease;
}

.auth-back a:hover {
    color: var(--servora-red);
}

/* -------------------------
   19. SUCCESS / ERROR MESSAGES
------------------------- */

.auth-message {
    padding: 13px 15px;
    margin-bottom: 19px;

    border-radius: 8px;

    font-size: 12px;
    line-height: 1.6;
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

.auth-message.warning {
    border: 1px solid #FFE69C;
    background: #FFF8E1;
    color: #856404;
}

/* -------------------------
   20. BOOTSTRAP ALERTS
------------------------- */

.auth-card .alert {
    padding: 12px 14px;

    border-radius: 8px;

    font-size: 12px;
    line-height: 1.6;
}

/* -------------------------
   21. MODALS
------------------------- */

.auth-page .modal-content {
    border: none;
    border-radius: 15px;

    box-shadow: 0 20px 65px rgba(14, 26, 48, 0.2);
}

.auth-page .modal-header {
    padding: 20px 22px;

    border-bottom: 1px solid #ECEEF2;
}

.auth-page .modal-title {
    color: var(--servora-navy);

    font-size: 17px;
    font-weight: 800;
}

.auth-page .modal-body {
    padding: 22px;

    color: #596273;

    font-size: 13px;
    line-height: 1.7;
}

.auth-page .modal-footer {
    padding: 15px 22px;

    border-top: 1px solid #ECEEF2;
}

.auth-page .modal-footer .btn-primary {
    border-color: var(--servora-red);
    background: var(--servora-red);
}

.auth-page .modal-footer .btn-primary:hover {
    border-color: var(--servora-red-dark);
    background: var(--servora-red-dark);
}

/* -------------------------
   22. FORM HELP TEXT
------------------------- */

.auth-form-panel small,
.auth-form-panel .form-text,
.auth-form-panel .text-muted {
    color: var(--servora-muted);

    font-size: 10px;
    line-height: 1.6;
}

.auth-form-panel .form-text {
    margin-top: 6px;
}

/* -------------------------
   23. LINKS
------------------------- */

.auth-page a {
    transition: color .2s ease;
}

/* -------------------------
   24. RESPONSIVE - TABLETS
------------------------- */

@media (max-width: 768px) {

    .auth-page {
        min-height: calc(100vh - 65px);
        padding: 35px 18px 45px;
    }

    .auth-container {
        max-width: 560px;
    }

    .auth-card {
        padding: 34px 30px;
    }

}

/* -------------------------
   25. RESPONSIVE - MOBILE
------------------------- */

@media (max-width: 576px) {

    .auth-page {
        min-height: auto;
        padding: 25px 14px 35px;
    }

    .auth-container {
        max-width: 100%;
    }

    .auth-card {
        padding: 27px 20px;
        border-radius: 13px;
    }

    .auth-heading {
        margin-bottom: 24px;
    }

    .auth-heading h1 {
        font-size: 25px;
    }

    .auth-heading p {
        font-size: 12px;
    }

    .auth-eyebrow {
        font-size: 9px;
    }

    .auth-form-panel .form-group {
        margin-bottom: 16px;
    }

    .auth-form-panel input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
    .auth-form-panel select,
    .auth-form-panel textarea {
        font-size: 12px;
    }

    .provider-section {
        padding: 15px;
    }

    .account-type-grid {
        gap: 9px;
    }

    .account-type-card {
        min-height: 105px;
        padding: 13px 8px;
    }

}

/* -------------------------
   26. RESPONSIVE - SMALL PHONES
------------------------- */

@media (max-width: 380px) {

    .auth-page {
        padding: 18px 10px 25px;
    }

    .auth-card {
        padding: 23px 15px;
    }

    .auth-heading h1 {
        font-size: 23px;
    }

    .account-type-card h4 {
        font-size: 11px;
    }

    .account-type-card p {
        font-size: 9px;
    }

    .auth-submit {
        min-height: 46px;
        font-size: 12px;
    }

}

/* -------------------------
   27. ACCESSIBILITY
------------------------- */

.auth-page button:focus-visible,
.auth-page a:focus-visible,
.auth-page input:focus-visible,
.auth-page select:focus-visible,
.auth-page textarea:focus-visible {
    outline: 3px solid rgba(210, 18, 22, 0.22);
    outline-offset: 2px;
}

/* -------------------------
   28. REDUCED MOTION
------------------------- */

@media (prefers-reduced-motion: reduce) {

    .auth-page *,
    .auth-page *::before,
    .auth-page *::after {
        scroll-behavior: auto !important;
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }

}


/* =========================================================
   SERVORA CUSTOM REGISTRATION MODALS
========================================================= */

/* Hide both modals by default */
.registration-modal {
    display: none !important;

    position: fixed;
    inset: 0;

    z-index: 99999;

    width: 100%;
    height: 100%;

    align-items: center;
    justify-content: center;

    padding: 20px;

    background: rgba(14, 26, 48, 0.65);

    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}

/* Show modal only when JavaScript adds the show class */
.registration-modal.show {
    display: flex !important;
}

/* Modal dialog content */
.registration-modal > div,
.registration-modal .registration-modal-content,
.registration-modal .modal-content {
    position: relative;

    width: 100%;
    max-width: 440px;

    max-height: 90vh;
    overflow-y: auto;

    padding: 32px 28px;

    border: 1px solid rgba(14, 26, 48, 0.06);
    border-radius: 16px;

    background: #FFFFFF;

    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.2);

    animation: servoraModalAppear .25s ease;
}

/* Modal heading */
.registration-modal h2,
.registration-modal h3,
.registration-modal .modal-title {
    margin-bottom: 12px;

    color: #0E1A30;

    font-size: 21px;
    font-weight: 800;
}

/* Modal description */
.registration-modal p {
    color: #778092;

    font-size: 13px;
    line-height: 1.7;
}

/* Close button */
.registration-modal button {
    cursor: pointer;
}

/* Login Now link */
.registration-modal a {
    color: #D21216;
    font-weight: 700;
    text-decoration: none;
}

.registration-modal a:hover {
    color: #AC1014;
    text-decoration: underline;
}

/* Modal animation */
@keyframes servoraModalAppear {
    from {
        opacity: 0;
        transform: translateY(12px) scale(.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Mobile modal */
@media (max-width: 480px) {
    .registration-modal {
        padding: 15px;
    }

    .registration-modal > div,
    .registration-modal .registration-modal-content,
    .registration-modal .modal-content {
        padding: 25px 20px;
    }

    .registration-modal h2,
    .registration-modal h3,
    .registration-modal .modal-title {
        font-size: 19px;
    }
}


/* =========================================================
   SERVORA AUTH PAGE — COMPACT RESPONSIVE LAYOUT
   Keeps existing HTML and JavaScript functionality.
========================================================= */

/* Main page */
.auth-page {
    min-height: calc(100vh - 80px);
    min-height: calc(100svh - 80px);
    padding: 16px 20px;
    align-items: center;
}

/* Wider desktop card */
.auth-container {
    width: 100%;
    max-width: 960px;
}

.auth-card {
    padding: 25px 30px;
    border-radius: 16px;
}

/* Compact heading */
.auth-heading {
    margin-bottom: 17px;
}

.auth-eyebrow {
    padding: 5px 12px;
    margin-bottom: 8px;
    font-size: 9px;
}

.auth-heading h1 {
    margin-bottom: 5px;
    font-size: clamp(23px, 2.5vw, 29px);
}

.auth-heading p {
    font-size: 12px;
    line-height: 1.45;
}

/* Actual form field spacing */
.auth-form-panel .auth-form-group {
    min-width: 0;
    margin-bottom: 11px;
}

.auth-form-panel label {
    margin-bottom: 5px;
    font-size: 11px;
}

.auth-form-panel input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
.auth-form-panel select,
.auth-form-panel textarea {
    min-height: 39px;
    padding: 8px 11px;
    border-radius: 7px;
    font-size: 12px;
}

.auth-form-panel textarea {
    min-height: 65px;
}

/* Account type cards */
.account-type-grid {
    gap: 10px;
    margin-bottom: 12px;
}

.account-type-option {
    display: block;
    position: relative;
    min-width: 0;
    margin: 0;
    cursor: pointer;
}

.account-type-card {
    min-height: 72px;
    padding: 9px;
    gap: 3px;
}

.account-type-card > i {
    color: #D21216;
    font-size: 19px;
}

.account-type-card strong {
    color: #0E1A30;
    font-size: 12px;
}

.account-type-card small {
    color: #778092;
    font-size: 10px;
}

/* Correct selected-card styling.
   The radio input is a sibling of the card, not inside it. */
.account-type-option:has(input:checked) .account-type-card {
    border-color: #D21216;
    background: #FFF5F5;
    box-shadow: 0 0 0 2px rgba(210, 18, 22, 0.07);
}

/* Compact sections */
.form-section {
    padding-top: 13px;
    margin-top: 13px;
}

.form-section h3 {
    margin-bottom: 4px;
    color: #0E1A30;
    font-size: 13px;
    font-weight: 800;
}

.form-section .section-description {
    margin-bottom: 10px;
    color: #778092;
    font-size: 11px;
    line-height: 1.4;
}

/* Personal information: two columns */
#registerForm > .form-section:nth-of-type(2) {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    column-gap: 15px;
    align-items: start;
}

#registerForm > .form-section:nth-of-type(2) > h3,
#registerForm > .form-section:nth-of-type(2) > .section-description {
    grid-column: 1 / -1;
}

/* Full-width name field */
#registerForm > .form-section:nth-of-type(2) > .auth-form-group:first-of-type {
    grid-column: 1 / -1;
}

/* Password section: two columns */
.password-section {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    column-gap: 15px;
    align-items: start;
}

.password-section > h3,
.password-section > .section-description {
    grid-column: 1 / -1;
}

/* Compact password requirements */
.password-requirements {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 5px 10px;
    padding: 8px 10px;
    margin-top: 7px;
}

.password-requirements .password-rule {
    margin: 0;
    font-size: 9px;
    line-height: 1.4;
}

.password-requirements .password-rule i {
    margin-right: 3px;
}

/* Password and eye icon */
.auth-form-panel .password-input-wrapper input {
    padding-right: 40px;
}

.auth-form-panel .toggle-password {
    right: 10px;
    font-size: 13px;
}

/* Phone input */
.phone-input-wrapper {
    display: flex;
    align-items: stretch;
    width: 100%;
}

.phone-input-wrapper .phone-prefix {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 43px;
    padding: 0 8px;
    border: 1px solid #E6E8ED;
    border-right: 0;
    border-radius: 7px 0 0 7px;
    background: #F1F2F4;
    color: #0E1A30;
    font-size: 12px;
}

.phone-input-wrapper input {
    min-width: 0;
    border-radius: 0 7px 7px 0 !important;
}

/* Provider section */
.provider-section {
    padding: 13px;
    margin-top: 12px;
    margin-bottom: 12px;
}

.provider-section > .form-section {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    column-gap: 13px;
    align-items: start;
}

.provider-section > .form-section > h3,
.provider-section > .form-section > .section-description,
.provider-section > .form-section > .provider-note {
    grid-column: 1 / -1;
}

.provider-section > .form-section > .auth-form-group {
    min-width: 0;
}

.provider-section textarea {
    min-height: 65px;
}

.provider-section .category-help {
    font-size: 10px;
    line-height: 1.4;
}

.provider-note {
    margin-bottom: 10px;
    padding: 9px 11px;
    font-size: 10px;
    line-height: 1.5;
}

/* Location selects */
.auth-form-panel .select2-container--default .select2-selection--single {
    height: 39px;
}

.auth-form-panel .select2-container--default .select2-selection--single
.select2-selection__rendered {
    padding-left: 11px;
    font-size: 12px;
    line-height: 37px;
}

.auth-form-panel .select2-container--default .select2-selection--single
.select2-selection__arrow {
    height: 37px;
}

/* Feedback and hints take only the space they need */
.field-feedback:empty,
.input-hint:empty {
    display: none;
}

.auth-form-panel .field-feedback {
    display: block;
    margin-top: 3px;
    font-size: 10px;
    line-height: 1.35;
}

.auth-form-panel .field-feedback:empty {
    display: none;
}

/* Submit buttons */
.auth-submit {
    min-height: 42px;
    padding: 9px 15px;
    margin-top: 10px;
    font-size: 12px;
}

/* Login form */
#loginPanel {
    max-width: 470px;
    margin: 0 auto;
}

#loginPanel .auth-form-group {
    margin-bottom: 13px;
}

#loginPanel .text-end {
    margin-bottom: 10px !important;
}

/* Bottom links */
.auth-switch {
    margin-top: 13px;
    font-size: 11px;
}

.auth-back {
    padding-top: 12px;
    margin-top: 13px;
}

/* Remove empty validation spacing */
.auth-message:empty {
    display: none !important;
}

/* =========================================================
   LAPTOPS AND SMALL DESKTOP SCREENS
========================================================= */

@media (min-width: 769px) and (max-width: 1200px) {
    .auth-container {
        max-width: 900px;
    }

    .auth-card {
        padding: 21px 25px;
    }

    .auth-page {
        padding: 12px 16px;
    }
}

/* Short desktop screens */
@media (min-width: 769px) and (max-height: 800px) {
    .auth-page {
        align-items: flex-start;
        padding-top: 10px;
        padding-bottom: 10px;
    }

    .auth-card {
        padding-top: 17px;
        padding-bottom: 17px;
    }

    .auth-heading {
        margin-bottom: 10px;
    }

    .form-section {
        padding-top: 9px;
        margin-top: 9px;
    }

    .auth-form-panel .auth-form-group {
        margin-bottom: 8px;
    }

    .auth-switch,
    .auth-back {
        margin-top: 9px;
    }
}

/* =========================================================
   TABLETS
========================================================= */

@media (max-width: 768px) {
    .auth-page {
        min-height: auto;
        padding: 24px 16px 30px;
        align-items: flex-start;
    }

    .auth-container {
        max-width: 620px;
    }

    .auth-card {
        padding: 24px;
    }

    #registerForm > .form-section:nth-of-type(2),
    .password-section,
    .provider-section > .form-section {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 576px) {
    .auth-page {
        padding: 17px 11px 24px;
    }

    .auth-card {
        padding: 21px 16px;
        border-radius: 12px;
    }

    .auth-heading {
        margin-bottom: 16px;
    }

    .auth-heading h1 {
        font-size: 24px;
    }

    .account-type-grid {
        gap: 8px;
    }

    .account-type-card {
        min-height: 76px;
        padding: 8px 5px;
    }

    #registerForm > .form-section:nth-of-type(2),
    .password-section,
    .provider-section > .form-section {
        grid-template-columns: minmax(0, 1fr);
    }

    #registerForm > .form-section:nth-of-type(2) > *,
    .password-section > *,
    .provider-section > .form-section > * {
        grid-column: 1 !important;
    }

    .password-requirements {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .provider-section {
        padding: 11px;
    }

    .auth-form-panel textarea {
        min-height: 75px;
    }
}

/* Very small phones */
@media (max-width: 380px) {
    .auth-card {
        padding: 18px 13px;
    }

    .account-type-card strong {
        font-size: 10px;
    }

    .password-requirements {<div class="auth-container">
        grid-template-columns: 1fr;
    }
}

/* =========================================
   SERVORA AUTHENTICATION UI - FINAL OVERRIDE
   ========================================= */

:root {
    --auth-red: #D32F2F;
    --auth-red-hover: #B92323;
    --auth-navy: #0E1A30;
    --auth-muted: #718096;
    --auth-border: #E2E8F0;
    --auth-soft-red: #FFF5F4;
}

/* Page layout */
.auth-page {
    min-height: calc(100vh - 80px);
    padding: 42px 18px;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    background: #F4F2EE;
}

.auth-container {
    width: 100%;
    margin: 0 auto;
}

/* Different widths for login and registration */
.auth-container--login {
    max-width: 440px;
}

.auth-container--register {
    max-width: 580px;
}

/* Main card */
.auth-card {
    width: 100%;
    padding: 36px 38px;
    background: #FFFFFF;
    border: 1px solid var(--auth-border);
    border-radius: 16px;
    box-shadow: 0 12px 35px rgba(14, 26, 48, 0.055);
}

/* Heading */
.auth-heading {
    margin-bottom: 28px;
    text-align: center;
}

.auth-eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    margin-bottom: 13px;
    border-radius: 30px;
    background: #FFF0EF;
    color: var(--auth-red);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.auth-heading h1 {
    margin: 0 0 9px;
    color: var(--auth-navy);
    font-size: 27px;
    font-weight: 750;
    letter-spacing: -0.7px;
}

.auth-heading p {
    max-width: 360px;
    margin: 0 auto;
    color: var(--auth-muted);
    font-size: 13px;
    line-height: 1.65;
}

/* Form sections */
.form-section {
    padding: 21px 0;
    border-bottom: 1px solid #EDF0F3;
}

.form-section:first-child {
    padding-top: 0;
}

.form-section h3 {
    margin-bottom: 5px;
    color: var(--auth-navy);
    font-size: 15px;
    font-weight: 750;
}

.section-description {
    margin-bottom: 17px;
    color: var(--auth-muted);
    font-size: 12px;
    line-height: 1.5;
}

/* Form fields */
.auth-form-group {
    min-width: 0;
    margin-bottom: 16px;
}

.auth-form-group:last-child {
    margin-bottom: 0;
}

.auth-form-group label {
    display: block;
    margin-bottom: 7px;
    color: var(--auth-navy);
    font-size: 12px;
    font-weight: 700;
}

#loginForm input,
#registerForm input:not([type="radio"]),
#registerForm select,
#registerForm textarea {
    box-sizing: border-box;
    width: 100%;
    min-width: 0;
    min-height: 46px;
    padding: 11px 13px;
    border: 1px solid var(--auth-border);
    border-radius: 8px;
    background: #FFFFFF;
    color: var(--auth-navy);
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease;
}

#registerForm textarea {
    min-height: 90px;
    resize: vertical;
}

#loginForm input:focus,
#registerForm input:focus,
#registerForm select:focus,
#registerForm textarea:focus {
    border-color: var(--auth-red);
    box-shadow: 0 0 0 3px rgba(211, 47, 47, .10);
}

#loginForm input::placeholder,
#registerForm input::placeholder,
#registerForm textarea::placeholder {
    color: #A0A9B5;
}

/* Login form spacing and button */
#loginForm .auth-form-group {
    margin-bottom: 19px;
}

#loginForm .text-end {
    margin-top: -3px;
    margin-bottom: 17px !important;
}

#loginForm .text-end a {
    color: var(--auth-red) !important;
    font-size: 12px !important;
    font-weight: 700;
}

#loginForm .auth-submit {
    width: 100%;
}

/* Account type cards */
.account-type-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.account-type-option {
    position: relative;
    display: block;
    min-width: 0;
    margin: 0;
    cursor: pointer;
}

/* Completely hide the native radio control */
.account-type-option input[type="radio"] {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
    white-space: nowrap !important;
    border: 0 !important;
    opacity: 0 !important;
    pointer-events: none !important;
}

.account-type-card {
    position: relative;
    box-sizing: border-box;
    min-height: 104px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 15px 12px;
    border: 1px solid var(--auth-border);
    border-radius: 10px;
    background: #FFFFFF;
    text-align: center;
    transition: border-color .2s ease, background .2s ease, box-shadow .2s ease;
}

.account-type-card > i {
    color: #64748B;
    font-size: 21px;
}

.account-type-card strong {
    color: var(--auth-navy);
    font-size: 13px;
    font-weight: 750;
}

.account-type-card small {
    color: var(--auth-muted);
    font-size: 11px;
}

/* Selected card */
.account-type-option input:checked + .account-type-card {
    border: 1.5px solid var(--auth-red);
    background: var(--auth-soft-red);
    box-shadow: 0 0 0 2px rgba(211, 47, 47, .06);
}

.account-type-option input:checked + .account-type-card > i,
.account-type-option input:checked + .account-type-card strong {
    color: var(--auth-red);
}

/* Selected checkmark */
.account-type-option input:checked + .account-type-card::after {
    content: "✓";
    position: absolute;
    top: 9px;
    right: 10px;
    width: 19px;
    height: 19px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--auth-red);
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 800;
}

.account-type-option input:focus-visible + .account-type-card {
    outline: 3px solid rgba(211, 47, 47, .18);
    outline-offset: 2px;
}

/* Personal information: name full width, email and phone side by side */
#registerForm > .form-section:nth-of-type(2) > .auth-form-group {
    width: 100%;
}

#registerForm .form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    align-items: start;
}

#registerForm .form-row > .auth-form-group {
    min-width: 0;
    margin-bottom: 0;
}

/* Joined +91 phone field */
.phone-input-wrapper {
    box-sizing: border-box;
    width: 100%;
    min-width: 0;
    min-height: 46px;
    display: flex;
    overflow: hidden;
    border: 1px solid var(--auth-border);
    border-radius: 8px;
    background: #FFFFFF;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.phone-input-wrapper:focus-within {
    border-color: var(--auth-red);
    box-shadow: 0 0 0 3px rgba(211, 47, 47, .10);
}

.phone-prefix {
    flex: 0 0 53px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-right: 1px solid var(--auth-border);
    background: #F8FAFC;
    color: var(--auth-navy);
    font-size: 13px;
    font-weight: 700;
}

.phone-input-wrapper input {
    flex: 1 1 auto;
    width: 1%;
    min-width: 0;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

/* Password fields */
.password-section {
    border-bottom: 0;
}

.password-fields-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    align-items: start;
}

.password-fields-grid > .auth-form-group {
    min-width: 0;
    margin-bottom: 0;
}

/* Checklist now sits neatly beneath both password fields */
.password-requirements {
    box-sizing: border-box;
    width: 100%;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px 14px;
    padding: 13px 14px;
    margin-top: 13px;
    border: 1px solid #E9EDF2;
    border-radius: 9px;
    background: #F8FAFC;
}

.password-rule {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #7B8794;
    font-size: 11px;
    line-height: 1.4;
}

.password-rule.valid {
    color: #198754;
}

.password-rule.invalid {
    color: #DC3545;
}

/* Password visibility button */
.password-input-wrapper {
    position: relative;
    min-width: 0;
}

.password-input-wrapper input {
    padding-right: 43px !important;
}

.toggle-password {
    position: absolute;
    top: 50%;
    right: 8px;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: translateY(-50%);
    border: 0;
    border-radius: 6px;
    background: transparent;
    color: #7B8794;
    cursor: pointer;
}

.toggle-password:hover {
    background: #F1F3F5;
    color: var(--auth-red);
}

/* Provider section */
.provider-note {
    border-radius: 8px;
}

/* Select2 */
#registerForm .select2-container {
    width: 100% !important;
}

#registerForm .select2-container--default .select2-selection--single {
    box-sizing: border-box;
    height: 46px;
    display: flex;
    align-items: center;
    border: 1px solid var(--auth-border);
    border-radius: 8px;
}

#registerForm .select2-container--default .select2-selection__rendered {
    padding-left: 13px;
    color: var(--auth-navy);
    font-size: 13px;
    line-height: normal;
}

#registerForm .select2-container--default .select2-selection__arrow {
    height: 44px;
}

#registerForm .select2-container--default.select2-container--focus
.select2-selection--single,
#registerForm .select2-container--default.select2-container--open
.select2-selection--single {
    border-color: var(--auth-red);
    box-shadow: 0 0 0 3px rgba(211, 47, 47, .10);
}

/* Feedback */
.field-feedback {
    display: block;
    margin-top: 6px;
    font-size: 11px;
}

.field-feedback:empty {
    display: none;
}

/* Submit buttons */
.auth-submit {
    box-sizing: border-box;
    width: 100%;
    min-height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    margin-top: 20px;
    padding: 12px 18px;
    border: 0;
    border-radius: 8px;
    background: var(--auth-red);
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 750;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
}

.auth-submit:hover {
    background: var(--auth-red-hover);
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
    margin-top: 21px;
    font-size: 12px;
}

.auth-back {
    margin-top: 20px;
}

/* Tablet */
@media (max-width: 650px) {
    .auth-page {
        padding: 28px 15px;
    }

    .auth-container--login,
    .auth-container--register {
        max-width: 100%;
    }

    .auth-card {
        padding: 30px 25px;
    }
}

/* Mobile */
@media (max-width: 480px) {
    .auth-page {
        padding: 18px 12px;
    }

    .auth-card {
        padding: 25px 18px;
        border-radius: 12px;
    }

    .auth-heading {
        margin-bottom: 24px;
    }

    .auth-heading h1 {
        font-size: 24px;
    }

    .form-row,
    .password-fields-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .password-fields-grid > .auth-form-group {
        margin-bottom: 16px;
    }

    .account-type-grid {
        gap: 9px;
    }

    .account-type-card {
        min-height: 98px;
        padding: 12px 7px;
    }

    .password-requirements {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .category-help ul {
        columns: 1;
    }
}

@media (max-width: 350px) {
    .auth-card {
        padding: 22px 14px;
    }

    .account-type-card strong {
        font-size: 12px;
    }
}

</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const appUrl = <?= json_encode(APP_URL) ?>;

    // --------------------------------------------------
    // ELEMENTS
    // --------------------------------------------------

    const loginPanel = document.getElementById('loginPanel');
    const registerPanel = document.getElementById('registerPanel');
    const authHeading = document.getElementById('authHeading');
    const authDescription = document.getElementById('authDescription');
    const authMessage = document.getElementById('authMessage');

    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    const loginEmail = document.getElementById('loginEmail');
    const loginPassword = document.getElementById('loginPassword');

    const nameInput = document.getElementById('registerName');
    const emailInput = document.getElementById('registerEmail');
    const phoneInput = document.getElementById('registerPhone');
    const passwordInput = document.getElementById('registerPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');

    const providerFields = document.getElementById('providerFields');
    const accountTypeInputs = document.querySelectorAll(
        'input[name="account_type"]'
    );

    const mainCategory = document.getElementById('mainCategory');
    const categoryHelp = document.getElementById('categoryHelp');

    const businessName = document.getElementById('businessName');
    const providerDescription = document.getElementById('providerDescription');
    const providerAddress = document.getElementById('providerAddress');

    const stateSelect = document.getElementById('providerStateSelect');
    const districtSelect = document.getElementById('providerDistrictSelect');
    const postOfficeSelect = document.getElementById('providerPostOfficeSelect');

    const pincodeDisplay = document.getElementById('providerPincodeDisplay');
    const providerCity = document.getElementById('providerCity');
    const providerState = document.getElementById('providerState');
    const providerPincode = document.getElementById('providerPincode');

    const successModal = document.getElementById('registrationSuccessModal');
    const errorModal = document.getElementById('registrationErrorModal');
    const errorModalMessage = document.getElementById('registrationErrorMessage');

    const closeErrorModalButton =
        document.getElementById('closeRegistrationError');

    const errorModalOkButton =
        document.getElementById('registrationErrorOk');

    // --------------------------------------------------
    // COMMON JSON RESPONSE HANDLER
    // --------------------------------------------------

    async function parseServerResponse(response, requestName = 'Request') {

        const responseText = await response.text();

        // Remove BOM and invisible characters at the beginning.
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

    // --------------------------------------------------
    // GENERAL HELPERS
    // --------------------------------------------------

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

    closeErrorModalButton.addEventListener(
        'click',
        closeRegistrationError
    );

    errorModalOkButton.addEventListener(
        'click',
        closeRegistrationError
    );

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

   // --------------------------------------------------
// LOGIN / REGISTRATION PANEL SWITCHING
// --------------------------------------------------

const showRegisterLink = document.getElementById('showRegister');
const showLoginLink = document.getElementById('showLogin');

// Show only the registration panel.
showRegisterLink.addEventListener('click', function (event) {
    event.preventDefault();

    loginPanel.hidden = true;
    registerPanel.hidden = false;

    authHeading.textContent = 'Create your account';

    authDescription.textContent =
        'Create an account to get started with Servora.';

    hideMessage();

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Show only the login panel.
showLoginLink.addEventListener('click', function (event) {
    event.preventDefault();

    registerPanel.hidden = true;
    loginPanel.hidden = false;

    authHeading.textContent = 'Welcome back';

    authDescription.textContent =
        'Sign in to manage your bookings, services and reviews.';

    hideMessage();

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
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

        console.error(
            'Select2 is not available. Check your layout scripts.'
        );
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

    function populateLocationSelect(
        select,
        rows,
        placeholder,
        labelCallback
    ) {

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

    // --------------------------------------------------
    // LOCATION FETCH FUNCTION
    // --------------------------------------------------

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

    function clearProviderLocationValues() {

        providerCity.value = '';
        providerState.value = '';
        providerPincode.value = '';
        pincodeDisplay.value = '';

        pincodeDisplay.classList.remove(
            'is-valid',
            'is-invalid'
        );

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
    // LOAD STATES
    // --------------------------------------------------

    async function loadProviderStates() {

        try {

            resetLocationSelect(
                stateSelect,
                'Loading states...'
            );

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

    // --------------------------------------------------
    // LOAD DISTRICTS
    // --------------------------------------------------

    async function loadProviderDistricts() {

        resetLocationSelect(
            districtSelect,
            'Loading districts...'
        );

        resetLocationSelect(
            postOfficeSelect,
            'Select a district first'
        );

        districtSelect.disabled = true;
        postOfficeSelect.disabled = true;

        clearProviderLocationValues();

        if (!stateSelect.value) {

            resetLocationSelect(
                districtSelect,
                'Select a state first'
            );
                        resetLocationSelect(
                postOfficeSelect,
                'Select a district first'
            );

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

            resetLocationSelect(
                districtSelect,
                'Unable to load districts'
            );

            districtSelect.disabled = true;

            refreshSelect(districtSelect);

            showInputError(
                stateSelect,
                'stateFeedback',
                'Unable to load districts. Please select the state again.'
            );
        }
    }

    // --------------------------------------------------
    // LOAD POST OFFICES
    // --------------------------------------------------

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
                    return row.name + ' — ' + row.pincode;
                }
            );

            postOfficeSelect.disabled = false;

            refreshSelect(postOfficeSelect);

        } catch (error) {

            console.error('Post office loading error:', error);

            resetLocationSelect(
                postOfficeSelect,
                'Unable to load areas'
            );

            postOfficeSelect.disabled = true;

            refreshSelect(postOfficeSelect);

            showInputError(
                districtSelect,
                'districtFeedback',
                'Unable to load areas. Please select the district again.'
            );
        }
    }

    // --------------------------------------------------
    // UPDATE SELECTED LOCATION VALUES
    // --------------------------------------------------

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

        providerPincode.value =
            officeOption.dataset.pincode || '';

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

    // Location dropdown events.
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

        postOfficeSelect.addEventListener(
            'change',
            updateProviderLocationValues
        );
    }

    // --------------------------------------------------
    // ACCOUNT TYPE
    // --------------------------------------------------

    function updateAccountType() {

        const selected = document.querySelector(
            'input[name="account_type"]:checked'
        );

        const isProvider =
            selected && selected.value === 'provider';

        providerFields.classList.toggle(
            'd-none',
            !isProvider
        );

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

        input.addEventListener(
            'change',
            updateAccountType
        );
    });

    updateAccountType();

    // --------------------------------------------------
    // REGISTRATION VALIDATION
    // --------------------------------------------------

    function validateName() {

        const value = nameInput.value.trim();

        const valid =
            /^[\p{L}\p{M}][\p{L}\p{M} .'-]{1,49}$/u.test(value);

        setFieldFeedback(
            nameInput,
            'nameFeedback',
            valid
                ? 'Name looks good.'
                : 'Enter a name using 2–50 characters.',
            valid
        );

        return valid;
    }

    function validateEmail() {

        const valid = isValidEmail(emailInput.value.trim());

        setFieldFeedback(
            emailInput,
            'emailFeedback',
            valid
                ? 'Email address looks valid.'
                : 'Enter a valid email address.',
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

            passwordInput.classList.remove(
                'is-valid',
                'is-invalid'
            );

            const feedback = document.getElementById(
                'passwordFeedback'
            );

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

        const valid =
            confirmation.length > 0 &&
            passwordInput.value === confirmation;

        if (!confirmation) {

            confirmPasswordInput.classList.remove(
                'is-valid',
                'is-invalid'
            );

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
            valid
                ? 'Passwords match.'
                : 'Passwords do not match.',
            valid
        );

        return valid;
    }

    function validateCategory() {

        const valid = mainCategory.value !== '';

        setFieldFeedback(
            mainCategory,
            'categoryFeedback',
            valid
                ? 'Category selected.'
                : 'Please select a service category.',
            valid
        );

        return valid;
    }

    // --------------------------------------------------
    // CATEGORY SUBCATEGORIES
    // --------------------------------------------------

    mainCategory.addEventListener('change', function () {

        const selectedOption =
            mainCategory.options[mainCategory.selectedIndex];

        if (
            !selectedOption ||
            !selectedOption.dataset.subcategories
        ) {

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

            console.error(
                'Could not read category examples:',
                error
            );
        }

        if (!subcategories.length) {
                        categoryHelp.textContent =
                'No service examples are available for this category.';

            validateCategory();

            return;
        }

        const heading = document.createElement('strong');

        heading.textContent =
            'Services included in ' +
            selectedOption.textContent.trim();

        const list = document.createElement('ul');

        subcategories.forEach(function (item) {

            const listItem = document.createElement('li');

            listItem.textContent = item.name;

            list.appendChild(listItem);
        });

        categoryHelp.replaceChildren(heading, list);

        validateCategory();
    });

    // --------------------------------------------------
    // PROVIDER FIELD VALIDATION
    // --------------------------------------------------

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

        const descriptionValue =
            providerDescription.value.trim();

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

    confirmPasswordInput.addEventListener(
        'input',
        validateConfirmPassword
    );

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

            const feedback = document.getElementById(
                'loginEmailFeedback'
            );

            feedback.textContent = '';

            feedback.classList.remove('valid', 'invalid');

            return;
        }

        const valid = isValidEmail(value);

        setFieldFeedback(
            this,
            'loginEmailFeedback',
            valid
                ? 'Email format looks valid.'
                : 'Enter a valid email address.',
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

    document.querySelectorAll('.toggle-password').forEach(
        function (button) {

            button.addEventListener('click', function () {

                const target = document.getElementById(
                    this.dataset.target
                );

                const icon = this.querySelector('i');

                if (!target || !icon) {
                    return;
                }

                const showPassword =
                    target.type === 'password';

                target.type = showPassword
                    ? 'text'
                    : 'password';

                icon.className = showPassword
                    ? 'bi bi-eye-slash'
                    : 'bi bi-eye';

                this.setAttribute(
                    'aria-label',
                    showPassword
                        ? 'Hide password'
                        : 'Show password'
                );

                this.setAttribute(
                    'aria-pressed',
                    showPassword ? 'true' : 'false'
                );
            });
        }
    );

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

            const firstInvalid =
                loginForm.querySelector('.is-invalid');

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
                    result.message ||
                    'Unable to log in. Please try again.',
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

        registerForm.querySelectorAll(
            '.is-valid, .is-invalid'
        ).forEach(function (field) {

            field.classList.remove(
                'is-valid',
                'is-invalid'
            );
        });

        registerForm.querySelectorAll(
            '.field-feedback'
        ).forEach(function (feedback) {

            feedback.textContent = '';

            feedback.classList.remove(
                'valid',
                'invalid'
            );
        });

        document.querySelectorAll(
            '.password-rule'
        ).forEach(function (rule) {

            rule.classList.remove(
                'valid',
                'invalid'
            );

            const icon = rule.querySelector('i');

            if (icon) {
                icon.className = 'bi bi-circle';
            }
        });

        document.querySelectorAll(
            '.toggle-password'
        ).forEach(function (button) {

            const target = document.getElementById(
                button.dataset.target
            );

            const icon = button.querySelector('i');

            if (target) {
                target.type = 'password';
            }

            if (icon) {
                icon.className = 'bi bi-eye';
            }

            button.setAttribute(
                'aria-label',
                'Show password'
            );

            button.setAttribute(
                'aria-pressed',
                'false'
            );
        });

        categoryHelp.textContent =
            'Select a category to see the services included in it.';
    }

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

        // Validate customer fields.
        const nameValid = validateName();
        const emailValid = validateEmail();
        const phoneValid = validatePhone();
        const passwordValid = validatePassword();
        const confirmValid = validateConfirmPassword();

        // Validate provider fields only for providers.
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

            // Handle unexpected redirects.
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

            // Show the registration success modal.
            successModal.classList.add('show');

            successModal.setAttribute(
                'aria-hidden',
                'false'
            );

            document.body.style.overflow = 'hidden';

            // Reset form after successful registration.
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

   // --------------------------------------------------
// INITIAL SCREEN
// --------------------------------------------------

const initialTab = <?= json_encode($activeTab) ?>;

if (initialTab === 'register') {

    loginPanel.hidden = true;
    registerPanel.hidden = false;

    authHeading.textContent = 'Create your account';

    authDescription.textContent =
        'Create an account to get started with Servora.';

} else {

    registerPanel.hidden = true;
    loginPanel.hidden = false;

    authHeading.textContent = 'Welcome back';

    authDescription.textContent =
        'Sign in to manage your bookings, services and reviews.';
}
    // --------------------------------------------------
    // PASSWORD RESET SUCCESS MESSAGE
    // --------------------------------------------------

    const passwordResetStatus = new URLSearchParams(
        window.location.search
    ).get('password_reset');

    if (passwordResetStatus === 'success') {

        showMessage(
            'Your password has been reset successfully. You can now log in to Servora.',
            true
        );
    }

    // --------------------------------------------------
    // EMAIL VERIFICATION RESULT
    // --------------------------------------------------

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