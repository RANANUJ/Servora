<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create CSRF token if one does not already exist.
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

    <div class="auth-shell">

        <!-- LEFT BRAND PANEL -->
        <aside class="auth-brand-panel">

            <a href="<?= APP_URL ?>/" class="auth-brand">
                <span class="auth-brand-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </span>
                <span>servora<span class="brand-dot">.</span></span>
            </a>

            <div class="brand-content">

                <span class="brand-kicker">
                    YOUR EVERYDAY TASKS, HANDLED
                </span>

                <h2>
                    Make everyday
                    <span>easier.</span>
                </h2>

                <p>
                    Discover trusted professionals, book the services
                    you need, and get more time for what matters.
                </p>

                <div class="brand-benefits">

                    <div class="brand-benefit">
                        <span class="benefit-icon">
                            <i class="bi bi-shield-check"></i>
                        </span>
                        <div>
                            <strong>Trusted professionals</strong>
                            <small>Connect with reviewed service providers.</small>
                        </div>
                    </div>

                    <div class="brand-benefit">
                        <span class="benefit-icon">
                            <i class="bi bi-calendar-check"></i>
                        </span>
                        <div>
                            <strong>Simple bookings</strong>
                            <small>Manage your services in one place.</small>
                        </div>
                    </div>

                    <div class="brand-benefit">
                        <span class="benefit-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </span>
                        <div>
                            <strong>Less effort, more time</strong>
                            <small>Find the right help without the hassle.</small>
                        </div>
                    </div>

                </div>

            </div>

            <div class="brand-footer">
                <span class="brand-footer-line"></span>
                <span>Local services. Made simple.</span>
            </div>

            <div class="brand-decoration brand-decoration-one"></div>
            <div class="brand-decoration brand-decoration-two"></div>

        </aside>

        <!-- RIGHT AUTHENTICATION PANEL -->
        <main class="auth-main">

            <div class="auth-card">

                <div class="auth-mobile-brand">
                    <a href="<?= APP_URL ?>/" class="auth-brand">
                        <span class="auth-brand-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </span>
                        <span>servora<span class="brand-dot">.</span></span>
                    </a>
                </div>

                <div class="auth-heading">

                    <span class="auth-eyebrow">WELCOME TO SERVORA</span>

                    <h1 id="authHeading">
                        <?= $activeTab === 'register'
                            ? 'Create your account'
                            : 'Welcome back' ?>
                    </h1>

                    <p id="authDescription">
                        <?= $activeTab === 'register'
                            ? 'Join Servora and get started today.'
                            : 'Sign in to manage your bookings and services.' ?>
                    </p>

                </div>

                <!-- GENERAL AUTHENTICATION MESSAGE -->
                <div
                    id="authMessage"
                    class="auth-message"
                    role="alert"
                    aria-live="polite"
                    style="display:none;">
                </div>

                <!-- =========================================
                     LOGIN PANEL
                ========================================== -->
                <div
                    id="loginPanel"
                    class="auth-form-panel"
                    <?= $activeTab !== 'login' ? 'hidden' : '' ?>>

                    <form id="loginForm" method="POST" novalidate>

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $csrfToken,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>">

                        <div class="auth-form-group">

                            <label for="loginEmail">
                                Email address
                            </label>

                            <div class="input-with-icon">
                                <i class="bi bi-envelope"></i>

                                <input
                                    type="email"
                                    id="loginEmail"
                                    name="email"
                                    maxlength="254"
                                    autocomplete="email"
                                    placeholder="Enter your email address"
                                    required>
                            </div>

                            <small
                                id="loginEmailFeedback"
                                class="field-feedback">
                            </small>

                        </div>

                        <div class="auth-form-group">

                            <label for="loginPassword">
                                Password
                            </label>

                            <div class="password-input-wrapper input-with-icon">

                                <i class="bi bi-lock"></i>

                                <input
                                    type="password"
                                    id="loginPassword"
                                    name="password"
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                    required>

                                <button
                                    type="button"
                                    class="toggle-password"
                                    data-target="loginPassword"
                                    aria-label="Show password"
                                    aria-pressed="false">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                            <small
                                id="loginPasswordFeedback"
                                class="field-feedback">
                            </small>

                        </div>

                        <div class="auth-forgot-row">

                            <a href="<?= APP_URL ?>/forgot-password">
                                Forgot password?
                            </a>

                        </div>

                        <button
                            type="submit"
                            class="auth-submit"
                            id="loginButton">

                            <span>Sign in</span>
                            <i class="bi bi-arrow-right"></i>

                        </button>

                    </form>

                    <div class="auth-switch">

                        Don't have an account?

                        <a
                            href="<?= APP_URL ?>/register"
                            id="showRegister">
                            Create an account
                        </a>

                    </div>

                </div>

                <!-- =========================================
                     REGISTRATION PANEL
                ========================================== -->
                <div
                    id="registerPanel"
                    class="auth-form-panel"
                    <?= $activeTab !== 'register' ? 'hidden' : '' ?>>

                    <form
                        id="registerForm"
                        method="POST"
                        action="<?= APP_URL ?>/register"
                        novalidate>

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $csrfToken,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>">

                        <!-- ACCOUNT TYPE -->
                        <div class="form-section">

                            <div class="section-heading">

                                <div>
                                    <h3>Choose account type</h3>
                                    <p>
                                        How would you like to use Servora?
                                    </p>
                                </div>

                            </div>

                            <div class="account-type-grid">

                                <label class="account-type-option">

                                    <input
                                        type="radio"
                                        name="account_type"
                                        value="customer"
                                        checked>

                                    <span class="account-type-card">

                                        <span class="account-type-icon">
                                            <i class="bi bi-person"></i>
                                        </span>

                                        <strong>Customer</strong>

                                        <small>
                                            Find and book services
                                        </small>

                                        <span class="account-type-check">
                                            <i class="bi bi-check-lg"></i>
                                        </span>

                                    </span>

                                </label>

                                <label class="account-type-option">

                                    <input
                                        type="radio"
                                        name="account_type"
                                        value="provider">

                                    <span class="account-type-card">

                                        <span class="account-type-icon">
                                            <i class="bi bi-tools"></i>
                                        </span>

                                        <strong>Service Provider</strong>

                                        <small>
                                            Offer your services
                                        </small>

                                        <span class="account-type-check">
                                            <i class="bi bi-check-lg"></i>
                                        </span>

                                    </span>

                                </label>

                            </div>

                        </div>

                        <!-- PERSONAL INFORMATION -->
                        <div class="form-section">

                            <div class="section-heading">

                                <div>
                                    <h3>Personal information</h3>
                                    <p>
                                        Tell us a little about yourself.
                                    </p>
                                </div>

                                <span class="section-number">01</span>

                            </div>

                            <div class="auth-form-group">

                                <label for="registerName">
                                    Full name
                                </label>

                                <input
                                    type="text"
                                    id="registerName"
                                    name="name"
                                    minlength="2"
                                    maxlength="50"
                                    autocomplete="name"
                                    placeholder="Enter your full name"
                                    required>

                                <small
                                    id="nameFeedback"
                                    class="field-feedback">
                                </small>

                            </div>

                            <div class="form-row">

                                <div class="auth-form-group">

                                    <label for="registerEmail">
                                        Email address
                                    </label>

                                    <input
                                        type="email"
                                        id="registerEmail"
                                        name="email"
                                        maxlength="254"
                                        autocomplete="email"
                                        placeholder="you@example.com"
                                        required>

                                    <small
                                        id="emailFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                                <div class="auth-form-group">

                                    <label for="registerPhone">
                                        Mobile number
                                    </label>

                                    <div class="phone-input-wrapper">

                                        <span class="phone-prefix">+91</span>

                                        <input
                                            type="tel"
                                            id="registerPhone"
                                            name="phone"
                                            minlength="10"
                                            maxlength="10"
                                            inputmode="numeric"
                                            autocomplete="tel-national"
                                            placeholder="10-digit number"
                                            required>

                                    </div>

                                    <small
                                        id="phoneFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                            </div>

                        </div>

                        <!-- PROVIDER FIELDS -->
                        <div
                            id="providerFields"
                            class="provider-section"
                            hidden>

                            <!-- BUSINESS INFORMATION -->
                            <div class="form-section">

                                <div class="section-heading">

                                    <div>
                                        <h3>Business information</h3>
                                        <p>
                                            Add the details of your service business.
                                        </p>
                                    </div>

                                    <span class="section-number">02</span>

                                </div>

                                <div class="provider-note">

                                    <i class="bi bi-info-circle"></i>

                                    <p>
                                        Your provider application will be reviewed
                                        by the Servora admin team. Provider features
                                        become available after approval.
                                    </p>

                                </div>

                                <div class="auth-form-group">

                                    <label for="mainCategory">
                                        Main service category
                                    </label>

                                    <select
                                        id="mainCategory"
                                        name="main_category_id">

                                        <option value="">
                                            Select your service category
                                        </option>

                                        <?php foreach (($mainCategories ?? []) as $category): ?>

                                            <option
                                                value="<?= (int) $category['id'] ?>"
                                                data-subcategories="<?= htmlspecialchars(
                                                    json_encode(
                                                        $category['subcategories'] ?? [],
                                                        JSON_HEX_TAG |
                                                        JSON_HEX_APOS |
                                                        JSON_HEX_QUOT |
                                                        JSON_HEX_AMP
                                                    ),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>">

                                                <?= htmlspecialchars(
                                                    $category['name'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                    <small
                                        id="categoryFeedback"
                                        class="field-feedback">
                                    </small>

                                    <div
                                        id="categoryHelp"
                                        class="category-help">

                                        Select a category to see the services
                                        included in it.

                                    </div>

                                </div>

                                <div class="auth-form-group">

                                    <label for="businessName">
                                        Business name
                                    </label>

                                    <input
                                        type="text"
                                        id="businessName"
                                        name="business_name"
                                        maxlength="150"
                                        placeholder="Enter your business name">

                                    <small
                                        id="businessNameFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                                <div class="auth-form-group">

                                    <label for="providerDescription">
                                        Business description
                                    </label>

                                    <textarea
                                        id="providerDescription"
                                        name="description"
                                        rows="4"
                                        minlength="30"
                                        maxlength="2000"
                                        placeholder="Describe your experience and the services you offer">
                                    </textarea>

                                    <small
                                        id="descriptionFeedback"
                                        class="field-feedback">
                                    </small>

                                    <small class="input-hint">
                                        30–2000 characters.
                                    </small>

                                </div>

                                <div class="auth-form-group">

                                    <label for="providerAddress">
                                        Business address
                                    </label>

                                    <textarea
                                        id="providerAddress"
                                        name="address"
                                        rows="2"
                                        maxlength="255"
                                        placeholder="Enter your complete business address">
                                    </textarea>

                                    <small
                                        id="addressFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                            </div>

                            <!-- BUSINESS LOCATION -->
                            <div class="form-section">

                                <div class="section-heading">

                                    <div>
                                        <h3>Business location</h3>
                                        <p>
                                            Select your location details.
                                        </p>
                                    </div>

                                    <span class="section-number">03</span>

                                </div>

                                <div class="auth-form-group">

                                    <label for="providerStateSelect">
                                        State
                                    </label>

                                    <select
                                        id="providerStateSelect"
                                        name="state_id"
                                        class="searchable-location-select"
                                        disabled>

                                        <option value="">
                                            Select a state
                                        </option>

                                    </select>

                                    <small
                                        id="stateFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                                <div class="auth-form-group">

                                    <label for="providerDistrictSelect">
                                        District
                                    </label>

                                    <select
                                        id="providerDistrictSelect"
                                        name="district_id"
                                        class="searchable-location-select"
                                        disabled>

                                        <option value="">
                                            Select a state first
                                        </option>

                                    </select>

                                    <small
                                        id="districtFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                                <div class="auth-form-group">

                                    <label for="providerPostOfficeSelect">
                                        City / Area / Post Office
                                    </label>

                                    <select
                                        id="providerPostOfficeSelect"
                                        name="post_office_id"
                                        class="searchable-location-select"
                                        disabled>

                                        <option value="">
                                            Select a district first
                                        </option>

                                    </select>

                                    <small
                                        id="cityFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                                <div class="auth-form-group">

                                    <label for="providerPincodeDisplay">
                                        PIN Code
                                    </label>

                                    <input
                                        type="text"
                                        id="providerPincodeDisplay"
                                        placeholder="Automatically filled"
                                        readonly>

                                    <small
                                        id="pincodeFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                                <!-- Values submitted to AuthController -->
                                <input
                                    type="hidden"
                                    id="providerCity"
                                    name="city">

                                <input
                                    type="hidden"
                                    id="providerState"
                                    name="state">

                                <input
                                    type="hidden"
                                    id="providerPincode"
                                    name="pincode">

                            </div>

                        </div>

                        <!-- PASSWORD -->
                        <div class="form-section password-section">

                            <div class="section-heading">

                                <div>
                                    <h3>Set your password</h3>
                                    <p>
                                        Create a strong password for your account.
                                    </p>
                                </div>

                                <span class="section-number">
                                    <?= $activeTab === 'register' ? '04' : '' ?>
                                </span>

                            </div>

                            <div class="password-fields-grid">

                                <div class="auth-form-group">

                                    <label for="registerPassword">
                                        Password
                                    </label>

                                    <div class="password-input-wrapper">

                                        <input
                                            type="password"
                                            id="registerPassword"
                                            name="password"
                                            minlength="8"
                                            maxlength="64"
                                            autocomplete="new-password"
                                            placeholder="Create a password"
                                            required>

                                        <button
                                            type="button"
                                            class="toggle-password"
                                            data-target="registerPassword"
                                            aria-label="Show password"
                                            aria-pressed="false">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                    </div>

                                    <small
                                        id="passwordFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                                <div class="auth-form-group">

                                    <label for="confirmPassword">
                                        Confirm password
                                    </label>

                                    <div class="password-input-wrapper">

                                        <input
                                            type="password"
                                            id="confirmPassword"
                                            name="confirm_password"
                                            autocomplete="new-password"
                                            placeholder="Enter password again"
                                            required>

                                        <button
                                            type="button"
                                            class="toggle-password"
                                            data-target="confirmPassword"
                                            aria-label="Show password"
                                            aria-pressed="false">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                    </div>

                                    <small
                                        id="confirmPasswordFeedback"
                                        class="field-feedback">
                                    </small>

                                </div>

                            </div>

                            <div class="password-requirements">

                                <p>Password must contain:</p>

                                <div class="password-rules-grid">

                                    <small
                                        id="passwordLength"
                                        class="password-rule">
                                        <i class="bi bi-circle"></i>
                                        At least 8 characters
                                    </small>

                                    <small
                                        id="passwordLower"
                                        class="password-rule">
                                        <i class="bi bi-circle"></i>
                                        One lowercase letter
                                    </small>

                                    <small
                                        id="passwordUpper"
                                        class="password-rule">
                                        <i class="bi bi-circle"></i>
                                        One uppercase letter
                                    </small>

                                    <small
                                        id="passwordNumber"
                                        class="password-rule">
                                        <i class="bi bi-circle"></i>
                                        One number
                                    </small>

                                    <small
                                        id="passwordSpecial"
                                        class="password-rule">
                                        <i class="bi bi-circle"></i>
                                        One special character
                                    </small>

                                </div>

                            </div>

                        </div>

                        <button
                            type="submit"
                            class="auth-submit"
                            id="registerButton">

                            <span>Create account</span>
                            <i class="bi bi-arrow-right"></i>

                        </button>

                    </form>

                    <div class="auth-switch">

                        Already have an account?

                        <a
                            href="<?= APP_URL ?>/login"
                            id="showLogin">
                            Sign in
                        </a>

                    </div>

                </div>

                <div class="auth-bottom-link">

                    <a href="<?= APP_URL ?>/">
                        <i class="bi bi-arrow-left"></i>
                        Back to homepage
                    </a>

                </div>

            </div>

            <p class="auth-legal">
                By using Servora, you agree to our
                <a href="<?= APP_URL ?>/terms">Terms of Service</a>
                and
                <a href="<?= APP_URL ?>/privacy-policy">Privacy Policy</a>.
            </p>

        </main>

    </div>

</section>

<!-- REGISTRATION SUCCESS MODAL -->
<div
    id="registrationSuccessModal"
    class="registration-modal"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-labelledby="registrationSuccessTitle">

    <div class="registration-modal-content">

        <div class="registration-success-icon">
            <i class="bi bi-check-lg"></i>
        </div>

        <span class="modal-eyebrow">ALL SET</span>

        <h3 id="registrationSuccessTitle">
            Registration successful!
        </h3>

        <p id="registrationSuccessMessage">
            Your account has been created successfully.
            Please check your email for the verification link.
        </p>

        <a
            href="<?= APP_URL ?>/login"
            class="registration-modal-button">

            Continue to login
            <i class="bi bi-arrow-right"></i>

        </a>

    </div>

</div>

<!-- REGISTRATION ERROR MODAL -->
<div
    id="registrationErrorModal"
    class="registration-modal"
    aria-hidden="true"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="registrationErrorTitle">

    <div class="registration-modal-content registration-error-content">

        <button
            type="button"
            class="registration-modal-close"
            id="closeRegistrationError"
            aria-label="Close">

            <i class="bi bi-x-lg"></i>

        </button>

        <div class="registration-error-icon">
            <i class="bi bi-exclamation-lg"></i>
        </div>

        <span class="modal-eyebrow">CHECK YOUR DETAILS</span>

        <h3 id="registrationErrorTitle">
            Unable to continue
        </h3>

        <p id="registrationErrorMessage">
            Please correct the highlighted fields and try again.
        </p>

        <button
            type="button"
            class="registration-modal-button"
            id="registrationErrorOk">

            Okay

        </button>

    </div>

</div>
<style>
:root {
    --auth-red: #D21216;
    --auth-red-dark: #AE1014;
    --auth-navy: #0E1A30;
    --auth-bg: #F4F2EE;
    --auth-white: #FFFFFF;
    --auth-text: #253044;
    --auth-muted: #77808D;
    --auth-border: #E4E7EC;
    --auth-soft: #F7F8FA;
    --auth-green: #198754;
    --auth-danger: #DC3545;
}

/* =========================================
   PAGE LAYOUT
========================================= */

.auth-page {
    min-height: calc(100vh - 75px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 38px 20px;
    background:
        radial-gradient(
            circle at 10% 10%,
            rgba(210, 18, 22, .045),
            transparent 30%
        ),
        var(--auth-bg);
}

.auth-shell {
    width: 100%;
    max-width: 1120px;
    min-height: 650px;
    display: grid;
    grid-template-columns: 38% 62%;
    overflow: hidden;
    border: 1px solid rgba(14, 26, 48, .07);
    border-radius: 17px;
    background: var(--auth-white);
    box-shadow: 0 18px 55px rgba(14, 26, 48, .09);
}

/* =========================================
   LEFT BRAND PANEL
========================================= */

.auth-brand-panel {
    position: relative;
    min-height: 650px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    padding: 39px 35px 29px;
    background: var(--auth-navy);
    color: #fff;
}

.auth-brand {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    width: fit-content;
    color: #fff;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -.8px;
    text-decoration: none;
}

.auth-brand:hover {
    color: #fff;
}

.auth-brand-icon {
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: var(--auth-red);
    color: #fff;
    font-size: 18px;
}

.brand-dot {
    color: #F15B5F;
}

.brand-content {
    position: relative;
    z-index: 2;
    margin-top: 50px;
    margin-bottom: auto;
    padding-top: 75px;
}

.brand-kicker {
    display: inline-block;
    margin-bottom: 17px;
    color: #F08A8D;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.brand-content h2 {
    max-width: 310px;
    margin: 0 0 17px;
    color: #fff;
    font-size: clamp(34px, 3.6vw, 44px);
    font-weight: 800;
    line-height: 1.13;
    letter-spacing: -1.5px;
}

.brand-content h2 span {
    color: #F15B5F;
}

.brand-content > p {
    max-width: 310px;
    margin: 0;
    color: #BFC8D5;
    font-size: 13px;
    line-height: 1.85;
}

.brand-benefits {
    display: grid;
    gap: 23px;
    margin-top: 44px;
}

.brand-benefit {
    display: flex;
    align-items: center;
    gap: 13px;
}

.benefit-icon {
    width: 39px;
    height: 39px;
    flex: 0 0 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255, 255, 255, .13);
    border-radius: 10px;
    background: rgba(255, 255, 255, .07);
    color: #F17B7E;
    font-size: 17px;
}

.brand-benefit strong {
    display: block;
    margin-bottom: 4px;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
}

.brand-benefit small {
    display: block;
    color: #AEB9C8;
    font-size: 10px;
    line-height: 1.5;
}

.brand-footer {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 45px;
    color: #AEB9C8;
    font-size: 10px;
    letter-spacing: .3px;
}

.brand-footer-line {
    width: 27px;
    height: 2px;
    border-radius: 5px;
    background: var(--auth-red);
}

.brand-decoration {
    position: absolute;
    border: 1px solid rgba(255, 255, 255, .055);
    border-radius: 50%;
    pointer-events: none;
}

.brand-decoration-one {
    top: 24%;
    right: -130px;
    width: 300px;
    height: 300px;
}

.brand-decoration-two {
    top: 29%;
    right: -85px;
    width: 210px;
    height: 210px;
}

/* =========================================
   RIGHT AUTH PANEL
========================================= */

.auth-main {
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 45px 54px 24px;
    background: #fff;
}

.auth-card {
    width: 100%;
    max-width: 550px;
    margin: auto;
}

.auth-mobile-brand {
    display: none;
}

.auth-heading {
    margin-bottom: 31px;
}

.auth-eyebrow {
    display: block;
    margin-bottom: 10px;
    color: var(--auth-red);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.auth-heading h1 {
    margin: 0 0 9px;
    color: var(--auth-navy);
    font-size: 29px;
    font-weight: 800;
    letter-spacing: -.8px;
}

.auth-heading p {
    margin: 0;
    color: var(--auth-muted);
    font-size: 12px;
    line-height: 1.7;
}

.auth-legal {
    margin: 28px 0 0;
    color: #969EAA;
    font-size: 10px;
    line-height: 1.7;
    text-align: center;
}

.auth-legal a {
    color: var(--auth-muted);
    font-weight: 700;
    text-decoration: none;
}

.auth-legal a:hover {
    color: var(--auth-red);
}

/* Respect the hidden attribute even if another stylesheet overrides it. */
.auth-form-panel[hidden],
.provider-section[hidden] {
    display: none !important;
}

/* =========================================
   GENERAL FORM FIELDS
========================================= */

.auth-form-group {
    min-width: 0;
    margin-bottom: 19px;
}

.auth-form-group label {
    display: block;
    margin-bottom: 8px;
    color: var(--auth-navy);
    font-size: 11px;
    font-weight: 750;
}

.auth-form-group input:not([type="radio"]),
.auth-form-group select,
.auth-form-group textarea {
    width: 100%;
    min-width: 0;
    min-height: 45px;
    padding: 11px 13px;
    border: 1px solid var(--auth-border);
    border-radius: 7px;
    outline: none;
    background: #fff;
    color: var(--auth-navy);
    font-family: inherit;
    font-size: 12px;
    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        background .2s ease;
}

.auth-form-group textarea {
    min-height: 92px;
    resize: vertical;
    line-height: 1.65;
}

.auth-form-group input::placeholder,
.auth-form-group textarea::placeholder {
    color: #A5ACB6;
}

.auth-form-group input:focus,
.auth-form-group select:focus,
.auth-form-group textarea:focus {
    border-color: var(--auth-red);
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .075);
}

.auth-form-group input[readonly] {
    background: #F3F5F7;
    color: #697586;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-row > .auth-form-group {
    min-width: 0;
}

/* =========================================
   LOGIN INPUT ICONS
========================================= */

.input-with-icon {
    position: relative;
}

.input-with-icon > i:first-child {
    position: absolute;
    top: 50%;
    left: 13px;
    z-index: 1;
    transform: translateY(-50%);
    color: #8993A2;
    font-size: 15px;
    pointer-events: none;
}

.input-with-icon input {
    padding-left: 39px !important;
}

/* =========================================
   PHONE INPUT
========================================= */

.phone-input-wrapper {
    min-height: 45px;
    display: flex;
    overflow: hidden;
    border: 1px solid var(--auth-border);
    border-radius: 7px;
    background: #fff;
    transition: border-color .2s, box-shadow .2s;
}

.phone-input-wrapper:focus-within {
    border-color: var(--auth-red);
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .075);
}

.phone-prefix {
    min-width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-right: 1px solid var(--auth-border);
    background: #F7F8FA;
    color: var(--auth-navy);
    font-size: 12px;
    font-weight: 750;
}

.phone-input-wrapper input {
    min-width: 0;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

/* =========================================
   PASSWORD INPUTS
========================================= */

.password-input-wrapper {
    position: relative;
}

.password-input-wrapper input {
    padding-right: 43px !important;
}

.password-input-wrapper.input-with-icon input {
    padding-left: 39px !important;
}

.toggle-password {
    position: absolute;
    top: 50%;
    right: 8px;
    z-index: 2;
    width: 31px;
    height: 31px;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: translateY(-50%);
    border: 0;
    border-radius: 5px;
    background: transparent;
    color: #8791A0;
    cursor: pointer;
    font-size: 15px;
}

.toggle-password:hover {
    background: #F4F5F7;
    color: var(--auth-red);
}

.password-fields-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.password-requirements {
    padding: 13px 14px;
    margin-top: 1px;
    border: 1px solid #EAECF0;
    border-radius: 8px;
    background: #F8F9FA;
}

.password-requirements > p {
    margin: 0 0 10px;
    color: var(--auth-navy);
    font-size: 10px;
    font-weight: 750;
}

.password-rules-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 9px 12px;
}

.password-rule {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #8791A0;
    font-size: 10px;
    line-height: 1.4;
}

.password-rule i {
    font-size: 11px;
}

.password-rule.valid {
    color: var(--auth-green);
}

.password-rule.invalid {
    color: var(--auth-danger);
}

/* =========================================
   ACCOUNT TYPE CARDS
========================================= */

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
    width: 1px;
    height: 1px;
    opacity: 0;
}

.account-type-card {
    position: relative;
    min-height: 112px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 14px 10px;
    border: 1px solid var(--auth-border);
    border-radius: 9px;
    background: #fff;
    text-align: center;
    transition:
        border-color .2s ease,
        background .2s ease,
        box-shadow .2s ease;
}

.account-type-icon {
    width: 33px;
    height: 33px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 2px;
    border-radius: 9px;
    background: #F2F4F7;
    color: var(--auth-navy);
    font-size: 17px;
}

.account-type-card strong {
    color: var(--auth-navy);
    font-size: 12px;
    font-weight: 750;
}

.account-type-card small {
    color: var(--auth-muted);
    font-size: 10px;
}

.account-type-check {
    position: absolute;
    top: 9px;
    right: 9px;
    width: 19px;
    height: 19px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--auth-red);
    color: #fff;
    font-size: 11px;
    opacity: 0;
    transform: scale(.8);
    transition: .2s ease;
}

.account-type-option input:checked + .account-type-card {
    border-color: var(--auth-red);
    background: #FFF9F8;
    box-shadow: 0 0 0 2px rgba(210, 18, 22, .055);
}

.account-type-option input:checked + .account-type-card .account-type-icon {
    background: #FCE9E9;
    color: var(--auth-red);
}

.account-type-option input:checked + .account-type-card strong {
    color: var(--auth-red);
}

.account-type-option input:checked + .account-type-card .account-type-check {
    opacity: 1;
    transform: scale(1);
}

.account-type-option input:focus-visible + .account-type-card {
    outline: 3px solid rgba(210, 18, 22, .2);
    outline-offset: 3px;
}

/* =========================================
   FORM SECTIONS
========================================= */

.form-section {
    padding: 22px 0;
    border-bottom: 1px solid #ECEEF2;
}

.form-section:first-child {
    padding-top: 0;
}

.section-heading {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
}

.section-heading h3 {
    margin: 0 0 5px;
    color: var(--auth-navy);
    font-size: 14px;
    font-weight: 800;
}

.section-heading p {
    margin: 0;
    color: var(--auth-muted);
    font-size: 10px;
    line-height: 1.6;
}

.section-number {
    min-width: 27px;
    height: 27px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #F5F6F8;
    color: #7D8795;
    font-size: 10px;
    font-weight: 800;
}

.section-heading + .auth-form-group {
    margin-top: 0;
}

.password-section {
    border-bottom: 0;
}

/* =========================================
   PROVIDER INFORMATION
========================================= */

.provider-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 13px;
    margin-bottom: 19px;
    border: 1px solid #F0DADB;
    border-radius: 8px;
    background: #FFF8F7;
}

.provider-note > i {
    margin-top: 1px;
    color: var(--auth-red);
    font-size: 15px;
}

.provider-note p {
    margin: 0;
    color: #74585A;
    font-size: 10px;
    line-height: 1.7;
}

.category-help {
    padding: 11px 12px;
    margin-top: 9px;
    border: 1px solid #ECEEF2;
    border-radius: 7px;
    background: #F8F9FA;
    color: var(--auth-muted);
    font-size: 10px;
    line-height: 1.65;
}

.category-help strong {
    display: block;
    margin-bottom: 6px;
    color: var(--auth-navy);
}

.category-help ul {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4px 16px;
    padding-left: 17px;
    margin: 5px 0 0;
}

.category-help li {
    padding: 1px 0;
}

.input-hint {
    display: block;
    margin-top: 6px;
    color: #929AA6;
    font-size: 10px;
}

/* =========================================
   SELECT2 LOCATION DROPDOWNS
========================================= */

#registerForm .select2-container {
    width: 100% !important;
}

#registerForm .select2-container--default .select2-selection--single {
    height: 45px;
    display: flex;
    align-items: center;
    border: 1px solid var(--auth-border);
    border-radius: 7px;
    background: #fff;
}

#registerForm .select2-container--default .select2-selection__rendered {
    padding-left: 13px;
    padding-right: 35px;
    color: var(--auth-navy);
    font-size: 12px;
    line-height: normal;
}

#registerForm .select2-container--default .select2-selection__placeholder {
    color: #A5ACB6;
}

#registerForm .select2-container--default .select2-selection__arrow {
    height: 43px;
    right: 7px;
}

#registerForm .select2-container--default.select2-container--focus
.select2-selection--single,
#registerForm .select2-container--default.select2-container--open
.select2-selection--single {
    border-color: var(--auth-red);
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .075);
}

#registerForm .select2-container--default.select2-container--disabled
.select2-selection--single {
    background: #F3F5F7;
}

.select2-dropdown {
    z-index: 99999;
    overflow: hidden;
    border: 1px solid var(--auth-border) !important;
    border-radius: 7px !important;
}

.select2-container--default .select2-search--dropdown {
    padding: 8px;
}

.select2-container--default .select2-search--dropdown .select2-search__field {
    min-height: 37px;
    padding: 8px 10px;
    border: 1px solid var(--auth-border);
    border-radius: 5px;
    outline: none;
    font-size: 11px;
}

.select2-container--default .select2-results__option {
    padding: 9px 12px;
    color: var(--auth-navy);
    font-size: 11px;
}

.select2-container--default .select2-results__option--highlighted {
    background: var(--auth-red);
    color: #fff;
}

.select2-container--default .select2-results__option--selected {
    background: #FFF0EF;
    color: var(--auth-red);
}

/* =========================================
   VALIDATION FEEDBACK
========================================= */

.field-feedback {
    display: block;
    min-height: 0;
    margin-top: 6px;
    font-size: 10px;
    font-weight: 650;
    line-height: 1.45;
}

.field-feedback:empty {
    display: none;
}

.field-feedback.valid {
    color: var(--auth-green);
}

.field-feedback.invalid {
    color: var(--auth-danger);
}

#loginForm input.is-invalid,
#registerForm input.is-invalid,
#registerForm select.is-invalid,
#registerForm textarea.is-invalid {
    border-color: var(--auth-danger) !important;
}

#loginForm input.is-valid,
#registerForm input.is-valid,
#registerForm select.is-valid,
#registerForm textarea.is-valid {
    border-color: var(--auth-green) !important;
}

.phone-input-wrapper:has(input.is-invalid) {
    border-color: var(--auth-danger);
}

.phone-input-wrapper:has(input.is-valid) {
    border-color: var(--auth-green);
}

#registerForm select.is-invalid + .select2 .select2-selection {
    border-color: var(--auth-danger) !important;
}

#registerForm select.is-valid + .select2 .select2-selection {
    border-color: var(--auth-green) !important;
}

/* =========================================
   SUBMIT BUTTONS
========================================= */

.auth-submit {
    width: 100%;
    min-height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 22px;
    padding: 12px 18px;
    border: 0;
    border-radius: 7px;
    background: var(--auth-red);
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition:
        background .2s ease,
        box-shadow .2s ease,
        transform .2s ease;
}

.auth-submit:hover {
    background: var(--auth-red-dark);
    box-shadow: 0 5px 14px rgba(210, 18, 22, .17);
}

.auth-submit:active {
    transform: translateY(1px);
}

.auth-submit:disabled {
    opacity: .65;
    cursor: wait;
    box-shadow: none;
}

/* =========================================
   LINKS AND MESSAGES
========================================= */

.auth-forgot-row {
    display: flex;
    justify-content: flex-end;
    margin-top: -5px;
    margin-bottom: 4px;
}

.auth-forgot-row a {
    color: var(--auth-red);
    font-size: 11px;
    font-weight: 750;
    text-decoration: none;
}

.auth-forgot-row a:hover {
    color: var(--auth-red-dark);
    text-decoration: underline;
}

.auth-switch {
    margin-top: 23px;
    color: var(--auth-muted);
    font-size: 11px;
    text-align: center;
}

.auth-switch a {
    margin-left: 3px;
    color: var(--auth-red);
    font-weight: 800;
    text-decoration: none;
}

.auth-switch a:hover {
    text-decoration: underline;
}

.auth-bottom-link {
    padding-top: 19px;
    margin-top: 24px;
    border-top: 1px solid #ECEEF2;
    text-align: center;
}

.auth-bottom-link a {
    color: var(--auth-muted);
    font-size: 10px;
    font-weight: 650;
    text-decoration: none;
}

.auth-bottom-link a:hover {
    color: var(--auth-red);
}

.auth-message {
    padding: 12px 14px;
    margin-bottom: 19px;
    border-radius: 7px;
    font-size: 11px;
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

/* =========================================
   REGISTRATION MODALS
========================================= */

.registration-modal {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(14, 26, 48, .66);
    backdrop-filter: blur(3px);
}

.registration-modal.show {
    display: flex;
}

.registration-modal-content {
    position: relative;
    width: 100%;
    max-width: 410px;
    padding: 34px 29px 29px;
    border-radius: 13px;
    background: #fff;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
    animation: authModalIn .2s ease-out;
}

@keyframes authModalIn {
    from {
        opacity: 0;
        transform: translateY(9px) scale(.98);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.registration-success-icon,
.registration-error-icon {
    width: 59px;
    height: 59px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 17px;
    border-radius: 50%;
    font-size: 27px;
}

.registration-success-icon {
    background: #E8F8EF;
    color: var(--auth-green);
}

.registration-error-icon {
    background: #FFF0EF;
    color: var(--auth-red);
}

.modal-eyebrow {
    display: block;
    margin-bottom: 8px;
    color: var(--auth-red);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.registration-modal-content h3 {
    margin: 0 0 10px;
    color: var(--auth-navy);
    font-size: 21px;
    font-weight: 800;
}

.registration-modal-content p {
    margin: 0 0 22px;
    color: var(--auth-muted);
    font-size: 11px;
    line-height: 1.8;
}

.registration-modal-button {
    width: 100%;
    min-height: 45px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 16px;
    border: 0;
    border-radius: 7px;
    background: var(--auth-red);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
}

.registration-modal-button:hover {
    background: var(--auth-red-dark);
    color: #fff;
}

.registration-error-content {
    border-top: 4px solid var(--auth-red);
}

.registration-modal-close {
    position: absolute;
    top: 11px;
    right: 11px;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 6px;
    background: #F1F2F4;
    color: var(--auth-navy);
    cursor: pointer;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 950px) {

    .auth-shell {
        max-width: 760px;
        grid-template-columns: 34% 66%;
    }

    .auth-brand-panel {
        padding: 32px 24px 25px;
    }

    .auth-main {
        padding: 38px 34px 23px;
    }

    .brand-content h2 {
        font-size: 35px;
    }

}

@media (max-width: 720px) {

    .auth-page {
        min-height: auto;
        padding: 20px 12px;
    }

    .auth-shell {
        max-width: 570px;
        min-height: auto;
        display: block;
    }

    .auth-brand-panel {
        display: none;
    }

    .auth-main {
        padding: 30px 28px 22px;
    }

    .auth-mobile-brand {
        display: block;
        margin-bottom: 27px;
    }

    .auth-mobile-brand .auth-brand {
        color: var(--auth-navy);
        font-size: 22px;
    }

    .auth-heading h1 {
        font-size: 27px;
    }

}

@media (max-width: 520px) {

    .auth-page {
        padding: 12px 9px;
    }

    .auth-shell {
        border-radius: 12px;
    }

    .auth-main {
        padding: 25px 19px 19px;
    }

    .auth-heading {
        margin-bottom: 25px;
    }

    .auth-heading h1 {
        font-size: 24px;
    }

    .form-row,
    .password-fields-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .account-type-grid {
        gap: 9px;
    }

    .account-type-card {
        min-height: 105px;
        padding: 12px 6px;
    }

    .account-type-card strong {
        font-size: 11px;
    }

    .account-type-card small {
        font-size: 9px;
    }

    .password-rules-grid {
        grid-template-columns: 1fr;
    }

    .category-help ul {
        grid-template-columns: 1fr;
    }

    .registration-modal-content {
        padding: 30px 21px 23px;
    }

}

@media (max-width: 350px) {

    .auth-main {
        padding-right: 14px;
        padding-left: 14px;
    }

    .account-type-grid {
        grid-template-columns: 1fr;
    }

    .account-type-card {
        min-height: 88px;
    }

}

/* Accessibility: reduce motion when requested. */
@media (prefers-reduced-motion: reduce) {

    .auth-page *,
    .auth-page *::before,
    .auth-page *::after,
    .registration-modal-content {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }

}


/* =========================================
   AUTH PAGE VISIBILITY + FULL-BLEED FIX
   ========================================= */

/* Remove browser default whitespace. */
html,
body {
    margin: 0 !important;
    padding: 0 !important;
}

/* Full-width split-screen layout. */
.auth-page {
    width: 100%;
    min-height: 100vh;
    margin: 0;
    padding: 0;
}

.auth-shell {
    width: 100%;
    max-width: none;
    min-height: 100vh;
    border: 0;
    border-radius: 0;
    box-shadow: none;
}

.auth-brand-panel,
.auth-main {
    min-height: 100vh;
}

/* Restore the complete login form. */
#loginPanel:not([hidden]) {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

#loginPanel:not([hidden]) > #loginForm,
#loginPanel:not([hidden]) > .auth-switch {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

#loginPanel:not([hidden]) .auth-form-group,
#loginPanel:not([hidden]) .auth-forgot-row {
    display: block !important;
    visibility: visible !important;
}

#loginPanel:not([hidden]) .auth-submit {
    visibility: visible !important;
    opacity: 1 !important;
}

/* Preserve the mobile layout. */
@media (max-width: 720px) {
    .auth-page {
        min-height: auto;
        padding: 20px 12px;
    }

    .auth-shell {
        width: 100%;
        max-width: 570px;
        min-height: auto;
        margin: 0 auto;
        border: 1px solid rgba(14, 26, 48, .07);
        border-radius: 17px;
        box-shadow: 0 18px 55px rgba(14, 26, 48, .09);
    }

    .auth-brand-panel,
    .auth-main {
        min-height: auto;
    }
}

@media (max-width: 520px) {
    .auth-page {
        padding: 12px 9px;
    }

    .auth-shell {
        border-radius: 12px;
    }
}

/* =========================================
   SERVORA AUTH - REGISTRATION VISIBILITY
   ========================================= */

/* The old global stylesheet hides every auth panel.
   Explicitly show the registration panel when it is active. */
#registerPanel:not([hidden]) {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

/* Keep the registration form and its contents visible. */
#registerPanel:not([hidden]) #registerForm,
#registerPanel:not([hidden]) .auth-switch {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

/* Ensure the form sections and fields are visible. */
#registerPanel:not([hidden]) .form-section,
#registerPanel:not([hidden]) .auth-form-group,
#registerPanel:not([hidden]) .form-row,
#registerPanel:not([hidden]) .account-type-grid,
#registerPanel:not([hidden]) .auth-submit {
    visibility: visible !important;
    opacity: 1 !important;
}

/* Remove the unwanted whitespace around the desktop layout. */
html,
body {
    margin: 0 !important;
    padding: 0 !important;
}

.auth-page {
    width: 100%;
    margin: 0;
    padding-left: 0;
    padding-right: 0;
}

.auth-shell {
    width: 100%;
    max-width: none;
    border-radius: 0;
}

/* Keep the existing mobile card layout. */
@media (max-width: 720px) {
    .auth-page {
        padding: 20px 12px;
    }

    .auth-shell {
        max-width: 570px;
        border-radius: 17px;
    }
}

@media (max-width: 520px) {
    .auth-page {
        padding: 12px 9px;
    }

    .auth-shell {
        border-radius: 12px;
    }
}

/* =========================================
   SERVORA AUTH - FINAL LAYOUT FIX
   Desktop: fixed left panel, scrollable form
   Mobile: normal page scrolling
   ========================================= */

@media (min-width: 721px) {

    html,
    body {
        margin: 0 !important;
        min-height: 100%;
        overflow-x: hidden !important;
    }

    .auth-page {
        height: 100vh;
        height: 100dvh;
        min-height: 0;
        padding: 0 !important;
        overflow: hidden;
        align-items: stretch;
    }

    .auth-shell {
        height: 100vh;
        height: 100dvh;
        min-height: 0;
        grid-template-columns: 38% 62%;
        overflow: hidden;
    }

    /* Left panel: stays fixed and never scrolls */
    .auth-brand-panel {
        position: relative !important;
        top: auto !important;
        height: 100%;
        min-height: 0;
        overflow: hidden !important;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .brand-content {
        margin-top: auto;
        margin-bottom: auto;
    }

    /* Right panel: scrolls independently */
    .auth-main {
        height: 100%;
        min-height: 0;
        overflow-y: auto !important;
        overflow-x: hidden;
        padding: 40px clamp(28px, 5vw, 65px);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-card {
        width: 100%;
        max-width: 550px;
        height: auto;
        min-height: 0;
        margin: auto;
        overflow: visible;
    }

    .auth-form-panel:not([hidden]) {
        display: block;
        height: auto;
        min-height: 0;
        overflow: visible;
    }

    /* Hide auth footer/legal notice */
    .auth-legal,
    .auth-page footer,
    .auth-shell footer {
        display: none !important;
    }
}

/* Mobile: allow normal scrolling */
@media (max-width: 720px) {

    html,
    body {
        height: auto !important;
        min-height: 100%;
        overflow-y: auto !important;
    }

    .auth-page,
    .auth-shell {
        height: auto !important;
        min-height: 100vh;
        min-height: 100dvh;
        overflow: visible !important;
    }

    .auth-brand-panel,
    .auth-main {
        height: auto !important;
        min-height: 0;
        overflow: visible !important;
    }

    .auth-legal,
    .auth-page footer,
    .auth-shell footer {
        display: none !important;
    }
}
/* Permanently hide footer on login and registration pages */
.auth-page footer,
.auth-shell footer,
.auth-main footer,
.auth-legal,
body:has(.auth-page) footer {
    display: none !important;
    visibility: hidden !important;
    height: 0 !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* =========================================
   SERVORA AUTH - COMPLETE CARD HEIGHT FIX
   Login + Registration
   ========================================= */

*,
*::before,
*::after {
    box-sizing: border-box;
}

/* DESKTOP LAYOUT */
@media (min-width: 721px) {

    html,
    body {
        width: 100%;
        height: 100%;
        min-height: 100%;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
    }

    .auth-page {
        width: 100%;
        height: 100vh;
        height: 100dvh;
        min-height: 0 !important;
        margin: 0;
        padding: 0 !important;
        overflow: hidden !important;
        align-items: stretch;
    }

    .auth-shell {
        width: 100%;
        height: 100%;
        min-height: 0 !important;
        max-width: none;
        margin: 0;
        grid-template-columns: 38% 62%;
        overflow: hidden !important;
        border: 0;
        border-radius: 0;
    }

    /* LEFT NAVY PANEL */
    .auth-brand-panel {
        position: relative !important;
        height: 100%;
        min-height: 0 !important;
        overflow: hidden !important;
        align-self: stretch;
    }

    /* RIGHT COLUMN - INDEPENDENT SCROLLING */
    .auth-main {
        display: flex !important;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start !important;

        width: 100%;
        height: 100%;
        min-width: 0;
        min-height: 0 !important;

        padding: 42px clamp(28px, 5vw, 65px) 50px !important;

        overflow-x: hidden !important;
        overflow-y: auto !important;

        overscroll-behavior-y: contain;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: #C8CBD1 transparent;
    }

    /* PROFESSIONAL SCROLLBAR */
    .auth-main::-webkit-scrollbar {
        width: 7px;
    }

    .auth-main::-webkit-scrollbar-track {
        background: transparent;
    }

    .auth-main::-webkit-scrollbar-thumb {
        background: #C8CBD1;
        border-radius: 20px;
        border: 2px solid transparent;
        background-clip: padding-box;
    }

    .auth-main::-webkit-scrollbar-thumb:hover {
        background: #9299A5;
        border: 2px solid transparent;
        background-clip: padding-box;
    }

    /* CARD MUST GROW TO ITS CONTENT */
    .auth-card {
        display: block !important;

        flex: 0 0 auto !important;
        align-self: center;

        width: 100%;
        max-width: 550px;

        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;

        margin: auto !important;
        padding: 0 0 24px !important;

        overflow: visible !important;

        background: #FFFFFF;
    }

    /* LOGIN AND REGISTRATION PANELS */
    .auth-form-panel:not([hidden]) {
        display: block !important;

        width: 100%;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;

        overflow: visible !important;
    }

    #registerForm,
    #loginForm {
        display: block !important;
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
        overflow: visible !important;
    }

    /* Keep every registration section in normal document flow */
    #registerPanel .form-section,
    #registerPanel .password-section,
    #registerPanel .provider-section {
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
    }

    /* Keep submit button completely visible */
    #registerButton,
    #loginButton {
        position: relative;
        display: flex !important;
        width: 100%;
        min-height: 48px;
        margin-bottom: 8px;
        flex-shrink: 0;
    }

    /* Bottom links remain inside the card */
    .auth-switch {
        display: block;
        margin-top: 23px;
    }

    .auth-bottom-link {
        display: block;
        margin-top: 24px;
        padding-top: 19px;
        padding-bottom: 5px;
    }

    /* Hide legal notice and global footer on auth pages */
    .auth-legal,
    body:has(.auth-page) footer {
        display: none !important;
    }
}

/* MOBILE AND TABLET LAYOUT */
@media (max-width: 720px) {

    html,
    body {
        width: 100%;
        height: auto !important;
        min-height: 100%;
        overflow-x: hidden !important;
        overflow-y: auto !important;
    }

    .auth-page {
        height: auto !important;
        min-height: 100vh !important;
        min-height: 100dvh !important;
        padding: 20px 12px !important;
        overflow: visible !important;
    }

    .auth-shell {
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
        overflow: visible !important;
    }

    .auth-brand-panel {
        display: none !important;
    }

    .auth-main {
        display: block !important;
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
        padding: 30px 28px 25px !important;
        overflow: visible !important;
    }

    .auth-card {
        display: block !important;
        width: 100%;
        max-width: 550px;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
        margin: 0 auto !important;
        padding-bottom: 20px !important;
        overflow: visible !important;
    }

    .auth-form-panel:not([hidden]),
    #registerForm,
    #loginForm {
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
    }

    .auth-legal,
    body:has(.auth-page) footer {
        display: none !important;
    }
}


/* =========================================
   SERVORA AUTH - SPACIOUS WHITE FORM CARD
   ========================================= */

@media (min-width: 721px) {

    /* Right column background and outer spacing */
    .auth-main {
        display: flex !important;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start !important;

        width: 100%;
        height: 100%;
        min-height: 0 !important;

        padding: 40px clamp(28px, 4vw, 55px) 48px !important;

        background: #F4F2EE;

        overflow-x: hidden !important;
        overflow-y: auto !important;

        overscroll-behavior-y: contain;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: #C8CBD1 transparent;
    }

    /* White card */
    .auth-card {
        display: block !important;
        flex: 0 0 auto !important;

        width: 100%;
        max-width: 550px;

        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;

        margin: auto !important;
        padding: 36px 38px 30px !important;

        background: #FFFFFF !important;
        border: 1px solid #E9E7E3;
        border-radius: 16px;

        box-shadow: 0 12px 35px rgba(14, 26, 48, 0.07);

        overflow: visible !important;
    }

    /* Heading spacing */
    .auth-heading {
        margin-bottom: 28px !important;
    }

    /* Form panels */
    .auth-form-panel:not([hidden]) {
        display: block !important;
        width: 100%;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
    }

    #registerForm,
    #loginForm {
        width: 100%;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
    }

    /* Consistent field spacing */
    .auth-form-group {
        margin-bottom: 20px !important;
    }

    .auth-form-group label {
        margin-bottom: 9px !important;
    }

    /* Form sections */
    .form-section {
        padding-top: 24px !important;
        padding-bottom: 24px !important;
    }

    .form-section:first-child {
        padding-top: 0 !important;
    }

    .section-heading {
        margin-bottom: 20px !important;
    }

    .form-row,
    .password-fields-grid {
        column-gap: 16px;
    }

    /* Password checklist */
    .password-requirements {
        margin-top: 5px;
        padding: 15px !important;
    }

    /* Submit button */
    .auth-submit {
        min-height: 49px;
        margin-top: 24px !important;
        margin-bottom: 5px;
    }

    /* Links */
    .auth-switch {
        margin-top: 22px !important;
    }

    .auth-bottom-link {
        margin-top: 25px !important;
        padding-top: 20px !important;
    }

    /* Scrollbar */
    .auth-main::-webkit-scrollbar {
        width: 7px;
    }

    .auth-main::-webkit-scrollbar-track {
        background: transparent;
    }

    .auth-main::-webkit-scrollbar-thumb {
        background: #C8CBD1;
        border-radius: 20px;
        border: 2px solid transparent;
        background-clip: padding-box;
    }

    /* Hide footer and legal notice */
    .auth-legal,
    body:has(.auth-page) footer {
        display: none !important;
    }
}

/* =========================================
   MOBILE CARD SPACING
   ========================================= */

@media (max-width: 720px) {

    .auth-page {
        padding: 20px 14px !important;
        background: #F4F2EE;
    }

    .auth-shell {
        width: 100%;
        height: auto !important;
        overflow: visible !important;
        border: 0;
        border-radius: 16px;
        background: transparent;
        box-shadow: none;
    }

    .auth-main {
        display: block !important;
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
        padding: 0 !important;
        overflow: visible !important;
        background: transparent;
    }

    .auth-card {
        display: block !important;
        width: 100%;
        max-width: 550px;

        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;

        margin: 0 auto !important;
        padding: 24px 22px 25px !important;

        background: #FFFFFF !important;
        border: 1px solid #E9E7E3;
        border-radius: 16px;

        box-shadow: 0 10px 28px rgba(14, 26, 48, 0.06);

        overflow: visible !important;
    }

    .auth-heading {
        margin-bottom: 25px !important;
    }

    .auth-form-group {
        margin-bottom: 18px !important;
    }

    .form-section {
        padding-top: 21px !important;
        padding-bottom: 21px !important;
    }

    .form-section:first-child {
        padding-top: 0 !important;
    }

    .section-heading {
        margin-bottom: 17px !important;
    }

    .auth-submit {
        margin-top: 21px !important;
    }

    .auth-switch {
        margin-top: 20px !important;
    }

    .auth-bottom-link {
        margin-top: 22px !important;
        padding-top: 18px !important;
    }

    .auth-legal,
    body:has(.auth-page) footer {
        display: none !important;
    }
}

/* Small mobile screens */
@media (max-width: 380px) {

    .auth-page {
        padding: 12px 9px !important;
    }

    .auth-card {
        padding: 21px 16px 22px !important;
    }
}

/* =========================================
   FIX: PROVIDER BUSINESS FIELDS VISIBILITY
   ========================================= */

/* Hide provider fields only when the hidden
   attribute is present. */
#providerFields[hidden] {
    display: none !important;
}

/* Show provider fields when Service Provider
   is selected and JavaScript removes hidden. */
#providerFields:not([hidden]) {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    height: auto !important;
    max-height: none !important;
    overflow: visible !important;
}

/* Keep all business information sections visible. */
#providerFields:not([hidden]) .form-section {
    display: block !important;
    visibility: visible !important;
    height: auto !important;
    max-height: none !important;
    overflow: visible !important;
}

/* AUTH PAGES - USE THE SAME HEADER AS HOMEPAGE */

.servora-main-header {
    position: relative !important;
    z-index: 1000 !important;
    display: block !important;
    width: 100% !important;
    visibility: visible !important;
    opacity: 1 !important;
}

@media (min-width: 721px) {
    .auth-page {
        height: calc(100dvh - 76px) !important;
        min-height: 0 !important;
        overflow: hidden !important;
    }

    .auth-shell,
    .auth-brand-panel,
    .auth-main {
        height: 100% !important;
        min-height: 0 !important;
    }
}

@media (max-width: 720px) {
    .auth-page {
        height: auto !important;
        min-height: calc(100dvh - 66px) !important;
        overflow: visible !important;
    }

    .auth-shell {
        height: auto !important;
    }
}



/* =========================================
   AUTH PAGES - REMOVE EXTRA SPACE ABOVE HEADER
========================================= */

/* Keep the shared header flush with the top */
body:has(.auth-page) {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

body:has(.auth-page) .servora-main-header {
    position: relative !important;
    top: 0 !important;
    margin-top: 0 !important;
    padding-top: 0 !important;
    transform: none !important;
}

/* Remove unexpected spacing from navbar */
body:has(.auth-page) .servora-main-header .navbar {
    margin-top: 0 !important;
}

/* Auth content starts immediately below the header */
body:has(.auth-page) .auth-page {
    margin-top: 0 !important;
    padding-top: 0 !important;
}


/* =========================================
   AUTH PAGES - REMOVE TOP GAP
========================================= */

html,
body {
    margin: 0 !important;
    padding: 0 !important;
    width: 100%;
}

/* Header must begin at the top of the viewport */
body:has(.auth-page) > .servora-main-header {
    position: relative !important;
    top: 0 !important;
    left: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    width: 100% !important;
    height: 76px !important;
    min-height: 76px !important;
    transform: none !important;
}

/* Auth split-screen starts immediately below header */
body:has(.auth-page) > .auth-page {
    display: block;
    position: relative;
    top: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    width: 100% !important;
    height: calc(100vh - 76px) !important;
    height: calc(100dvh - 76px) !important;
    min-height: 0 !important;
}

/* Split-screen panels fill the remaining height */
body:has(.auth-page) .auth-shell,
body:has(.auth-page) .auth-brand-panel,
body:has(.auth-page) .auth-main {
    height: 100% !important;
    min-height: 0 !important;
}

/* Preserve mobile header and page scrolling */
@media (max-width: 575px) {
    body:has(.auth-page) > .servora-main-header {
        height: 66px !important;
        min-height: 66px !important;
    }

    body:has(.auth-page) > .auth-page {
        height: auto !important;
        min-height: calc(100dvh - 66px) !important;
        overflow: visible !important;
    }

    body:has(.auth-page) .auth-shell,
    body:has(.auth-page) .auth-brand-panel,
    body:has(.auth-page) .auth-main {
        height: auto !important;
        min-height: 0 !important;
    }
}

</style>
<script>
document.addEventListener('DOMContentLoaded', function () {

    'use strict';

    const appUrl = <?= json_encode(APP_URL) ?>;
    const initialTab = <?= json_encode($activeTab) ?>;

    // =========================================
    // ELEMENT REFERENCES
    // =========================================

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
    const successModalMessage = document.getElementById(
        'registrationSuccessMessage'
    );

    const errorModal = document.getElementById('registrationErrorModal');
    const errorModalMessage = document.getElementById(
        'registrationErrorMessage'
    );

    const closeErrorModalButton = document.getElementById(
        'closeRegistrationError'
    );

    const errorModalOkButton = document.getElementById(
        'registrationErrorOk'
    );

    // =========================================
    // RESPONSE HANDLER
    // =========================================

    async function parseServerResponse(response, requestName = 'Request') {

        const responseText = await response.text();

        // Remove BOM and invisible characters before JSON parsing.
        const cleanResponse = responseText.replace(
            /^[\s\uFEFF\u200B\u2060]+/u,
            ''
        );

        try {

            return JSON.parse(cleanResponse);

        } catch (error) {

            console.error(requestName + ' JSON parsing failed:', error);
            console.error('HTTP status:', response.status);
            console.error(
                'Content-Type:',
                response.headers.get('content-type')
            );

            console.error(
                'Actual server response:',
                JSON.stringify(responseText)
            );

            throw new Error(
                requestName + ': The server returned invalid JSON.'
            );
        }
    }

    // =========================================
    // GENERAL MESSAGE HELPERS
    // =========================================

    function showMessage(message, success = false) {

        if (!authMessage) {
            return;
        }

        authMessage.textContent = message;
        authMessage.style.display = 'block';

        authMessage.classList.remove('success', 'error');

        authMessage.classList.add(
            success ? 'success' : 'error'
        );
    }

    function hideMessage() {

        if (!authMessage) {
            return;
        }

        authMessage.style.display = 'none';
        authMessage.textContent = '';

        authMessage.classList.remove('success', 'error');
    }

    // =========================================
    // FIELD VALIDATION HELPERS
    // =========================================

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

        input.classList.add(
            valid ? 'is-valid' : 'is-invalid'
        );

        feedback.classList.add(
            valid ? 'valid' : 'invalid'
        );

        feedback.textContent = message;
    }

    function showInputError(input, feedbackId, message) {

        setFieldFeedback(
            input,
            feedbackId,
            message,
            false
        );
    }

    function showInputSuccess(input, feedbackId, message) {

        setFieldFeedback(
            input,
            feedbackId,
            message,
            true
        );
    }

    function clearFieldFeedback(input, feedbackId) {

        setFieldFeedback(
            input,
            feedbackId,
            '',
            false
        );
    }

    // =========================================
    // MODAL HELPERS
    // =========================================

    function openModal(modal) {

        if (!modal) {
            return;
        }

        modal.classList.add('show');

        modal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';
    }

    function closeModal(modal) {

        if (!modal) {
            return;
        }

        modal.classList.remove('show');

        modal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';
    }

    function showRegistrationError(message) {

        if (errorModalMessage) {

            errorModalMessage.textContent = message ||
                'Please review your information and try again.';
        }

        openModal(errorModal);

        if (errorModalOkButton) {
            errorModalOkButton.focus();
        }
    }

    if (closeErrorModalButton) {

        closeErrorModalButton.addEventListener(
            'click',
            function () {
                closeModal(errorModal);
            }
        );
    }

    if (errorModalOkButton) {

        errorModalOkButton.addEventListener(
            'click',
            function () {
                closeModal(errorModal);
            }
        );
    }

    if (errorModal) {

        errorModal.addEventListener('click', function (event) {

            if (event.target === errorModal) {
                closeModal(errorModal);
            }
        });
    }

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            errorModal &&
            errorModal.classList.contains('show')
        ) {
            closeModal(errorModal);
        }
    });

    // =========================================
    // EMAIL VALIDATION
    // =========================================

    function isValidEmail(value) {

        return value.length <= 254 &&
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    // =========================================
    // PANEL SWITCHING
    // =========================================

    function showAuthPanel(tab) {

        const showRegistration = tab === 'register';

        loginPanel.hidden = showRegistration;
        registerPanel.hidden = !showRegistration;

        authHeading.textContent = showRegistration
            ? 'Create your account'
            : 'Welcome back';

        authDescription.textContent = showRegistration
            ? 'Join Servora and get started today.'
            : 'Sign in to manage your bookings and services.';

        hideMessage();

        if (showRegistration) {
            updateAccountType();
        }

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    const showRegisterLink = document.getElementById('showRegister');
    const showLoginLink = document.getElementById('showLogin');

    if (showRegisterLink) {

        showRegisterLink.addEventListener('click', function (event) {

            event.preventDefault();

            showAuthPanel('register');
        });
    }

    if (showLoginLink) {

        showLoginLink.addEventListener('click', function (event) {

            event.preventDefault();

            showAuthPanel('login');
        });
    }

    // Set the initial screen.
    showAuthPanel(initialTab);

    // =========================================
    // PASSWORD VISIBILITY
    // =========================================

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

                const shouldShow = target.type === 'password';

                target.type = shouldShow
                    ? 'text'
                    : 'password';

                icon.className = shouldShow
                    ? 'bi bi-eye-slash'
                    : 'bi bi-eye';

                this.setAttribute(
                    'aria-label',
                    shouldShow ? 'Hide password' : 'Show password'
                );

                this.setAttribute(
                    'aria-pressed',
                    shouldShow ? 'true' : 'false'
                );
            });
        }
    );

    // =========================================
    // SELECT2 INITIALIZATION
    // =========================================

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

        console.warn(
            'Select2 is unavailable. Native dropdowns will be used.'
        );
    }

    function refreshSelect(select) {

        if (hasSelect2 && select) {
            jQuery(select).trigger('change.select2');
        }
    }

    function resetLocationSelect(select, placeholder) {

        if (!select) {
            return;
        }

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

        resetLocationSelect(
            select,
            placeholder
        );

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

    // =========================================
    // LOCATION API
    // =========================================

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
                result.message ||
                'Unable to load location information.'
            );
        }

        return result.data || [];
    }

    // These counters prevent older requests from overwriting newer choices.
    let districtRequestId = 0;
    let postOfficeRequestId = 0;

    function clearProviderLocationValues() {

        providerCity.value = '';
        providerState.value = '';
        providerPincode.value = '';

        pincodeDisplay.value = '';

        pincodeDisplay.classList.remove(
            'is-valid',
            'is-invalid'
        );

        clearFieldFeedback(
            pincodeDisplay,
            'pincodeFeedback'
        );
    }

    function updateProviderStateValue() {

        const selectedOption = stateSelect.selectedOptions[0];

        providerState.value =
            selectedOption && stateSelect.value
                ? selectedOption.textContent.trim()
                : '';
    }

    // =========================================
    // LOAD STATES
    // =========================================

    async function loadProviderStates() {

        try {

            stateSelect.disabled = true;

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

    // =========================================
    // LOAD DISTRICTS
    // =========================================

    async function loadProviderDistricts() {

        const requestId = ++districtRequestId;

        // Invalidate any pending post-office request.
        postOfficeRequestId++;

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

        updateProviderStateValue();

        if (!stateSelect.value) {

            resetLocationSelect(
                districtSelect,
                'Select a state first'
            );

            resetLocationSelect(
                postOfficeSelect,
                'Select a district first'
            );

            return;
        }

        const selectedStateId = stateSelect.value;

        try {

            const districts = await fetchLocations(
                appUrl + '/locations/districts?state_id=' +
                encodeURIComponent(selectedStateId)
            );

            // Ignore stale results.
            if (
                requestId !== districtRequestId ||
                selectedStateId !== stateSelect.value
            ) {
                return;
            }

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

            if (requestId !== districtRequestId) {
                return;
            }

            console.error('District loading error:', error);

            resetLocationSelect(
                districtSelect,
                'Unable to load districts'
            );

            districtSelect.disabled = true;

            showInputError(
                stateSelect,
                'stateFeedback',
                'Unable to load districts. Please select the state again.'
            );

            refreshSelect(districtSelect);
        }
    }

    // =========================================
    // LOAD POST OFFICES
    // =========================================

    async function loadProviderPostOffices() {

        const requestId = ++postOfficeRequestId;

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

        const selectedDistrictId = districtSelect.value;

        try {

            const offices = await fetchLocations(
                appUrl + '/locations/post-offices?district_id=' +
                encodeURIComponent(selectedDistrictId)
            );

            // Ignore results belonging to an older district.
            if (
                requestId !== postOfficeRequestId ||
                selectedDistrictId !== districtSelect.value
            ) {
                return;
            }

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

            if (requestId !== postOfficeRequestId) {
                return;
            }

            console.error('Post office loading error:', error);

            resetLocationSelect(
                postOfficeSelect,
                'Unable to load areas'
            );

            postOfficeSelect.disabled = true;

            showInputError(
                districtSelect,
                'districtFeedback',
                'Unable to load areas. Please select the district again.'
            );

            refreshSelect(postOfficeSelect);
        }
    }

    // =========================================
    // UPDATE SELECTED LOCATION VALUES
    // =========================================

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

    // =========================================
    // LOCATION CHANGE EVENTS
    // =========================================

    if (hasSelect2) {

        jQuery(stateSelect).on('change', async function () {

            clearFieldFeedback(stateSelect, 'stateFeedback');

            await loadProviderDistricts();

            updateProviderLocationValues();
        });

        jQuery(districtSelect).on('change', async function () {

            clearFieldFeedback(
                districtSelect,
                'districtFeedback'
            );

            await loadProviderPostOffices();

            updateProviderLocationValues();
        });

        jQuery(postOfficeSelect).on('change', function () {

            updateProviderLocationValues();
        });

    } else {

        stateSelect.addEventListener('change', async function () {

            clearFieldFeedback(stateSelect, 'stateFeedback');

            await loadProviderDistricts();

            updateProviderLocationValues();
        });

        districtSelect.addEventListener('change', async function () {

            clearFieldFeedback(
                districtSelect,
                'districtFeedback'
            );

            await loadProviderPostOffices();

            updateProviderLocationValues();
        });

        postOfficeSelect.addEventListener(
            'change',
            updateProviderLocationValues
        );
    }

    // =========================================
    // ACCOUNT TYPE
    // =========================================

    function updateAccountType() {

        const selected = document.querySelector(
            'input[name="account_type"]:checked'
        );

        const isProvider =
            selected && selected.value === 'provider';

        providerFields.hidden = !isProvider;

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

        if (isProvider && stateSelect.options.length <= 1) {

            loadProviderStates();
        }
    }

    accountTypeInputs.forEach(function (input) {

        input.addEventListener(
            'change',
            updateAccountType
        );
    });

    // =========================================
    // REGISTRATION VALIDATION
    // =========================================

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

        const valid = isValidEmail(
            emailInput.value.trim()
        );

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

        const valid = /^[6-9][0-9]{9}$/.test(
            phoneInput.value
        );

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

    // =========================================
    // PASSWORD REQUIREMENTS
    // =========================================

    function updatePasswordRule(ruleId, valid) {

        const rule = document.getElementById(ruleId);

        if (!rule) {
            return;
        }

        const icon = rule.querySelector('i');

        rule.classList.toggle('valid', valid);
        rule.classList.toggle('invalid', !valid);

        if (icon) {

            icon.className = valid
                ? 'bi bi-check-circle-fill'
                : 'bi bi-circle';
        }
    }

    function validatePassword() {

        const password = passwordInput.value;

        const rules = {

            length:
                password.length >= 8 &&
                password.length <= 64,

            lower:
                /[a-z]/.test(password),

            upper:
                /[A-Z]/.test(password),

            number:
                /[0-9]/.test(password),

            special:
                /[^A-Za-z0-9]/.test(password)
        };

        updatePasswordRule(
            'passwordLength',
            rules.length
        );

        updatePasswordRule(
            'passwordLower',
            rules.lower
        );

        updatePasswordRule(
            'passwordUpper',
            rules.upper
        );

        updatePasswordRule(
            'passwordNumber',
            rules.number
        );

        updatePasswordRule(
            'passwordSpecial',
            rules.special
        );

        const valid = Object.values(rules).every(Boolean);

        if (password.length === 0) {

            clearFieldFeedback(
                passwordInput,
                'passwordFeedback'
            );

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
                'Password does not meet all requirements.'
            );
        }

        if (confirmPasswordInput.value.length > 0) {
            validateConfirmPassword();
        }

        return valid;
    }

    // =========================================
    // CONFIRM PASSWORD
    // =========================================

    function validateConfirmPassword(showRequiredError = false) {

        const confirmation = confirmPasswordInput.value;

        if (!confirmation) {

            if (showRequiredError) {

                showInputError(
                    confirmPasswordInput,
                    'confirmPasswordFeedback',
                    'Please confirm your password.'
                );

            } else {

                clearFieldFeedback(
                    confirmPasswordInput,
                    'confirmPasswordFeedback'
                );
            }

            return false;
        }

        const valid =
            passwordInput.value === confirmation;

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

    // =========================================
    // CATEGORY VALIDATION
    // =========================================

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

    // =========================================
    // CATEGORY SUBCATEGORIES
    // =========================================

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

        if (!Array.isArray(subcategories) || !subcategories.length) {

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

            listItem.textContent = item.name || '';

            list.appendChild(listItem);
        });

        categoryHelp.replaceChildren(
            heading,
            list
        );

        validateCategory();
    });

    // =========================================
    // PROVIDER FIELD VALIDATION
    // =========================================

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
                'Enter a business name (maximum 150 characters).'
            );

            valid = false;

        } else {

            showInputSuccess(
                businessName,
                'businessNameFeedback',
                'Business name looks good.'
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

    // =========================================
    // FOCUS FIRST INVALID FIELD
    // =========================================

    function focusFirstInvalidField() {

        const invalidFields = Array.from(
            registerForm.querySelectorAll('.is-invalid')
        );

        const firstInvalid = invalidFields.find(function (field) {

            if (field.disabled || field.type === 'radio') {
                return false;
            }

            if (field.classList.contains('select2-hidden-accessible')) {
                return true;
            }

            return field.getClientRects().length > 0;
        });

        if (!firstInvalid) {
            return;
        }

        firstInvalid.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        window.setTimeout(function () {

            if (
                firstInvalid.classList.contains('select2-hidden-accessible') &&
                hasSelect2
            ) {

                jQuery(firstInvalid).select2('open');

            } else {

                firstInvalid.focus({
                    preventScroll: true
                });
            }

        }, 350);
    }

    // =========================================
    // LIVE VALIDATION EVENTS
    // =========================================

    nameInput.addEventListener('input', validateName);

    emailInput.addEventListener('input', validateEmail);

    phoneInput.addEventListener('input', function () {

        this.value = this.value
            .replace(/\D/g, '')
            .slice(0, 10);

        validatePhone();
    });

    passwordInput.addEventListener(
        'input',
        validatePassword
    );

    confirmPasswordInput.addEventListener(
        'input',
        function () {
            validateConfirmPassword();
        }
    );

    businessName.addEventListener('input', function () {

        const value = this.value.trim();

        if (value.length > 0 && value.length <= 150) {

            showInputSuccess(
                this,
                'businessNameFeedback',
                'Business name looks good.'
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

    // =========================================
    // LOGIN LIVE VALIDATION
    // =========================================

    loginEmail.addEventListener('input', function () {

        const value = this.value.trim();

        if (!value) {

            clearFieldFeedback(
                this,
                'loginEmailFeedback'
            );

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

            clearFieldFeedback(
                this,
                'loginPasswordFeedback'
            );
        }
    });

    // =========================================
    // LOGIN AJAX SUBMISSION
    // =========================================

    loginForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        const button = document.getElementById('loginButton');

        const originalText = button.innerHTML;

        const email = loginEmail.value.trim();

        const emailValid = isValidEmail(email);

        const passwordValid =
            loginPassword.value.length > 0;

        setFieldFeedback(
            loginEmail,
            'loginEmailFeedback',
            emailValid
                ? ''
                : 'Please enter a valid email address.',
            emailValid
        );

        setFieldFeedback(
            loginPassword,
            'loginPasswordFeedback',
            passwordValid
                ? ''
                : 'Please enter your password.',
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

        button.innerHTML =
            '<span>Signing in...</span><i class="bi bi-arrow-repeat"></i>';

        hideMessage();

        try {

            const response = await fetch(
                appUrl + '/login',
                {
                    method: 'POST',

                    body: new FormData(loginForm),

                    credentials: 'same-origin',

                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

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

    // =========================================
    // RESET REGISTRATION FORM
    // =========================================

    function resetRegistrationForm() {

        registerForm.reset();

        // Reset account type and provider visibility.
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

        // Remove all validation states.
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

        // Reset password requirement indicators.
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

        // Reset password visibility buttons.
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

        // Reset category help.
        categoryHelp.textContent =
            'Select a category to see the services included in it.';

        refreshSelect(stateSelect);
        refreshSelect(districtSelect);
        refreshSelect(postOfficeSelect);
    }

    // =========================================
    // REGISTRATION AJAX SUBMISSION
    // =========================================

    // Prevent duplicate registration requests.
    let registrationSubmitting = false;

    registerForm.addEventListener('submit', async function (event) {

        event.preventDefault();
        event.stopPropagation();

        // Ignore another submit while the first request is running.
        if (registrationSubmitting) {
            return;
        }

        const button = document.getElementById('registerButton');

        const originalText = button.innerHTML;

        const selectedAccount = document.querySelector(
            'input[name="account_type"]:checked'
        );

        const selectedType = selectedAccount
            ? selectedAccount.value
            : '';

        // Validate common registration fields.
        const nameValid = validateName();

        const emailValid = validateEmail();

        const phoneValid = validatePhone();

        const passwordValid = validatePassword();

        const confirmValid = validateConfirmPassword(true);

        // Provider fields are required only for provider accounts.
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

        // Lock the form before sending the request.
        registrationSubmitting = true;

        button.disabled = true;

        button.innerHTML =
            '<span>Creating account...</span><i class="bi bi-arrow-repeat"></i>';

        hideMessage();

        try {

            const response = await fetch(
                registerForm.action,
                {
                    method: 'POST',

                    body: new FormData(registerForm),

                    credentials: 'same-origin',

                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            // Handle unexpected redirects.
            if (response.redirected) {

                console.error(
                    'Registration redirected to:',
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

                } else if (lowerMessage.includes('password')) {

                    if (lowerMessage.includes('match')) {

                        showInputError(
                            confirmPasswordInput,
                            'confirmPasswordFeedback',
                            message
                        );

                    } else {

                        showInputError(
                            passwordInput,
                            'passwordFeedback',
                            message
                        );
                    }
                }

                focusFirstInvalidField();

                return;
            }

            // =====================================
            // REGISTRATION SUCCESS
            // =====================================

            if (result.email_sent === true) {

                if (selectedType === 'provider') {

                    successModalMessage.textContent =
                        'Your provider application has been submitted successfully. A verification email has been sent to your inbox. Please verify your email address before logging in. Your provider application will then await admin review.';

                } else {

                    successModalMessage.textContent =
                        'Your customer account has been created successfully. A verification email has been sent to your inbox. Please verify your email address before logging in to Servora.';
                }

            } else {

                successModalMessage.textContent =
                    result.message ||
                    'Your account was created, but the verification email could not be sent. Please try again later.';
            }

            // Show success modal.
            openModal(successModal);

            // Reset registration form.
            resetRegistrationForm();

        } catch (error) {

            console.error('Registration error:', error);

            showRegistrationError(
                'We could not read the server response. Your account may already have been created. Please check your email before trying to register again.'
            );

        } finally {

            registrationSubmitting = false;

            button.disabled = false;

            button.innerHTML = originalText;
        }
    });

    // =========================================
    // PASSWORD RESET SUCCESS MESSAGE
    // =========================================

    const passwordResetStatus = new URLSearchParams(
        window.location.search
    ).get('password_reset');

    if (passwordResetStatus === 'success') {

        showMessage(
            'Your password has been reset successfully. You can now log in to Servora.',
            true
        );
    }

    // =========================================
    // EMAIL VERIFICATION RESULT
    // =========================================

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