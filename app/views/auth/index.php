
<?php

// Start session if needed.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create CSRF token.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

// Determine which authentication screen to show.
$activeTab = $activeTab ?? 'login';

if (!in_array($activeTab, ['login', 'register'], true)) {
    $activeTab = 'login';
}

// Include header.
include APP_ROOT . '/app/views/layouts/header.php';

?>

<section class="auth-page">

    <div class="auth-container">
        <div class="auth-card">

            <!-- Welcome heading -->
            <div class="auth-heading">

                <h1 id="authHeading">
                    <?= $activeTab === 'register' ? 'Create your account' : 'Welcome back' ?>
                </h1>

                <p id="authDescription">
                    <?= $activeTab === 'register'
                        ? 'Join Servora and get started with trusted services.'
                        : 'Sign in to manage your bookings, services and reviews.' ?>
                </p>

            </div>


            <!-- Authentication message -->
            <div
                id="authMessage"
                class="auth-message"
                role="alert"
                aria-live="polite"
                style="display:none;"
            ></div>


            <!-- ================= LOGIN PANEL ================= -->

            <div
                id="loginPanel"
                class="auth-form-panel"
                style="<?= $activeTab === 'login' ? 'display:block !important;' : 'display:none !important;' ?>"
            >

                <form id="loginForm" method="POST" novalidate>

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >


                    <!-- Email -->
                    <div class="auth-form-group">

                        <label for="loginEmail">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="loginEmail"
                            name="email"
                            maxlength="254"
                            autocomplete="email"
                            placeholder="Enter your email"
                            required
                        >

                        <small
                            id="loginEmailFeedback"
                            class="field-feedback"
                        ></small>

                    </div>


                    <!-- Password -->
                    <div class="auth-form-group">

                        <label for="loginPassword">
                            Password
                        </label>

                        <div class="password-input-wrapper">

                            <input
                                type="password"
                                id="loginPassword"
                                name="password"
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="loginPassword"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                        <small
                            id="loginPasswordFeedback"
                            class="field-feedback"
                        ></small>

                    </div>


                    <!-- Login button -->
                    <button
                        type="submit"
                        class="auth-submit"
                        id="loginButton"
                    >
                        Sign in
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>


                <!-- Create account link -->
                <div class="auth-switch">

                    <p>
                        Don't have an account?

                        <a href="<?= APP_URL ?>/register" id="showRegister">
                            Create now
                        </a>
                    </p>

                </div>

            </div>


            <!-- ================= REGISTER PANEL ================= -->

            <div
                id="registerPanel"
                class="auth-form-panel"
                style="<?= $activeTab === 'register' ? 'display:block !important;' : 'display:none !important;' ?>"
            >

                <form
                    id="registerForm"
                    method="POST"
                    action="<?= APP_URL ?>/register"
                    novalidate
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >


                    <!-- Account type -->
                    <div class="auth-form-group">

                        <label class="form-label fw-semibold">
                            I want to join as
                        </label>

                        <div class="row g-3">

                            <!-- Customer -->
                            <div class="col-6">

                                <label class="account-type-option">

                                    <input
                                        type="radio"
                                        name="account_type"
                                        value="customer"
                                        checked
                                    >

                                    <div class="account-type-card">

                                        <i class="bi bi-person fs-3"></i>

                                        <div class="fw-semibold mt-2">
                                            Customer
                                        </div>

                                        <small class="text-muted">
                                            Book services
                                        </small>

                                    </div>

                                </label>

                            </div>


                            <!-- Provider -->
                            <div class="col-6">

                                <label class="account-type-option">

                                    <input
                                        type="radio"
                                        name="account_type"
                                        value="provider"
                                    >

                                    <div class="account-type-card">

                                        <i class="bi bi-tools fs-3"></i>

                                        <div class="fw-semibold mt-2">
                                            Provider
                                        </div>

                                        <small class="text-muted">
                                            Offer services
                                        </small>

                                    </div>

                                </label>

                            </div>

                        </div>

                    </div>


                    <!-- Full name -->
                    <div class="auth-form-group">

                        <label for="registerName">
                            Full Name
                        </label>

                        <input
                            type="text"
                            id="registerName"
                            name="name"
                            minlength="2"
                            maxlength="50"
                            autocomplete="name"
                            placeholder="Enter your full name"
                            required
                        >

                        <small
                            id="nameFeedback"
                            class="field-feedback"
                        ></small>

                    </div>


                    <!-- Email -->
                    <div class="auth-form-group">

                        <label for="registerEmail">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="registerEmail"
                            name="email"
                            maxlength="254"
                            autocomplete="email"
                            placeholder="you@example.com"
                            required
                        >

                        <small
                            id="emailFeedback"
                            class="field-feedback"
                        ></small>

                    </div>


                    <!-- Mobile number -->
                    <div class="auth-form-group">

                        <label for="registerPhone">
                            Mobile Number
                        </label>

                        <div class="phone-input-wrapper">

                            <span class="phone-prefix">
                                +91
                            </span>

                            <input
                                type="tel"
                                id="registerPhone"
                                name="phone"
                                minlength="10"
                                maxlength="10"
                                inputmode="numeric"
                                autocomplete="tel-national"
                                placeholder="10-digit mobile number"
                                required
                            >

                        </div>

                        <small
                            id="phoneFeedback"
                            class="field-feedback"
                        ></small>

                    </div>


                    <!-- Password -->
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
                                placeholder="Create a strong password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="registerPassword"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                        <small
                            id="passwordFeedback"
                            class="field-feedback"
                        ></small>


                        <!-- Password requirements -->
                        <div class="password-requirements">

                            <small id="passwordLength" class="password-rule">
                                <i class="bi bi-circle"></i>
                                At least 8 characters
                            </small>

                            <small id="passwordLower" class="password-rule">
                                <i class="bi bi-circle"></i>
                                One lowercase letter
                            </small>

                            <small id="passwordUpper" class="password-rule">
                                <i class="bi bi-circle"></i>
                                One uppercase letter
                            </small>

                            <small id="passwordNumber" class="password-rule">
                                <i class="bi bi-circle"></i>
                                One number
                            </small>

                            <small id="passwordSpecial" class="password-rule">
                                <i class="bi bi-circle"></i>
                                One special character
                            </small>

                        </div>

                    </div>


                    <!-- Confirm password -->
                    <div class="auth-form-group">

                        <label for="confirmPassword">
                            Confirm Password
                        </label>

                        <div class="password-input-wrapper">

                            <input
                                type="password"
                                id="confirmPassword"
                                name="confirm_password"
                                autocomplete="new-password"
                                placeholder="Re-enter your password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="confirmPassword"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                        <small
                            id="confirmPasswordFeedback"
                            class="field-feedback"
                        ></small>

                    </div>


                    <!-- ================= PROVIDER INFORMATION ================= -->

                    <div id="providerFields" class="d-none">

                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">
                            Provider Information
                        </h5>

                        <p class="text-muted small">
                            Submit your business information for admin review.
                            Provider features will be available after approval.
                        </p>


                        <!-- Main category -->
                        <div class="auth-form-group">

                            <label for="mainCategory">
                                Main Service Category
                            </label>

                            <select
                                id="mainCategory"
                                name="main_category_id"
                            >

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
                                        ) ?>"
                                    >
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
                                class="field-feedback"
                            ></small>

                            <div id="categoryHelp" class="category-help">

                                <small>
                                    Select a category to see the services included in it.
                                </small>

                            </div>

                        </div>


                        <!-- Business name -->
                        <div class="auth-form-group">

                            <label for="businessName">
                                Business Name
                            </label>

                            <input
                                type="text"
                                id="businessName"
                                name="business_name"
                                maxlength="150"
                                placeholder="Your business name"
                            >

                            <small
                                id="businessNameFeedback"
                                class="field-feedback"
                            ></small>

                        </div>


                        <!-- Description -->
                        <div class="auth-form-group">

                            <label for="providerDescription">
                                Business Description
                            </label>

                            <textarea
                                id="providerDescription"
                                name="description"
                                rows="4"
                                minlength="30"
                                maxlength="2000"
                                placeholder="Describe your experience and services"
                            ></textarea>

                            <small
                                id="descriptionFeedback"
                                class="field-feedback"
                            ></small>

                        </div>


                        <!-- Address -->
                        <div class="auth-form-group">

                            <label for="providerAddress">
                                Business Address
                            </label>

                            <textarea
                                id="providerAddress"
                                name="address"
                                rows="2"
                                maxlength="255"
                                placeholder="Enter your business address"
                            ></textarea>

                            <small
                                id="addressFeedback"
                                class="field-feedback"
                            ></small>

                        </div>


                        <!-- City -->
                        <div class="auth-form-group">

                            <label for="providerCity">
                                City
                            </label>

                            <input
                                type="text"
                                id="providerCity"
                                name="city"
                                maxlength="100"
                                placeholder="Enter city"
                            >

                            <small
                                id="cityFeedback"
                                class="field-feedback"
                            ></small>

                        </div>


                        <!-- State -->
                        <div class="auth-form-group">

                            <label for="providerState">
                                State
                            </label>

                            <input
                                type="text"
                                id="providerState"
                                name="state"
                                maxlength="100"
                                placeholder="Enter state"
                            >

                            <small
                                id="stateFeedback"
                                class="field-feedback"
                            ></small>

                        </div>


                        <!-- Pincode -->
                        <div class="auth-form-group">

                            <label for="providerPincode">
                                Pincode
                            </label>

                            <input
                                type="text"
                                id="providerPincode"
                                name="pincode"
                                minlength="6"
                                maxlength="6"
                                inputmode="numeric"
                                placeholder="6-digit pincode"
                            >

                            <small
                                id="pincodeFeedback"
                                class="field-feedback"
                            ></small>

                        </div>


                        <!-- Provider application notice -->
                        <div class="alert alert-info mt-3">

                            <i class="bi bi-info-circle me-1"></i>

                            Your provider application will remain pending
                            until it is reviewed by Servora admin.

                        </div>

                    </div>


                    <!-- Register button -->
                    <button
                        type="submit"
                        class="auth-submit"
                        id="registerButton"
                    >
                        Create Account
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>


                <!-- Login link -->
                <div class="auth-switch">

                    <p>
                        Already have an account?

                        <a href="<?= APP_URL ?>/login" id="showLogin">
                            Login
                        </a>
                    </p>

                </div>

            </div>


            <!-- Back to homepage -->
            <div class="auth-back">

                <a href="<?= APP_URL ?>/">
                    <i class="bi bi-arrow-left"></i>
                    Back to homepage
                </a>

            </div>

        </div>
    </div>

</section>


<!-- ================= REGISTRATION SUCCESS MODAL ================= -->

<div
    id="registrationSuccessModal"
    class="registration-modal"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-labelledby="registrationSuccessTitle"
>

    <div class="registration-modal-content">

        <div class="registration-success-icon">
            <i class="bi bi-check-lg"></i>
        </div>

        <h3 id="registrationSuccessTitle">
            Registration Successful!
        </h3>

        <p id="registrationSuccessMessage">
            Your account has been created successfully.
            You can now log in to Servora.
        </p>

        <a
            href="<?= APP_URL ?>/login"
            class="registration-login-button"
        >
            Login Now
            <i class="bi bi-arrow-right"></i>
        </a>

    </div>

</div>


<style>

/* Authentication switch */
.auth-switch {
    margin-top: 24px;
    text-align: center;
    color: #64748b;
    font-size: 14px;
}

.auth-switch p {
    margin-bottom: 0;
}

.auth-switch a {
    color: var(--primary, #2457D6);
    font-weight: 600;
    text-decoration: none;
}

.auth-switch a:hover {
    color: var(--primary-dark, #1744B5);
    text-decoration: underline;
}


/* Authentication panels */
#loginPanel,
#registerPanel {
    opacity: 1;
    visibility: visible;
}


/* Account type cards */
.account-type-option {
    display: block;
    cursor: pointer;
}

.account-type-option input {
    position: absolute;
    opacity: 0;
    width: 1px;
    height: 1px;
}

.account-type-card {
    border: 1px solid var(--border, #E8EDF5);
    border-radius: 14px;
    padding: 18px 12px;
    text-align: center;
    transition: .2s ease;
}

.account-type-option input:checked + .account-type-card {
    border-color: var(--primary, #2457D6);
    background: rgba(36, 87, 214, .06);
    color: var(--primary, #2457D6);
}

.account-type-card:hover {
    border-color: var(--primary, #2457D6);
}


/* Registration inputs */
#registerForm input:not([type="radio"]),
#registerForm select,
#registerForm textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid var(--border, #E8EDF5);
    border-radius: 10px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

#registerForm .account-type-option input {
    width: auto;
    padding: 0;
}


/* Password input wrapper */
.password-input-wrapper {
    position: relative;
    width: 100%;
}

/* Leave space for the eye icon */
.password-input-wrapper input {
    width: 100%;
    padding-right: 48px !important;
}

/* Password visibility button */
.toggle-password {
    position: absolute;
    top: 50%;
    right: 14px;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #64748b;
    font-size: 18px;
    cursor: pointer;
    padding: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color .2s ease;
}

.toggle-password:hover {
    color: var(--primary, #2457D6);
}

.toggle-password:focus-visible {
    outline: 2px solid var(--primary, #2457D6);
    outline-offset: 3px;
    border-radius: 4px;
}


/* Validation feedback */
.field-feedback {
    display: block;
    min-height: 0;
    margin-top: 6px;
    font-size: 12px;
}

.field-feedback:empty {
    display: none;
}

.field-feedback.valid {
    color: #198754;
}

.field-feedback.invalid {
    color: #dc3545;
}


/* Invalid fields */
#registerForm input.is-invalid,
#registerForm select.is-invalid,
#registerForm textarea.is-invalid,
#loginForm input.is-invalid {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 3px rgba(220, 53, 69, .10);
}


/* Valid fields */
#registerForm input.is-valid,
#registerForm select.is-valid,
#registerForm textarea.is-valid,
#loginForm input.is-valid {
    border-color: #198754 !important;
}


/* Password requirements */
.password-requirements {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin-top: 10px;
}

.password-rule {
    color: #64748b;
    font-size: 12px;
}

.password-rule.valid {
    color: #198754;
}

.password-rule.invalid {
    color: #dc3545;
}


/* Phone input */
.phone-input-wrapper {
    display: flex;
    align-items: center;
    border: 1px solid var(--border, #E8EDF5);
    border-radius: 10px;
    overflow: hidden;
}

.phone-prefix {
    padding: 12px;
    background: #f6f8fc;
    border-right: 1px solid var(--border, #E8EDF5);
    color: #475569;
}

.phone-input-wrapper input {
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}


/* Category examples */
.category-help {
    margin-top: 10px;
    padding: 12px;
    background: #f6f8fc;
    border-radius: 10px;
    font-size: 13px;
    color: #64748b;
}

.category-help strong {
    color: var(--dark, #17243A);
}

.category-help ul {
    margin: 8px 0 0;
    padding-left: 20px;
}


/* Authentication messages */
.auth-message.success {
    color: #198754;
    background: #e8f8ef;
    border: 1px solid #b7e4c7;
    padding: 12px 14px;
    border-radius: 10px;
    margin-bottom: 18px;
}

.auth-message.error {
    color: #dc3545;
    background: #fff0f1;
    border: 1px solid #f5c2c7;
    padding: 12px 14px;
    border-radius: 10px;
    margin-bottom: 18px;
}


/* Registration success modal */
.registration-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(15, 23, 42, .65);
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.registration-modal.show {
    display: flex;
}

.registration-modal-content {
    width: 100%;
    max-width: 420px;
    background: #fff;
    border-radius: 18px;
    padding: 35px 28px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0, 0, 0, .18);
    animation: registrationPopup .25s ease;
}

.registration-success-icon {
    width: 68px;
    height: 68px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: #e8f8ef;
    color: #198754;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
}

.registration-modal-content h3 {
    color: #17243A;
    font-size: 23px;
    font-weight: 700;
    margin-bottom: 12px;
}

.registration-modal-content p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 24px;
}

.registration-login-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 13px 20px;
    border-radius: 10px;
    background: var(--primary, #2457D6);
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    transition: .2s ease;
}

.registration-login-button:hover {
    background: var(--primary-dark, #1744B5);
    color: #fff;
}


/* Modal animation */
@keyframes registrationPopup {

    from {
        opacity: 0;
        transform: translateY(15px) scale(.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

}

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    // Application URL.
    const appUrl = <?= json_encode(APP_URL) ?>;


    // Authentication panels.
    const loginPanel = document.getElementById('loginPanel');
    const registerPanel = document.getElementById('registerPanel');

    const showRegisterLink = document.getElementById('showRegister');
    const showLoginLink = document.getElementById('showLogin');

    const authHeading = document.getElementById('authHeading');
    const authDescription = document.getElementById('authDescription');
    const authMessage = document.getElementById('authMessage');


    // Login fields.
    const loginForm = document.getElementById('loginForm');
    const loginEmail = document.getElementById('loginEmail');
    const loginPassword = document.getElementById('loginPassword');


    // Registration fields.
    const registerForm = document.getElementById('registerForm');

    const nameInput = document.getElementById('registerName');
    const emailInput = document.getElementById('registerEmail');
    const phoneInput = document.getElementById('registerPhone');

    const passwordInput = document.getElementById('registerPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');

    const providerFields = document.getElementById('providerFields');
    const mainCategory = document.getElementById('mainCategory');
    const categoryHelp = document.getElementById('categoryHelp');

    const accountTypeInputs = document.querySelectorAll(
        'input[name="account_type"]'
    );


    // Success modal.
    const successModal = document.getElementById(
        'registrationSuccessModal'
    );


    // Show authentication message.
    function showMessage(message, success) {

        authMessage.textContent = message;
        authMessage.style.display = 'block';

        authMessage.classList.remove('success', 'error');

        authMessage.classList.add(
            success ? 'success' : 'error'
        );

    }


    // Hide authentication message.
    function hideMessage() {

        authMessage.style.display = 'none';
        authMessage.textContent = '';

        authMessage.classList.remove('success', 'error');

    }


    // Switch to registration.
    showRegisterLink.addEventListener('click', function (event) {

        event.preventDefault();

        loginPanel.style.setProperty('display', 'none', 'important');
        registerPanel.style.setProperty('display', 'block', 'important');

        authHeading.textContent = 'Create your account';

        authDescription.textContent =
            'Join Servora and get started with trusted services.';

        hideMessage();

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    });


    // Switch to login.
    showLoginLink.addEventListener('click', function (event) {

        event.preventDefault();

        registerPanel.style.setProperty('display', 'none', 'important');
        loginPanel.style.setProperty('display', 'block', 'important');

        authHeading.textContent = 'Welcome back';

        authDescription.textContent =
            'Sign in to manage your bookings, services and reviews.';

        hideMessage();

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    });


    // Set field feedback.
    function setFieldFeedback(input, feedbackId, message, valid) {

        const feedback = document.getElementById(feedbackId);

        input.classList.remove('is-valid', 'is-invalid');

        feedback.classList.remove('valid', 'invalid');

        if (message === '') {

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


    // Show an input error.
    function showInputError(input, feedbackId, message) {

        setFieldFeedback(
            input,
            feedbackId,
            message,
            false
        );

    }


    // Show an input success.
    function showInputSuccess(input, feedbackId, message) {

        setFieldFeedback(
            input,
            feedbackId,
            message,
            true
        );

    }


    // Focus the first invalid field.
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

            firstInvalid.focus({
                preventScroll: true
            });

        }, 400);

    }


    // Show or hide provider fields.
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

        providerFields.querySelectorAll(
            'input, select, textarea'
        ).forEach(function (field) {

            field.required = isProvider;

        });

        if (!isProvider) {

            providerFields.querySelectorAll(
                '.is-invalid, .is-valid'
            ).forEach(function (field) {

                field.classList.remove('is-invalid', 'is-valid');

            });

            providerFields.querySelectorAll(
                '.field-feedback'
            ).forEach(function (feedback) {

                feedback.textContent = '';
                feedback.classList.remove('valid', 'invalid');

            });

        }

    }


    accountTypeInputs.forEach(function (input) {

        input.addEventListener('change', updateAccountType);

    });

    updateAccountType();


    // Validate name.
    function validateName() {

        const value = nameInput.value.trim();

        const pattern =
            /^[\p{L}\p{M}][\p{L}\p{M} .'-]{1,49}$/u;

        const valid = pattern.test(value);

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


    // Validate email.
    function validateEmail() {

        const value = emailInput.value.trim();

        const valid =
            value.length <= 254 &&
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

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


    // Validate phone.
    function validatePhone() {

        const value = phoneInput.value;

        const valid = /^[6-9][0-9]{9}$/.test(value);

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


    // Update password requirement.
    function updatePasswordRule(ruleId, valid) {

        const rule = document.getElementById(ruleId);
        const icon = rule.querySelector('i');

        rule.classList.toggle('valid', valid);
        rule.classList.toggle('invalid', !valid);

        icon.className = valid
            ? 'bi bi-check-circle-fill'
            : 'bi bi-circle';

    }


    // Validate password strength.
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

        updatePasswordRule('passwordLength', rules.length);
        updatePasswordRule('passwordLower', rules.lower);
        updatePasswordRule('passwordUpper', rules.upper);
        updatePasswordRule('passwordNumber', rules.number);
        updatePasswordRule('passwordSpecial', rules.special);

        const valid = Object.values(rules).every(Boolean);

        if (password.length === 0) {

            passwordInput.classList.remove('is-valid', 'is-invalid');

            document.getElementById(
                'passwordFeedback'
            ).textContent = '';

        } else if (!valid) {

            showInputError(
                passwordInput,
                'passwordFeedback',
                'Password does not meet all the requirements.'
            );

        } else {

            showInputSuccess(
                passwordInput,
                'passwordFeedback',
                'Strong password.'
            );

        }

        validateConfirmPassword();

        return valid;

    }


    // Validate password confirmation.
    function validateConfirmPassword() {

        const password = passwordInput.value;
        const confirmation = confirmPasswordInput.value;

        const valid =
            confirmation.length > 0 &&
            password === confirmation;

        if (confirmation.length === 0) {

            confirmPasswordInput.classList.remove(
                'is-valid',
                'is-invalid'
            );

            document.getElementById(
                'confirmPasswordFeedback'
            ).textContent = '';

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


    // Validate category.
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


    // Display subcategory examples.
    mainCategory.addEventListener('change', function () {

        const selectedOption = mainCategory.options[
            mainCategory.selectedIndex
        ];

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


    // Validate provider fields individually.
    function validateProviderFields() {

        let valid = true;

        const businessName = document.getElementById('businessName');
        const description = document.getElementById('providerDescription');
        const address = document.getElementById('providerAddress');
        const city = document.getElementById('providerCity');
        const state = document.getElementById('providerState');
        const pincode = document.getElementById('providerPincode');

        const fields = [

            {
                input: businessName,
                feedback: 'businessNameFeedback',
                check: businessName.value.trim().length > 0 &&
                       businessName.value.trim().length <= 150,
                error: 'Please enter a business name (maximum 150 characters).'
            },

            {
                input: description,
                feedback: 'descriptionFeedback',
                check: description.value.trim().length >= 30 &&
                       description.value.trim().length <= 2000,
                error: 'Description must contain 30 to 2000 characters.'
            },

            {
                input: address,
                feedback: 'addressFeedback',
                check: address.value.trim().length > 0 &&
                       address.value.trim().length <= 255,
                error: 'Please enter your business address.'
            },

            {
                input: city,
                feedback: 'cityFeedback',
                check: city.value.trim().length > 0 &&
                       city.value.trim().length <= 100,
                error: 'Please enter a valid city.'
            },

            {
                input: state,
                feedback: 'stateFeedback',
                check: state.value.trim().length > 0 &&
                       state.value.trim().length <= 100,
                error: 'Please enter a valid state.'
            },

            {
                input: pincode,
                feedback: 'pincodeFeedback',
                check: /^[0-9]{6}$/.test(pincode.value.trim()),
                error: 'Please enter a valid 6-digit pincode.'
            }

        ];

        fields.forEach(function (field) {

            if (!field.check) {

                showInputError(
                    field.input,
                    field.feedback,
                    field.error
                );

                valid = false;

            } else {

                showInputSuccess(
                    field.input,
                    field.feedback,
                    'Looks good.'
                );

            }

        });

        return valid;

    }


    // Live validation listeners.
    nameInput.addEventListener('input', validateName);
    emailInput.addEventListener('input', validateEmail);


    phoneInput.addEventListener('input', function () {

        phoneInput.value = phoneInput.value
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
        validateConfirmPassword
    );


    // Live provider field validation.
    document.getElementById('businessName').addEventListener('input', function () {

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


    document.getElementById('providerDescription').addEventListener('input', function () {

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


    document.getElementById('providerAddress').addEventListener('input', function () {

        const value = this.value.trim();

        if (value.length > 0 && value.length <= 255) {

            showInputSuccess(
                this,
                'addressFeedback',
                'Looks good.'
            );

        } else {

            showInputError(
                this,
                'addressFeedback',
                'Please enter your business address.'
            );

        }

    });


    document.getElementById('providerCity').addEventListener('input', function () {

        const valid = this.value.trim().length > 0;

        if (valid) {

            showInputSuccess(
                this,
                'cityFeedback',
                'Looks good.'
            );

        } else {

            showInputError(
                this,
                'cityFeedback',
                'Please enter your city.'
            );

        }

    });


    document.getElementById('providerState').addEventListener('input', function () {

        const valid = this.value.trim().length > 0;

        if (valid) {

            showInputSuccess(
                this,
                'stateFeedback',
                'Looks good.'
            );

        } else {

            showInputError(
                this,
                'stateFeedback',
                'Please enter your state.'
            );

        }

    });


    document.getElementById('providerPincode').addEventListener('input', function () {

        this.value = this.value
            .replace(/\D/g, '')
            .slice(0, 6);

        const valid = /^[0-9]{6}$/.test(this.value);

        if (valid) {

            showInputSuccess(
                this,
                'pincodeFeedback',
                'Pincode looks valid.'
            );

        } else {

            showInputError(
                this,
                'pincodeFeedback',
                'Enter a valid 6-digit pincode.'
            );

        }

    });


    // Login email feedback.
    loginEmail.addEventListener('input', function () {

        const value = this.value.trim();

        const valid =
            value.length <= 254 &&
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

        if (value === '') {

            this.classList.remove('is-valid', 'is-invalid');

            document.getElementById(
                'loginEmailFeedback'
            ).textContent = '';

            return;

        }

        setFieldFeedback(
            this,
            'loginEmailFeedback',
            valid
                ? 'Email format looks valid.'
                : 'Enter a valid email address.',
            valid
        );

    });


    // Login password feedback.
    loginPassword.addEventListener('input', function () {

        const valid = this.value.length > 0;

        if (valid) {

            this.classList.remove('is-invalid');

            document.getElementById(
                'loginPasswordFeedback'
            ).textContent = '';

        }

    });


    // Password visibility toggle for all password fields.
    document.querySelectorAll('.toggle-password').forEach(function (button) {

        button.addEventListener('click', function () {

            const targetId = this.dataset.target;

            const passwordField = document.getElementById(targetId);

            const icon = this.querySelector('i');

            if (!passwordField || !icon) {
                return;
            }

            const isHidden = passwordField.type === 'password';

            // Change password visibility.
            passwordField.type = isHidden ? 'text' : 'password';

            // Change eye icon.
            icon.className = isHidden
                ? 'bi bi-eye-slash'
                : 'bi bi-eye';

            // Update accessibility attributes.
            this.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );

            this.setAttribute(
                'aria-pressed',
                isHidden ? 'true' : 'false'
            );

        });

    });


    // Submit login form using AJAX.
    loginForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        const button = document.getElementById('loginButton');

        const originalText = button.innerHTML;

        const email = loginEmail.value.trim();

        const emailValid =
            email.length <= 254 &&
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        const passwordValid = loginPassword.value.length > 0;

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

            const result = await response.json();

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
                'Something went wrong. Please try again.',
                false
            );

        } finally {

            button.disabled = false;
            button.innerHTML = originalText;

        }

    });


    // Submit registration form using AJAX.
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


        // Validate common fields.
        const nameValid = validateName();

        const emailValid = validateEmail();

        const phoneValid = validatePhone();

        const passwordValid = validatePassword();

        const confirmValid = validateConfirmPassword();


        // Validate provider fields if provider is selected.
        const categoryValid =
            selectedType !== 'provider' || validateCategory();

        const providerValid =
            selectedType !== 'provider' || validateProviderFields();


        // Stop submission if validation fails.
        if (
            !nameValid ||
            !emailValid ||
            !phoneValid ||
            !passwordValid ||
            !confirmValid ||
            !categoryValid ||
            !providerValid
        ) {

            showMessage(
                'Please correct the highlighted fields before continuing.',
                false
            );

            focusFirstInvalidField();

            return;

        }


        button.disabled = true;
        button.textContent = 'Creating account...';

        hideMessage();

        try {

            const response = await fetch(
                registerForm.action,
                {
                    method: 'POST',
                    body: new FormData(registerForm),
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {

                const message = result.message ||
                    'Unable to create your account.';

                showMessage(message, false);

                // Highlight known server-side email errors.
                const lowerMessage = message.toLowerCase();

                if (lowerMessage.includes('email')) {

                    showInputError(
                        emailInput,
                        'emailFeedback',
                        message
                    );

                    emailInput.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    emailInput.focus();

                } else if (
                    lowerMessage.includes('mobile') ||
                    lowerMessage.includes('phone')
                ) {

                    showInputError(
                        phoneInput,
                        'phoneFeedback',
                        message
                    );

                    phoneInput.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    phoneInput.focus();

                }

                return;

            }


            // Registration successful.
            // Display success popup instead of redirecting.
            const successTitle = document.getElementById(
                'registrationSuccessTitle'
            );

            const successDescription = document.getElementById(
                'registrationSuccessMessage'
            );

            successTitle.textContent = 'Registration Successful!';

            if (selectedType === 'provider') {

                successDescription.textContent =
                    'Your provider application has been submitted successfully. ' +
                    'Your application is now awaiting admin review. ' +
                    'Please log in to check your application status.';

            } else {

                successDescription.textContent =
                    'Your customer account has been created successfully. ' +
                    'You can now log in to Servora and start booking trusted services.';

            }


            // Open success modal.
            successModal.classList.add('show');

            successModal.setAttribute('aria-hidden', 'false');

            document.body.style.overflow = 'hidden';


            // Reset registration form.
            registerForm.reset();

            updateAccountType();


            // Reset validation classes.
            registerForm.querySelectorAll(
                '.is-valid, .is-invalid'
            ).forEach(function (field) {

                field.classList.remove('is-valid', 'is-invalid');

            });


            // Reset feedback messages.
            registerForm.querySelectorAll(
                '.field-feedback'
            ).forEach(function (feedback) {

                feedback.textContent = '';

                feedback.classList.remove('valid', 'invalid');

            });


            // Reset password requirement indicators.
            document.querySelectorAll('.password-rule').forEach(function (rule) {

                rule.classList.remove('valid', 'invalid');

                const icon = rule.querySelector('i');

                if (icon) {
                    icon.className = 'bi bi-circle';
                }

            });


            // Reset all password visibility buttons.
            document.querySelectorAll('.toggle-password').forEach(function (button) {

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

                button.setAttribute('aria-label', 'Show password');

                button.setAttribute('aria-pressed', 'false');

            });


        } catch (error) {

            console.error('Registration error:', error);

            showMessage(
                'Something went wrong. Please try again.',
                false
            );

        } finally {

            button.disabled = false;
            button.innerHTML = originalText;

        }

    });


    // Initialize correct authentication screen.
    const initialTab = <?= json_encode($activeTab) ?>;

    if (initialTab === 'register') {

        loginPanel.style.setProperty('display', 'none', 'important');

        registerPanel.style.setProperty('display', 'block', 'important');

        authHeading.textContent = 'Create your account';

        authDescription.textContent =
            'Join Servora and get started with trusted services.';

    } else {

        registerPanel.style.setProperty('display', 'none', 'important');

        loginPanel.style.setProperty('display', 'block', 'important');

        authHeading.textContent = 'Welcome back';

        authDescription.textContent =
            'Sign in to manage your bookings, services and reviews.';

    }

});

</script>


<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
