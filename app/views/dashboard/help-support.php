
<?php

$user = $user ?? [];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$activePage = 'support';
$pageTitle = 'Help & Support';

include APP_ROOT . '/app/views/dashboard/_shell-start.php';

?>

<section class="customer-page-heading-row">
    <div>
        <span class="customer-page-kicker">WE'RE HERE TO HELP</span>
        <h1>Help &amp; Support</h1>
        <p>Find answers or send our team a message. We'll be happy to help.</p>
    </div>
</section>

<div class="customer-support-layout">

    <section class="customer-support-welcome">
        <div class="customer-support-welcome-icon">
            <i class="bi bi-headset"></i>
        </div>

        <div>
            <span>NEED A HAND?</span>
            <h2>Let's get things sorted.</h2>
            <p>
                Tell us what you need help with and our support team will
                get back to you using your registered email address.
            </p>
        </div>
    </section>

    <section class="customer-page-panel customer-support-form-panel">

        <div class="customer-panel-heading">
            <div>
                <h2>Send us a message</h2>
                <p>Share a few details so we can assist you faster.</p>
            </div>
        </div>

        <form id="customerSupportForm" class="customer-account-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="customer-form-grid">

                <div class="customer-field">
                    <label for="supportName">Your name</label>

                    <input
                        id="supportName"
                        name="name"
                        type="text"
                        maxlength="120"
                        value="<?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="customer-field">
                    <label for="supportEmail">Email address</label>

                    <input
                        id="supportEmail"
                        name="email"
                        type="email"
                        maxlength="190"
                        value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

            </div>

            <div class="customer-field">
                <label for="supportSubject">What can we help you with?</label>

                <select id="supportSubject" name="subject" required>
                    <option value="">Choose a topic</option>
                    <option>Booking assistance</option>
                    <option>Payment or pricing question</option>
                    <option>Professional or service concern</option>
                    <option>Account and profile</option>
                    <option>Feedback or suggestion</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="customer-field">
                <label for="supportMessage">Message</label>

                <textarea
                    id="supportMessage"
                    name="message"
                    rows="5"
                    maxlength="10000"
                    placeholder="Describe how we can help…"
                    required
                ></textarea>
            </div>

            <div class="customer-form-footer">

                <div
                    class="customer-form-feedback"
                    id="supportFeedback"
                    role="status"
                    aria-live="polite"
                    style="display:none;"
                ></div>

                <button
                    type="submit"
                    class="customer-primary-button"
                    id="sendSupportButton"
                >
                    <i class="bi bi-send"></i>
                    Send message
                </button>

            </div>

        </form>

    </section>

    <aside class="customer-support-aside">

        <article class="customer-support-info-card">
            <span><i class="bi bi-calendar-check"></i></span>

            <div>
                <strong>Booking help</strong>
                <p>
                    View booking status, provider responses and appointment
                    details in My Bookings.
                </p>

                <a href="<?= APP_URL ?>/dashboard/bookings">
                    Go to my bookings <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </article>

        <article class="customer-support-info-card">
            <span><i class="bi bi-bell"></i></span>

            <div>
                <strong>Stay up to date</strong>
                <p>
                    Important updates about your bookings appear in
                    your notifications.
                </p>

                <a href="<?= APP_URL ?>/dashboard/notifications">
                    View notifications <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </article>

        <article class="customer-support-info-card">
            <span><i class="bi bi-person-circle"></i></span>

            <div>
                <strong>Account details</strong>
                <p>
                    Keep your email and phone number current so we can
                    reach you.
                </p>

                <a href="<?= APP_URL ?>/dashboard/profile">
                    Manage profile <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </article>

    </aside>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('customerSupportForm');

    if (!form) {
        return;
    }

    const feedback = document.getElementById('supportFeedback');
    const button = document.getElementById('sendSupportButton');

    /*
     * Display feedback with the correct colour.
     */
    function showFeedback(message, type) {

        feedback.textContent = message;
        feedback.style.display = 'block';

        feedback.className = 'customer-form-feedback';

        feedback.style.padding = '10px 13px';
        feedback.style.borderRadius = '8px';
        feedback.style.fontSize = '12px';
        feedback.style.fontWeight = '600';
        feedback.style.lineHeight = '1.6';
        feedback.style.margin = '0';

        if (type === 'success') {

            feedback.classList.add('is-success');

            feedback.style.color = '#16803C';
            feedback.style.backgroundColor = '#EAF7EE';
            feedback.style.border = '1px solid #B8E4C5';

        } else if (type === 'error') {

            feedback.classList.add('is-error');

            feedback.style.color = '#D21216';
            feedback.style.backgroundColor = '#FFF0F0';
            feedback.style.border = '1px solid #F3C1C1';

        } else {

            feedback.style.color = '#64748B';
            feedback.style.backgroundColor = '#F4F2EE';
            feedback.style.border = '1px solid #E8E4DE';

        }
    }

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        /*
         * Check browser validation before sending.
         */
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const originalButtonHtml = button.innerHTML;

        button.disabled = true;
        button.innerHTML = '<i class="bi bi-hourglass-split"></i> Sending…';

        showFeedback('Sending your message…', 'loading');

        try {

            const response = await fetch('<?= APP_URL ?>/contact/store', {

                method: 'POST',

                body: new FormData(form),

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }

            });

            let result;

            try {

                result = await response.json();

            } catch (error) {

                throw new Error(
                    'The server returned an unexpected response. Please try again.'
                );

            }

            if (!response.ok || !result.success) {

                throw new Error(
                    result.message || 'Unable to send your message. Please try again.'
                );

            }

            /*
             * Show green success feedback.
             */
            showFeedback(
                result.message || 'Your message has been sent successfully.',
                'success'
            );

            /*
             * Preserve registered name and email.
             */
            const nameInput = form.querySelector('[name="name"]');
            const emailInput = form.querySelector('[name="email"]');

            const savedName = nameInput ? nameInput.value : '';
            const savedEmail = emailInput ? emailInput.value : '';

            form.reset();

            if (nameInput) {
                nameInput.value = savedName;
            }

            if (emailInput) {
                emailInput.value = savedEmail;
            }

        } catch (error) {

            /*
             * Show red error feedback.
             */
            showFeedback(
                error.message || 'Something went wrong. Please try again.',
                'error'
            );

        } finally {

            button.disabled = false;
            button.innerHTML = originalButtonHtml;

        }

    });

});
</script>

<?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>
