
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


<!-- Page Heading -->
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


<!-- Settings Layout -->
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


        <!-- Change Password Form -->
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

                <input
                    id="currentPassword"
                    name="current_password"
                    type="password"
                    autocomplete="current-password"
                    required
                >

            </div>


            <!-- New Password and Confirmation -->
            <div class="customer-form-grid">

                <div class="customer-field">

                    <label for="newPassword">
                        New password
                    </label>

                    <input
                        id="newPassword"
                        name="new_password"
                        type="password"
                        minlength="8"
                        maxlength="64"
                        autocomplete="new-password"
                        required
                    >

                    <small>
                        Use 8–64 characters, including uppercase, lowercase and a number.
                    </small>

                </div>


                <div class="customer-field">

                    <label for="confirmPassword">
                        Confirm new password
                    </label>

                    <input
                        id="confirmPassword"
                        name="confirm_password"
                        type="password"
                        minlength="8"
                        maxlength="64"
                        autocomplete="new-password"
                        required
                    >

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

                <p>
                    Your registered account details.
                </p>

            </div>

        </div>


        <!-- Account Details -->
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


        <!-- Edit Profile Link -->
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

            <strong>
                Stay safe on Servora
            </strong>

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


<!-- Change Password AJAX -->
<script>

    document.getElementById('customerPasswordForm').addEventListener('submit', async function (event) {

        event.preventDefault();

        const form = event.currentTarget;

        const feedback = document.getElementById('passwordFeedback');
        const button = document.getElementById('changePasswordButton');


        // Disable button while updating password
        button.disabled = true;

        feedback.className = 'customer-form-feedback';
        feedback.textContent = 'Updating password…';


        try {

            // Send password update request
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


            // Read server response
            const result = await response.json();


            // Check whether password update was successful
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Unable to update password.');
            }


            // Reset form after successful update
            form.reset();

            feedback.textContent = result.message;
            feedback.classList.add('is-success');

        } catch (error) {

            // Display error message
            feedback.textContent = error.message;
            feedback.classList.add('is-error');

        } finally {

            // Re-enable button
            button.disabled = false;

        }

    });

</script>


<?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>
