
<?php

/**
 * Handles provider account activation and deactivation.
 */
class ProviderAccountController extends ProviderBaseController
{
    /**
     * Deactivate the provider business profile.
     */
    public function deactivateAccount()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        if (!$this->verifyAccountCsrfToken()) {
            $_SESSION['provider_profile_error'] =
                'Invalid request. Please try again.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        try {
            $providerModel = new Provider();

            if (!$providerModel->deactivate($provider['id'])) {
                $_SESSION['provider_profile_error'] =
                    'Unable to deactivate your provider profile.';

                $this->redirect(APP_URL . '/provider/profile/edit');
                return;
            }

            $_SESSION['provider_profile_message'] =
                'Your provider profile has been deactivated successfully.';

            $this->redirect(APP_URL . '/dashboard');

        } catch (Throwable $e) {
            error_log(
                'Servora provider account deactivation error: ' .
                $e->getMessage()
            );

            $_SESSION['provider_profile_error'] =
                'Something went wrong while deactivating your provider profile.';

            $this->redirect(APP_URL . '/provider/profile/edit');
        }
    }

    /**
     * Reactivate an inactive provider profile.
     *
     * This method does not use getProviderForServiceManagement()
     * because that helper only allows active providers.
     */
    public function reactivateAccount()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        if (($_SESSION['user_role'] ?? '') === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        if (!$this->verifyAccountCsrfToken()) {
            $_SESSION['provider_profile_error'] =
                'Invalid request. Please try again.';

            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        try {
            $userModel = new User();
            $user = $userModel->findById($_SESSION['user_id']);

            if (!$user || $user['status'] !== 'active') {
                $_SESSION = [];
                session_destroy();

                $this->redirect(APP_URL . '/login');
                return;
            }

            $providerModel = new Provider();
            $provider = $providerModel->findByUserId($user['id']);

            if (!$provider || $provider['status'] !== 'inactive') {
                $_SESSION['provider_profile_error'] =
                    'No inactive provider profile was found.';

                $this->redirect(APP_URL . '/dashboard');
                return;
            }

            if (!$providerModel->reactivate($provider['id'])) {
                $_SESSION['provider_profile_error'] =
                    'Unable to reactivate your provider profile.';

                $this->redirect(APP_URL . '/dashboard');
                return;
            }

            $_SESSION['provider_profile_message'] =
                'Your provider profile has been reactivated successfully.';

            $this->redirect(APP_URL . '/provider/dashboard');

        } catch (Throwable $e) {
            error_log(
                'Servora provider account reactivation error: ' .
                $e->getMessage()
            );

            $_SESSION['provider_profile_error'] =
                'Something went wrong while reactivating your provider profile.';

            $this->redirect(APP_URL . '/dashboard');
        }
    }

    /**
     * Verify the provider profile CSRF token.
     */
    private function verifyAccountCsrfToken()
    {
        $sessionToken = $_SESSION['provider_profile_csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';

        return (
            !empty($sessionToken) &&
            !empty($submittedToken) &&
            hash_equals($sessionToken, $submittedToken)
        );
    }
}
