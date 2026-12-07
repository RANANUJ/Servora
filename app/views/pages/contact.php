
<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>

<main class="srv-page srv-contact-page">

    <!-- CONTACT HERO -->
    <section class="contact-hero">

        <div class="container">

            <div class="contact-hero-content">

                <span class="srv-eyebrow">
                    <i class="bi bi-chat-dots-fill"></i>
                    WE ARE HERE TO HELP
                </span>

                <h1>
                    Let's talk.
                    <span>We're listening.</span>
                </h1>

                <p>
                    Have a question, need assistance or want
                    to share feedback? Send us a message.
                    We would love to hear from you.
                </p>

            </div>

        </div>

    </section>


    <!-- CONTACT FORM AND INFORMATION -->
    <section class="contact-main">

        <div class="container">

            <div class="contact-layout">

                <!-- LEFT INFORMATION PANEL -->
                <aside class="contact-information">

                    <span class="contact-panel-label">
                        CONTACT SERVORA
                    </span>

                    <h2>
                        We'd love to
                        hear from you.
                    </h2>

                    <p class="contact-information-description">
                        Choose the best way to reach us.
                        For detailed questions, use the
                        contact form.
                    </p>


                    <div class="contact-information-list">

                        <div class="contact-information-item">

                            <div class="contact-information-icon">
                                <i class="bi bi-envelope"></i>
                            </div>

                            <div>
                                <span>EMAIL ADDRESS</span>
                                <a href="mailto:support@servora.in">
                                    support@servora.in
                                </a>
                            </div>

                        </div>


                        <div class="contact-information-item">

                            <div class="contact-information-icon">
                                <i class="bi bi-headset"></i>
                            </div>

                            <div>
                                <span>CUSTOMER SUPPORT</span>
                                <p>
                                    Assistance with your
                                    Servora experience.
                                </p>
                            </div>

                        </div>


                        <div class="contact-information-item">

                            <div class="contact-information-icon">
                                <i class="bi bi-chat-square-text"></i>
                            </div>

                            <div>
                                <span>GENERAL ENQUIRIES</span>
                                <p>
                                    Questions, suggestions
                                    and feedback.
                                </p>
                            </div>

                        </div>

                    </div>


                    <div class="contact-information-bottom">

                        <div class="contact-information-bottom-icon">
                            <i class="bi bi-info-circle"></i>
                        </div>

                        <div>
                            <strong>How can we help?</strong>
                            <p>
                                Please provide enough details
                                in your message so our team
                                can understand your enquiry.
                            </p>
                        </div>

                    </div>

                </aside>


                <!-- RIGHT FORM PANEL -->
                <div class="contact-form-panel">

                    <div class="contact-form-header">

                        <span class="srv-eyebrow">
                            SEND US A MESSAGE
                        </span>

                        <h2>How can we assist you?</h2>

                        <p>
                            Fill in the information below.
                            All fields are required.
                        </p>

                    </div>


                    <div
                        id="publicContactAlert"
                        class="srv-contact-alert"
                        role="alert"
                        aria-live="polite"
                        hidden
                    ></div>


                    <form
                        id="publicContactForm"
                        action="<?= APP_URL ?>/contact/store"
                        method="POST"
                        novalidate
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                Csrf::token(),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >


                        <div class="contact-form-grid">

                            <!-- NAME -->
                            <div class="contact-field">

                                <label for="contactName">
                                    Your Name
                                    <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="contactName"
                                    name="name"
                                    placeholder="Enter your full name"
                                    maxlength="120"
                                    autocomplete="name"
                                    required
                                >

                                <small class="contact-error"></small>

                            </div>


                            <!-- EMAIL -->
                            <div class="contact-field">

                                <label for="contactEmail">
                                    Email Address
                                    <span>*</span>
                                </label>

                                <input
                                    type="email"
                                    id="contactEmail"
                                    name="email"
                                    placeholder="Enter your email"
                                    maxlength="190"
                                    autocomplete="email"
                                    required
                                >

                                <small class="contact-error"></small>

                            </div>


                            <!-- SUBJECT -->
                            <div class="contact-field full-width">

                                <label for="contactSubject">
                                    Subject
                                    <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="contactSubject"
                                    name="subject"
                                    placeholder="What is your enquiry about?"
                                    maxlength="180"
                                    required
                                >

                                <small class="contact-error"></small>

                            </div>


                            <!-- MESSAGE -->
                            <div class="contact-field full-width">

                                <label for="contactMessage">
                                    Your Message
                                    <span>*</span>
                                </label>

                                <textarea
                                    id="contactMessage"
                                    name="message"
                                    rows="6"
                                    maxlength="10000"
                                    placeholder="Write your message here..."
                                    required
                                ></textarea>

                                <div class="contact-message-meta">

                                    <small class="contact-error"></small>

                                    <span id="contactCount">
                                        0 / 10000
                                    </span>

                                </div>

                            </div>


                            <!-- SUBMIT -->
                            <div class="contact-submit-area full-width">

                                <button
                                    type="submit"
                                    id="contactSubmitButton"
                                    class="srv-btn srv-btn-red contact-submit-button"
                                >
                                    Send Message
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                                <p class="contact-form-privacy">
                                    <i class="bi bi-shield-check"></i>
                                    Please do not share passwords
                                    or confidential account details.
                                </p>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>


    <!-- HELP LINKS -->
    <section class="contact-help-section">

        <div class="container">

            <div class="contact-help-heading">
                <span class="srv-eyebrow">EXPLORE SERVORA</span>
                <h2>Looking for something else?</h2>
                <p>
                    These pages can help you get started.
                </p>
            </div>


            <div class="contact-help-grid">

                <a href="<?= APP_URL ?>/services"
                   class="contact-help-card">

                    <div class="contact-help-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <div>
                        <h3>Explore Services</h3>
                        <p>
                            Find services and professionals
                            for your everyday needs.
                        </p>
                        <span>
                            Browse services
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>

                </a>


                <a href="<?= APP_URL ?>/how-it-works"
                   class="contact-help-card">

                    <div class="contact-help-icon">
                        <i class="bi bi-info-circle"></i>
                    </div>

                    <div>
                        <h3>How It Works</h3>
                        <p>
                            Understand how service discovery
                            and booking work.
                        </p>
                        <span>
                            Learn more
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>

                </a>

            </div>

        </div>

    </section>

</main>


<!-- CONTACT FORM VALIDATION AND AJAX -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('publicContactForm');

    if (!form) {
        return;
    }

    const alertBox = document.getElementById('publicContactAlert');
    const submitButton = document.getElementById('contactSubmitButton');

    const messageField = document.getElementById('contactMessage');
    const characterCount = document.getElementById('contactCount');

    const fields = [
        {
            input: document.getElementById('contactName'),
            message: 'Please enter your name.',
            validate: function (value) {
                return value.length >= 2 && value.length <= 120;
            }
        },
        {
            input: document.getElementById('contactEmail'),
            message: 'Please enter a valid email address.',
            validate: function (value) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)
                    && value.length <= 190;
            }
        },
        {
            input: document.getElementById('contactSubject'),
            message: 'Please enter a subject.',
            validate: function (value) {
                return value.length >= 2 && value.length <= 180;
            }
        },
        {
            input: messageField,
            message: 'Please enter a message of at least 5 characters.',
            validate: function (value) {
                return value.length >= 5 && value.length <= 10000;
            }
        }
    ];


    function showAlert(message, success) {

        alertBox.hidden = false;

        alertBox.className = success
            ? 'srv-contact-alert success'
            : 'srv-contact-alert error';

        alertBox.textContent = message;

        alertBox.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });

    }


    function clearAlert() {

        alertBox.hidden = true;
        alertBox.textContent = '';

    }


    function validateField(field) {

        const input = field.input;
        const value = input.value.trim();

        const valid = field.validate(value);

        input.classList.toggle('field-invalid', !valid);
        input.classList.toggle('field-valid', valid);

        const error = input.parentElement.querySelector(
            '.contact-error'
        );

        if (error) {
            error.textContent = valid ? '' : field.message;
        }

        return valid;

    }


    fields.forEach(function (field) {

        field.input.addEventListener('blur', function () {
            validateField(field);
        });

        field.input.addEventListener('input', function () {
            validateField(field);
            clearAlert();
        });

    });


    messageField.addEventListener('input', function () {

        characterCount.textContent =
            this.value.length + ' / 10000';

    });


    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        clearAlert();

        let isValid = true;

        fields.forEach(function (field) {

            if (!validateField(field)) {
                isValid = false;
            }

        });


        if (!isValid) {

            const firstInvalid = form.querySelector('.field-invalid');

            if (firstInvalid) {
                firstInvalid.focus();
            }

            showAlert(
                'Please correct the highlighted fields before submitting.',
                false
            );

            return;

        }


        const originalButton = submitButton.innerHTML;

        submitButton.disabled = true;

        submitButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';


        try {

            const response = await fetch(form.action, {

                method: 'POST',

                body: new FormData(form),

                credentials: 'same-origin',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }

            });


            const contentType =
                response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                throw new Error('Invalid server response.');
            }


            const result = await response.json();


            if (!response.ok || !result.success) {

                showAlert(
                    result.message ||
                    'Unable to submit your message. Please try again.',
                    false
                );

                return;

            }


            showAlert(
                result.message ||
                'Your message has been submitted successfully.',
                true
            );


            form.reset();

            form.querySelectorAll('.field-valid, .field-invalid')
                .forEach(function (input) {
                    input.classList.remove('field-valid', 'field-invalid');
                });

            form.querySelectorAll('.contact-error')
                .forEach(function (error) {
                    error.textContent = '';
                });

            characterCount.textContent = '0 / 10000';


        } catch (error) {

            console.error('Servora contact form:', error);

            showAlert(
                'We could not submit your message. Please try again.',
                false
            );

        } finally {

            submitButton.disabled = false;
            submitButton.innerHTML = originalButton;

        }

    });

});
</script>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
