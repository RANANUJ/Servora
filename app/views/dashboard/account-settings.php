
<?php

$user = $user ?? [];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$activePage = 'settings';
$pageTitle = 'Account Settings';

include APP_ROOT . '/app/views/dashboard/_shell-start.php';

?>

<section class="customer-page-heading-row">
    <div>
        <span class="customer-page-kicker">
            PREFERENCES &amp; SECURITY
        </span>

        <h1>Account Settings</h1>

        <p>
            Keep your Servora account secure and in your control.
        </p>
    </div>
</section>

<div class="customer-settings-layout">

    <!-- Password and Security Section -->
    <section class="customer-page-panel customer-settings-panel">

        <div class="customer-settings-heading">
            <span class="customer-settings-icon">
                <i class="bi bi-shield-lock"></i>
            </span>

            <div>
                <h2>Password &amp; security</h2>
                <p>
                    Change your password to help protect your account.
                </p>
            </div>
        </div>

        <form
            id="customerPasswordForm"
            class="customer-account-form customer-password-form"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <!-- Current Password -->
            <div class="customer-field">
                <label for="currentPassword">
                    Current password
                </label>

                <div class="customer-password-input-wrap">
                    <input
                        id="currentPassword"
                        name="current_password"
                        type="password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="customer-password-toggle"
                        data-password-target="currentPassword"
                        aria-label="Show current password"
                        aria-pressed="false"
                    >
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <!-- New Password and Confirmation -->
            <div class="customer-form-grid">

                <div class="customer-field">
                    <label for="newPassword">
                        New password
                    </label>

                    <div class="customer-password-input-wrap">
                        <input
                            id="newPassword"
                            name="new_password"
                            type="password"
                            minlength="8"
                            maxlength="64"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="customer-password-toggle"
                            data-password-target="newPassword"
                            aria-label="Show new password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    <small>
                        Use 8–64 characters, including uppercase, lowercase and a number.
                    </small>
                </div>

                <div class="customer-field">
                    <label for="confirmPassword">
                        Confirm new password
                    </label>

                    <div class="customer-password-input-wrap">
                        <input
                            id="confirmPassword"
                            name="confirm_password"
                            type="password"
                            minlength="8"
                            maxlength="64"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="customer-password-toggle"
                            data-password-target="confirmPassword"
                            aria-label="Show confirm new password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Form Actions -->
            <div class="customer-form-footer">

                <span
                    class="customer-form-feedback"
                    id="passwordFeedback"
                    role="status"
                ></span>

                <button
                    type="submit"
                    class="customer-primary-button"
                    id="changePasswordButton"
                >
                    <i class="bi bi-lock"></i>
                    Update password
                </button>

            </div>

        </form>

    </section>

    <!-- Account Information Section -->
    <section class="customer-page-panel customer-settings-panel">

        <div class="customer-settings-heading">
            <span class="customer-settings-icon settings-coral">
                <i class="bi bi-person-check"></i>
            </span>

            <div>
                <h2>Account information</h2>
                <p>Your registered account details.</p>
            </div>
        </div>

        <div class="customer-settings-info-list">

            <div>
                <span>Account name</span>
                <strong>
                    <?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                </strong>
            </div>

            <div>
                <span>Email address</span>
                <strong>
                    <?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                </strong>
            </div>

            <div>
                <span>Account type</span>
                <strong>
                    <?= ($user['role'] ?? 'customer') === 'provider'
                        ? 'Provider · Customer access enabled'
                        : 'Customer' ?>
                </strong>
            </div>

            <div>
                <span>Account status</span>
                <strong class="customer-active-status">
                    <i class="bi bi-check-circle-fill"></i>
                    Active
                </strong>
            </div>

        </div>

        <a
            href="<?= APP_URL ?>/dashboard/profile"
            class="customer-settings-link"
        >
            Edit personal information
            <i class="bi bi-arrow-right"></i>
        </a>

    </section>

    <!-- Security Information -->
    <section class="customer-security-note">
        <i class="bi bi-lightbulb"></i>

        <div>
            <strong>Stay safe on Servora</strong>

            <p>
                Never share your password or one-time verification codes.
                Servora support will never ask you to disclose your password.
            </p>
        </div>
    </section>

    <!-- Account Support Section -->
    <section class="customer-page-panel customer-danger-zone">

        <div>
            <h2>Thinking of leaving?</h2>

            <p>
                If you need help with your account, contact our support team before taking any action.
            </p>
        </div>

        <a
            href="<?= APP_URL ?>/dashboard/help"
            class="customer-outline-button"
        >
            Contact support
        </a>

    </section>

</div>

<style>
    .customer-password-input-wrap {
        position: relative;
        width: 100%;
    }

    .customer-password-input-wrap input {
        width: 100%;
        padding-right: 48px;
    }

    .customer-password-toggle {
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        padding: 0;
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 18px;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .customer-password-toggle:hover {
        color: #D21216;
    }

    .customer-password-toggle:focus-visible {
        outline: 2px solid #D21216;
        outline-offset: 2px;
        border-radius: 5px;
    }
</style>

<!-- Password Visibility Toggle -->
<script>
    document.querySelectorAll('.customer-password-toggle').forEach(function (toggle) {

        toggle.addEventListener('click', function () {

            const targetId = this.dataset.passwordTarget;
            const passwordInput = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (!passwordInput || !icon) {
                return;
            }

            const shouldShow = passwordInput.type === 'password';

            passwordInput.type = shouldShow ? 'text' : 'password';

            icon.classList.toggle('bi-eye', !shouldShow);
            icon.classList.toggle('bi-eye-slash', shouldShow);

            this.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');

            const labels = {
                currentPassword: 'current password',
                newPassword: 'new password',
                confirmPassword: 'confirm new password'
            };

            this.setAttribute(
                'aria-label',
                (shouldShow ? 'Hide ' : 'Show ') + labels[targetId]
            );
        });

    });

    // Change Password AJAX
    document.getElementById('customerPasswordForm').addEventListener('submit', async function (event) {

        event.preventDefault();

        const form = event.currentTarget;
        const feedback = document.getElementById('passwordFeedback');
        const button = document.getElementById('changePasswordButton');

        button.disabled = true;

        feedback.className = 'customer-form-feedback';
        feedback.textContent = 'Updating password…';

        try {

            const response = await fetch(
                '<?= APP_URL ?>/dashboard/settings/password',
                {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Unable to update password.');
            }

            form.reset();

            // Always return password fields to hidden mode after a successful update.
            document.querySelectorAll('.customer-password-input-wrap input').forEach(function (input) {
                input.type = 'password';
            });

            document.querySelectorAll('.customer-password-toggle').forEach(function (toggle) {
                const icon = toggle.querySelector('i');

                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');

                toggle.setAttribute('aria-pressed', 'false');

                const labels = {
                    currentPassword: 'current password',
                    newPassword: 'new password',
                    confirmPassword: 'confirm new password'
                };

                toggle.setAttribute(
                    'aria-label',
                    'Show ' + labels[toggle.dataset.passwordTarget]
                );
            });

            feedback.textContent = result.message;
            feedback.classList.add('is-success');

        } catch (error) {

            feedback.textContent = error.message;
            feedback.classList.add('is-error');

        } finally {

            button.disabled = false;

        }

    });
</script>

<?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>
