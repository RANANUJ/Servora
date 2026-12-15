
<?php

class PasswordController extends Controller
{
    /**
     * Display the forgot-password form.
     */
    public function forgotPassword()
    {
        $this->view('auth.forgot-password', [
            'message' => null,
            'messageType' => null
        ]);
    }

    /**
     * Send a password reset email without revealing whether an account exists.
     */
    public function forgotPasswordSubmit()
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            return $this->view('auth.forgot-password', [
                'message' => 'Your session expired. Please refresh the page and try again.',
                'messageType' => 'error'
            ]);
        }

        $email = strtolower(trim($_POST['email'] ?? ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->view('auth.forgot-password', [
                'message' => 'Please enter a valid email address.',
                'messageType' => 'error'
            ]);
        }

        // Always show the same response for registered and unregistered emails.
        $genericMessage = 'If an account exists with this email address, a password reset link will be sent. Please check your inbox.';

        try {
            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user) {
                $resetData = $userModel->createPasswordResetToken($email);

                if ($resetData) {
                    $token = $resetData['token'];
                    $account = $resetData['user'];

                    $resetUrl = APP_URL
                        . '/reset-password?token='
                        . urlencode($token);

                    $safeName = htmlspecialchars(
                        $account['name'],
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $safeUrl = htmlspecialchars(
                        $resetUrl,
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $htmlBody = '
                        <div style="font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:30px;color:#0E1A30;">
                            <h2 style="color:#D21216;">Reset your Servora password</h2>

                            <p>Hello ' . $safeName . ',</p>

                            <p>We received a request to reset your Servora account password.</p>

                            <p>Click the button below to create a new password:</p>

                            <p style="margin:30px 0;">
                                <a href="' . $safeUrl . '"
                                   style="display:inline-block;padding:13px 24px;background:#D21216;color:#FFFFFF;text-decoration:none;border-radius:6px;font-weight:bold;">
                                    Reset Password
                                </a>
                            </p>

                            <p>This link expires in 30 minutes and can only be used once.</p>

                            <p>If you did not request a password reset, you can safely ignore this email.</p>

                            <hr style="border:none;border-top:1px solid #E3E6EA;margin:25px 0;">

                            <p style="font-size:12px;color:#77808D;">
                                Servora - Your Everyday Tasks, Handled by Experts.
                            </p>
                        </div>
                    ';

                    $plainBody =
                        "Hello {$account['name']},\n\n"
                        . "We received a request to reset your Servora password.\n\n"
                        . "Use this link to reset your password:\n"
                        . $resetUrl
                        . "\n\nThis link expires in 30 minutes and can only be used once.\n\n"
                        . "If you did not request this, ignore this email.";

                    $mailService = new MailService();

                    if (!$mailService->send(
                        $account['email'],
                        $account['name'],
                        'Reset your Servora password',
                        $htmlBody,
                        $plainBody
                    )) {
                        error_log(
                            'Password reset email could not be sent.'
                        );
                    }
                }
            }

        } catch (Throwable $e) {
            error_log(
                'Password reset request error: ' . $e->getMessage()
            );
        }

        $this->view('auth.forgot-password', [
            'message' => $genericMessage,
            'messageType' => 'success'
        ]);
    }

    /**
     * Display the reset-password form after validating its token.
     */
    public function resetPassword()
    {
        $token = trim($_GET['token'] ?? '');

        $userModel = new User();

        $isValid = $userModel->isPasswordResetTokenValid($token);

        $this->view('auth.reset-password', [
            'token' => $isValid ? $token : '',
            'isValid' => $isValid,
            'message' => $isValid
                ? null
                : 'This password reset link is invalid, expired, or has already been used.',
            'messageType' => $isValid ? null : 'error'
        ]);
    }

    /**
     * Save a new password using a valid reset token.
     */
    public function resetPasswordSubmit()
    {
        $token = trim($_POST['token'] ?? '');

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            return $this->view('auth.reset-password', [
                'token' => $token,
                'isValid' => false,
                'message' => 'Your session expired. Please request a new password reset link.',
                'messageType' => 'error'
            ]);
        }

        $userModel = new User();

        if (!$userModel->isPasswordResetTokenValid($token)) {
            return $this->view('auth.reset-password', [
                'token' => '',
                'isValid' => false,
                'message' => 'This password reset link is invalid or has expired. Please request another link.',
                'messageType' => 'error'
            ]);
        }

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $passwordIsStrong =
            strlen($password) >= 8 &&
            strlen($password) <= 64 &&
            preg_match('/[a-z]/', $password) &&
            preg_match('/[A-Z]/', $password) &&
            preg_match('/[0-9]/', $password) &&
            preg_match('/[^a-zA-Z0-9]/', $password);

        if (!$passwordIsStrong) {
            return $this->view('auth.reset-password', [
                'token' => $token,
                'isValid' => true,
                'message' => 'Password must be 8–64 characters and contain uppercase, lowercase, a number, and a special character.',
                'messageType' => 'error'
            ]);
        }

        if ($password !== $confirmPassword) {
            return $this->view('auth.reset-password', [
                'token' => $token,
                'isValid' => true,
                'message' => 'The passwords do not match.',
                'messageType' => 'error'
            ]);
        }

        try {
            $updated = $userModel->resetPasswordWithToken(
                $token,
                $password
            );

            if (!$updated) {
                return $this->view('auth.reset-password', [
                    'token' => '',
                    'isValid' => false,
                    'message' => 'This reset link has expired or has already been used. Please request another link.',
                    'messageType' => 'error'
                ]);
            }

            $this->redirect(APP_URL . '/login?password_reset=success');

        } catch (Throwable $e) {
            error_log(
                'Password update error: ' . $e->getMessage()
            );

            return $this->view('auth.reset-password', [
                'token' => $token,
                'isValid' => true,
                'message' => 'We could not update your password. Please try again.',
                'messageType' => 'error'
            ]);
        }
    }
}
