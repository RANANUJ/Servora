<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$token = $token ?? '';
$isValid = $isValid ?? false;
$message = $message ?? null;
$messageType = $messageType ?? null;

include APP_ROOT . '/app/views/layouts/header.php';

?>

<style>
    .recovery-page {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 65px 20px;
        background: #F4F2EE;
        font-family: 'DM Sans', sans-serif;
    }

    .recovery-card {
        width: 100%;
        max-width: 470px;
        padding: 42px;
        background: #FFFFFF;
        border-radius: 18px;
        box-shadow: 0 12px 40px rgba(14, 26, 48, 0.08);
    }

    .recovery-icon {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        border-radius: 18px;
        background: #FCE9E8;
        color: #D21216;
        font-size: 27px;
    }

    .recovery-card h1 {
        color: #0E1A30;
        font-size: 27px;
        font-weight: 800;
        text-align: center;
        margin-bottom: 12px;
    }

    .recovery-description {
        color: #687386;
        text-align: center;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 28px;
    }

    .recovery-label {
        display: block;
        color: #0E1A30;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .recovery-input {
        width: 100%;
        height: 51px;
        border: 1px solid #DDE1E7;
        border-radius: 9px;
        padding: 0 15px;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .recovery-input:focus {
        border-color: #D21216;
        box-shadow: 0 0 0 3px rgba(210, 18, 22, .09);
    }

    .recovery-field {
        margin-bottom: 19px;
    }

    .recovery-button {
        width: 100%;
        height: 51px;
        margin-top: 7px;
        border: none;
        border-radius: 9px;
        background: #D21216;
        color: #FFFFFF;
        font-size: 15px;
        font-weight: 700;
        transition: background .2s;
    }

    .recovery-button:hover {
        background: #AE1014;
    }

    .recovery-message {
        padding: 13px 15px;
        border-radius: 9px;
        margin-bottom: 22px;
        font-size: 13px;
        line-height: 1.6;
    }

    .recovery-message.error {
        background: #FCEAEA;
        color: #A51B20;
        border: 1px solid #F3CACA;
    }

    .recovery-back {
        display: block;
        margin-top: 24px;
        color: #0E1A30;
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }

    .recovery-back:hover {
        color: #D21216;
    }

    .recovery-note {
        color: #77808D;
        font-size: 12px;
        line-height: 1.6;
        margin-top: 8px;
    }

    @media (max-width: 480px) {
        .recovery-card {
            padding: 30px 22px;
        }

        .recovery-card h1 {
            font-size: 24px;
        }
    }
</style>

<section class="recovery-page">

    <div class="recovery-card">

        <div class="recovery-icon">
            <i class="bi bi-lock"></i>
        </div>

        <?php if ($isValid): ?>

            <h1>Create New Password</h1>

            <p class="recovery-description">
                Choose a strong password for your Servora account.
            </p>

            <?php if (!empty($message)): ?>
                <div class="recovery-message error" role="alert">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= APP_URL ?>/reset-password">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <input
                    type="hidden"
                    name="token"
                    value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="recovery-field">

                    <label for="newPassword" class="recovery-label">
                        New Password
                    </label>

                    <input
                        type="password"
                        id="newPassword"
                        name="password"
                        class="recovery-input"
                        placeholder="Enter your new password"
                        minlength="8"
                        maxlength="64"
                        autocomplete="new-password"
                        required
                    >

                    <p class="recovery-note">
                        Use 8–64 characters with uppercase, lowercase,
                        a number and a special character.
                    </p>

                </div>

                <div class="recovery-field">

                    <label for="confirmPassword" class="recovery-label">
                        Confirm New Password
                    </label>

                    <input
                        type="password"
                        id="confirmPassword"
                        name="confirm_password"
                        class="recovery-input"
                        placeholder="Re-enter your new password"
                        minlength="8"
                        maxlength="64"
                        autocomplete="new-password"
                        required
                    >

                </div>

                <button type="submit" class="recovery-button">
                    Update Password
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

        <?php else: ?>

            <h1>Reset Link Unavailable</h1>

            <p class="recovery-description">
                <?= htmlspecialchars(
                    $message ?? 'This password reset link is invalid or has expired.',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>

            <a href="<?= APP_URL ?>/forgot-password"
               class="recovery-button d-flex align-items-center justify-content-center text-decoration-none">
                Request a New Link
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        <?php endif; ?>

        <a href="<?= APP_URL ?>/login" class="recovery-back">
            <i class="bi bi-arrow-left me-2"></i>
            Back to Login
        </a>

    </div>

</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
