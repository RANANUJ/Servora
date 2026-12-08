
<?php

$pageTitle = $pageTitle ?? 'Admin Settings';
$activePage = $activePage ?? 'settings';

require APP_ROOT . '/app/views/admin/layouts/header.php';

$result = $_GET['result'] ?? '';

$e = function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$csrf = $e($csrfToken ?? '');

$adminName = $adminAccount['name'] ?? 'Administrator';
$adminEmail = $adminAccount['email'] ?? '';
$adminInitial = strtoupper(substr(trim($adminName), 0, 1));

$createdAt = !empty($adminAccount['created_at'])
    ? date('d M Y', strtotime($adminAccount['created_at']))
    : '—';

?>

<style>
/* =========================================================
   ADMIN SETTINGS - SERVORA
========================================================= */

.admin-settings-page {
    width: 100%;
    max-width: 1250px;
    margin: 0 auto;
    padding-bottom: 30px;
    color: #17243A;
}

.admin-settings-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.admin-settings-heading h2 {
    font-size: 25px;
    font-weight: 800;
    color: #0E1A30;
    margin-bottom: 6px;
    letter-spacing: -.5px;
}

.admin-settings-heading p {
    color: #718096;
    font-size: 13px;
    margin: 0;
}

.admin-settings-heading-icon {
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    background: #FCEBEC;
    color: #D21216;
    font-size: 23px;
    flex-shrink: 0;
}

/* Account summary */

.admin-settings-summary {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 21px 24px;
    background: #0E1A30;
    border-radius: 15px;
    margin-bottom: 24px;
    color: #fff;
    position: relative;
    overflow: hidden;
}

.admin-settings-summary::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border: 30px solid rgba(255,255,255,.045);
    border-radius: 50%;
    right: 35px;
    top: -105px;
}

.admin-settings-avatar {
    width: 55px;
    height: 55px;
    border-radius: 15px;
    background: #EF988F;
    color: #0E1A30;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    font-weight: 800;
    flex-shrink: 0;
}

.admin-settings-summary-info {
    min-width: 0;
    position: relative;
    z-index: 1;
}

.admin-settings-summary-info h5 {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 4px;
}

.admin-settings-summary-info p {
    font-size: 12px;
    color: #C4CDDA;
    margin: 0;
    overflow-wrap: anywhere;
}

.admin-settings-role {
    margin-left: auto;
    padding: 7px 12px;
    border: 1px solid rgba(255,255,255,.2);
    background: rgba(255,255,255,.08);
    color: #fff;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
    position: relative;
    z-index: 1;
}

/* Cards */

.admin-settings-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
    align-items: start;
}

.admin-settings-card {
    background: #fff;
    border: 1px solid #E8E5DF;
    border-radius: 15px;
    padding: 24px;
    box-shadow: 0 5px 20px rgba(14,26,48,.035);
    min-width: 0;
}

.admin-settings-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 23px;
    padding-bottom: 17px;
    border-bottom: 1px solid #F0EEEA;
}

.admin-settings-card-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.admin-settings-card-icon.profile {
    background: #FCEBEC;
    color: #D21216;
}

.admin-settings-card-icon.security {
    background: #EDF1F7;
    color: #0E1A30;
}

.admin-settings-card-header h5 {
    color: #0E1A30;
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 3px;
}

.admin-settings-card-header p {
    color: #8792A2;
    font-size: 11px;
    margin: 0;
}

/* Form fields */

.admin-settings-card .form-label {
    color: #344158;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 7px;
}

.admin-settings-card .form-control {
    min-height: 44px;
    border: 1px solid #E2E5EB;
    border-radius: 9px;
    padding: 10px 13px;
    font-size: 13px;
    color: #17243A;
    box-shadow: none;
    background-color: #fff;
    transition: border-color .2s, box-shadow .2s;
}

.admin-settings-card .form-control:focus {
    border-color: #D21216;
    box-shadow: 0 0 0 3px rgba(210,18,22,.09);
}

.admin-settings-card .form-control::placeholder {
    color: #A0A8B5;
}

.admin-settings-field {
    margin-bottom: 19px;
}

.admin-settings-help {
    font-size: 11px;
    color: #8792A2;
    margin-top: 7px;
}

/* Password visibility */

.admin-password-wrapper {
    position: relative;
}

.admin-password-wrapper .form-control {
    padding-right: 47px;
}

.admin-password-toggle {
    position: absolute;
    top: 50%;
    right: 5px;
    transform: translateY(-50%);
    width: 36px;
    height: 36px;
    border: 0;
    background: transparent;
    color: #8792A2;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background .2s, color .2s;
}

.admin-password-toggle:hover {
    background: #F4F2EE;
    color: #D21216;
}

.admin-password-toggle i {
    font-size: 16px;
}

/* Buttons */

.admin-settings-submit {
    min-height: 43px;
    padding: 10px 19px;
    border: 0;
    border-radius: 9px;
    background: #D21216;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background .2s, transform .2s;
}

.admin-settings-submit:hover {
    background: #AD1014;
    color: #fff;
    transform: translateY(-1px);
}

.admin-settings-submit.dark {
    background: #0E1A30;
}

.admin-settings-submit.dark:hover {
    background: #1B2D4B;
}

/* Account information */

.admin-settings-account-info {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 15px 18px;
    background: #fff;
    border: 1px solid #E8E5DF;
    border-radius: 12px;
    margin-top: 22px;
}

.admin-settings-account-info i {
    font-size: 18px;
    color: #D21216;
}

.admin-settings-account-info span {
    font-size: 12px;
    color: #718096;
}

.admin-settings-account-info strong {
    color: #0E1A30;
    font-weight: 700;
}

/* Alerts */

.admin-settings-alert {
    border: 0;
    border-radius: 10px;
    padding: 13px 16px;
    font-size: 12px;
    margin-bottom: 20px;
}

/* Responsive */

@media (max-width: 950px) {
    .admin-settings-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 600px) {
    .admin-settings-page {
        padding-bottom: 20px;
    }

    .admin-settings-heading h2 {
        font-size: 21px;
    }

    .admin-settings-summary {
        padding: 17px;
        gap: 12px;
    }

    .admin-settings-role {
        display: none;
    }

    .admin-settings-card {
        padding: 18px;
    }

    .admin-settings-submit {
        width: 100%;
    }
}
</style>


<div class="admin-settings-page">

    <!-- Page heading -->
    <div class="admin-settings-heading">

        <div>
            <h2>Account Settings</h2>
            <p>Manage your administrator profile and security preferences.</p>
        </div>

        <div class="admin-settings-heading-icon">
            <i class="bi bi-gear-wide-connected"></i>
        </div>

    </div>


    <!-- Account summary -->
    <div class="admin-settings-summary">

        <div class="admin-settings-avatar">
            <?= $e($adminInitial) ?>
        </div>

        <div class="admin-settings-summary-info">
            <h5><?= $e($adminName) ?></h5>
            <p><?= $e($adminEmail) ?></p>
        </div>

        <div class="admin-settings-role">
            <i class="bi bi-shield-check me-1"></i>
            Administrator
        </div>

    </div>


    <!-- Result message -->
    <?php if ($result && !in_array($result, ['updated', 'saved', 'profile_saved', 'password_saved'], true)): ?>

        <div class="alert alert-warning admin-settings-alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            The requested action could not be completed. Please check your information and try again.
        </div>

    <?php elseif ($result): ?>

        <div class="alert alert-success admin-settings-alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            Changes saved successfully.
        </div>

    <?php endif; ?>


    <div class="admin-settings-grid">

        <!-- Profile card -->
        <section class="admin-settings-card">

            <div class="admin-settings-card-header">

                <div class="admin-settings-card-icon profile">
                    <i class="bi bi-person-gear"></i>
                </div>

                <div>
                    <h5>Personal Information</h5>
                    <p>Update your administrator account details.</p>
                </div>

            </div>


            <form
                method="post"
                action="<?= APP_URL ?>/admin/settings/profile"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $csrf ?>"
                >

                <div class="admin-settings-field">

                    <label class="form-label" for="adminName">
                        Full name
                    </label>

                    <input
                        id="adminName"
                        required
                        maxlength="100"
                        type="text"
                        class="form-control"
                        name="name"
                        placeholder="Enter your full name"
                        value="<?= $e($adminAccount['name'] ?? '') ?>"
                    >

                </div>


                <div class="admin-settings-field">

                    <label class="form-label" for="adminEmail">
                        Email address
                    </label>

                    <input
                        id="adminEmail"
                        required
                        type="email"
                        class="form-control"
                        name="email"
                        placeholder="Enter your email address"
                        value="<?= $e($adminAccount['email'] ?? '') ?>"
                    >

                </div>


                <div class="admin-settings-field">

                    <label class="form-label" for="adminPhone">
                        Phone number
                    </label>

                    <input
                        id="adminPhone"
                        type="tel"
                        class="form-control"
                        name="phone"
                        placeholder="Enter your phone number"
                        value="<?= $e($adminAccount['phone'] ?? '') ?>"
                    >

                </div>


                <button type="submit" class="admin-settings-submit">
                    <i class="bi bi-check2-circle"></i>
                    Save profile
                </button>

            </form>

        </section>


        <!-- Password card -->
        <section class="admin-settings-card">

            <div class="admin-settings-card-header">

                <div class="admin-settings-card-icon security">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div>
                    <h5>Security & Password</h5>
                    <p>Change your password to keep your account secure.</p>
                </div>

            </div>


            <form
                method="post"
                action="<?= APP_URL ?>/admin/settings/password"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $csrf ?>"
                >


                <div class="admin-settings-field">

                    <label class="form-label" for="currentPassword">
                        Current password
                    </label>

                    <div class="admin-password-wrapper">

                        <input
                            id="currentPassword"
                            required
                            type="password"
                            class="form-control"
                            name="current_password"
                            autocomplete="current-password"
                            placeholder="Enter current password"
                        >

                        <button
                            type="button"
                            class="admin-password-toggle"
                            data-password-toggle="currentPassword"
                            aria-label="Show current password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>

                </div>


                <div class="admin-settings-field">

                    <label class="form-label" for="newPassword">
                        New password
                    </label>

                    <div class="admin-password-wrapper">

                        <input
                            id="newPassword"
                            required
                            minlength="8"
                            type="password"
                            class="form-control"
                            name="new_password"
                            autocomplete="new-password"
                            placeholder="Enter new password"
                        >

                        <button
                            type="button"
                            class="admin-password-toggle"
                            data-password-toggle="newPassword"
                            aria-label="Show new password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>

                    <div class="admin-settings-help">
                        Use at least 8 characters.
                    </div>

                </div>


                <div class="admin-settings-field">

                    <label class="form-label" for="confirmPassword">
                        Confirm new password
                    </label>

                    <div class="admin-password-wrapper">

                        <input
                            id="confirmPassword"
                            required
                            minlength="8"
                            type="password"
                            class="form-control"
                            name="confirm_password"
                            autocomplete="new-password"
                            placeholder="Re-enter your new password"
                        >

                        <button
                            type="button"
                            class="admin-password-toggle"
                            data-password-toggle="confirmPassword"
                            aria-label="Show confirm password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>

                </div>


                <button type="submit" class="admin-settings-submit dark">
                    <i class="bi bi-lock"></i>
                    Update password
                </button>

            </form>

        </section>

    </div>


    <!-- Account information -->
    <div class="admin-settings-account-info">

        <i class="bi bi-calendar-check"></i>

        <span>
            Administrator account created:
            <strong><?= $e($createdAt) ?></strong>
        </span>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {

        button.addEventListener('click', function () {

            const inputId = button.getAttribute('data-password-toggle');
            const passwordInput = document.getElementById(inputId);

            if (!passwordInput) {
                return;
            }

            const icon = button.querySelector('i');
            const shouldShow = passwordInput.type === 'password';

            passwordInput.type = shouldShow ? 'text' : 'password';

            icon.classList.toggle('bi-eye', !shouldShow);
            icon.classList.toggle('bi-eye-slash', shouldShow);

            button.setAttribute(
                'aria-label',
                shouldShow ? 'Hide password' : 'Show password'
            );

            button.setAttribute(
                'aria-pressed',
                shouldShow ? 'true' : 'false'
            );

        });

    });

});
</script>


<?php require APP_ROOT . '/app/views/admin/layouts/footer.php'; ?>
