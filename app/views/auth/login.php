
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

// Include header.
include APP_ROOT . '/app/views/layouts/header.php';

?>

<section class="auth-page">

    <div class="auth-container">

        <div class="auth-card">

            <!-- Welcome heading -->
            <div class="auth-heading">

                <h1 id="authHeading">Welcome back</h1>

                <p id="authDescription">
                    Sign in to manage your bookings, services and reviews.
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
    style="display: block !important;"
>

                <form id="loginForm" method="POST">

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

                        <input
                            type="password"
                            id="loginPassword"
                            name="password"
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            required
                        >

                    </div>

                    <!-- Forgot password -->
                    <div class="auth-forgot">

                        <a href="#">
                            Forgot password?
                        </a>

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

                        <a href="#" id="showRegister">
                            Create now
                        </a>
                    </p>

                </div>

            </div>


            <!-- ================= REGISTER PANEL ================= -->

            <div
    id="registerPanel"
    class="auth-form-panel"
    style="display: none !important;"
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
                                pattern="[6-9][0-9]{9}"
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

                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirm_password"
                            autocomplete="new-password"
                            placeholder="Re-enter your password"
                            required
                        >

                        <small
                            id="confirmPasswordFeedback"
                            class="field-feedback"
                        ></small>

                    </div>


                    <!-- Provider fields -->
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
                                placeholder="Enter your business address"
                            ></textarea>

                        </div>


                        <!-- City, state and pincode -->
                        <div class="row g-3">

                            <div class="col-md-4">

                                <label for="providerCity">
                                    City
                                </label>

                                <input
                                    type="text"
                                    id="providerCity"
                                    name="city"
                                    maxlength="100"
                                >

                            </div>

                            <div class="col-md-4">

                                <label for="providerState">
                                    State
                                </label>

                                <input
                                    type="text"
                                    id="providerState"
                                    name="state"
                                    maxlength="100"
                                >

                            </div>

                            <div class="col-md-4">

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
                                    pattern="[0-9]{6}"
                                    placeholder="6 digits"
                                >

                            </div>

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

                        <a href="#" id="showLogin">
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


<style>

/* Authentication panels */

/* Hide both panels initially */
/* Authentication panel visibility */
#loginPanel {
    display: block !important;
}

#registerPanel {
    display: none !important;
}

/* Display only the selected panel */
#loginPanel.is-visible,
#registerPanel.is-visible {
    display: block !important;
}


/* Authentication switch link */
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


/* Account type cards */
.account-type-option {
    display: block;
    cursor: pointer;
}

.account-type-option input {
    position: absolute;
    opacity: 0;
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
#registerForm input,
#registerForm select,
#registerForm textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid var(--border, #E8EDF5);
    border-radius: 10px;
    transition: border-color .2s ease;
}

#registerForm .account-type-option input {
    width: auto;
    padding: 0;
}


/* Validation feedback */
.field-feedback {
    display: block;
    margin-top: 6px;
    font-size: 12px;
}

.field-feedback.valid {
    color: #198754;
}

.field-feedback.invalid {
    color: #dc3545;
}

#registerForm input.is-valid,
#registerForm select.is-valid {
    border-color: #198754;
}

#registerForm input.is-invalid,
#registerForm select.is-invalid {
    border-color: #dc3545;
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

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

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

    }


    // Show only login form.
    // Show only login form.
function showLoginForm() {

    loginPanel.style.setProperty('display', 'block', 'important');
    registerPanel.style.setProperty('display', 'none', 'important');

    authHeading.textContent = 'Welcome back';

    authDescription.textContent =
        'Sign in to manage your bookings, services and reviews.';

    hideMessage();
}


// Show only registration form.
function showRegisterForm() {

    loginPanel.style.setProperty('display', 'none', 'important');
    registerPanel.style.setProperty('display', 'block', 'important');

    authHeading.textContent = 'Create your account';

    authDescription.textContent =
        'Join Servora and get started with trusted services.';

    hideMessage();
}


// Create now click.
showRegisterLink.addEventListener('click', function (event) {

    event.preventDefault();

    showRegisterForm();

});


// Login click.
showLoginLink.addEventListener('click', function (event) {

    event.preventDefault();

    showLoginForm();

});


// Initially show login only.
showLoginForm();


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

        mainCategory.required = isProvider;

        if (!isProvider) {

            mainCategory.classList.remove(
                'is-valid',
                'is-invalid'
            );

            document.getElementById(
                'categoryFeedback'
            ).textContent = '';

        }

    }


    accountTypeInputs.forEach(function (input) {

        input.addEventListener('change', updateAccountType);

    });

    updateAccountType();


    // Set validation feedback.
    function setFieldFeedback(
        input,
        feedbackId,
        message,
        valid
    ) {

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

        passwordInput.classList.toggle('is-valid', valid);

        passwordInput.classList.toggle(
            'is-invalid',
            password.length > 0 && !valid
        );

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

        setFieldFeedback(
            confirmPasswordInput,
            'confirmPasswordFeedback',
            confirmation.length === 0
                ? ''
                : valid
                    ? 'Passwords match.'
                    : 'Passwords do not match.',
            valid
        );

        return valid;

    }


    // Validate category.
    function validateCategory() {

        const valid = mainCategory.value !== '';

        mainCategory.classList.toggle('is-valid', valid);
        mainCategory.classList.toggle('is-invalid', !valid);

        const feedback = document.getElementById(
            'categoryFeedback'
        );

        feedback.textContent = valid
            ? 'Category selected.'
            : 'Please select a service category.';

        feedback.classList.toggle('valid', valid);
        feedback.classList.toggle('invalid', !valid);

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


    // Validate provider fields.
    function validateProviderFields() {

        const businessName = document.getElementById(
            'businessName'
        ).value.trim();

        const description = document.getElementById(
            'providerDescription'
        ).value.trim();

        const address = document.getElementById(
            'providerAddress'
        ).value.trim();

        const city = document.getElementById(
            'providerCity'
        ).value.trim();

        const state = document.getElementById(
            'providerState'
        ).value.trim();

        const pincode = document.getElementById(
            'providerPincode'
        ).value.trim();

        return (
            businessName.length > 0 &&
            businessName.length <= 150 &&
            description.length >= 30 &&
            description.length <= 2000 &&
            address.length > 0 &&
            city.length > 0 &&
            state.length > 0 &&
            /^[0-9]{6}$/.test(pincode)
        );

    }


    // Live validation.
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


    // Login email feedback.
    loginEmail.addEventListener('input', function () {

        const value = loginEmail.value.trim();

        const valid =
            value.length <= 254 &&
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

        const feedback = document.getElementById(
            'loginEmailFeedback'
        );

        loginEmail.classList.remove(
            'is-valid',
            'is-invalid'
        );

        feedback.classList.remove(
            'valid',
            'invalid'
        );

        if (value === '') {

            feedback.textContent = '';

            return;

        }

        loginEmail.classList.add(
            valid ? 'is-valid' : 'is-invalid'
        );

        feedback.classList.add(
            valid ? 'valid' : 'invalid'
        );

        feedback.textContent = valid
            ? 'Email format looks valid.'
            : 'Enter a valid email address.';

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

        if (!emailValid || loginPassword.value === '') {

            showMessage(
                'Please enter a valid email and password.',
                false
            );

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

        const button = document.getElementById(
            'registerButton'
        );

        const originalText = button.innerHTML;

        const selectedType = document.querySelector(
            'input[name="account_type"]:checked'
        ).value;

        // Validate common fields.
        const nameValid = validateName();
        const emailValid = validateEmail();
        const phoneValid = validatePhone();
        const passwordValid = validatePassword();
        const confirmValid = validateConfirmPassword();

        // Validate provider fields.
        const categoryValid =
            selectedType !== 'provider' ||
            validateCategory();

        const providerValid =
            selectedType !== 'provider' ||
            validateProviderFields();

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
                'Please complete all required fields correctly.',
                false
            );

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

                showMessage(
                    result.message ||
                    'Unable to create your account.',
                    false
                );

                return;

            }

            showMessage(
                result.message ||
                'Account created successfully!',
                true
            );

            if (result.redirect) {

                window.location.assign(result.redirect);

            }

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

});

</script>


<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
