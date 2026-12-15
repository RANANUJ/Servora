
<?php

class EmailVerificationController extends Controller
{
    /**
     * Verify an email address using its secure token.
     */
    public function verifyEmail()
    {
        $token = trim($_GET['token'] ?? '');

        if ($token === '') {
            $this->redirect(APP_URL . '/login?verified=invalid');
        }

        try {
            $userModel = new User();

            $verified = $userModel->verifyEmailToken($token);

            if ($verified) {
                $this->redirect(APP_URL . '/login?verified=success');
            }

            $this->redirect(APP_URL . '/login?verified=invalid');

        } catch (Throwable $e) {

            error_log(
                'Email verification error: ' . $e->getMessage()
            );

            $this->redirect(APP_URL . '/login?verified=error');
        }
    }
}
