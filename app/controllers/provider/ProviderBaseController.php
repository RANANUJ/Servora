
<?php

/**
 * Shared base controller for provider sections.
 *
 * Handles provider authentication and verifies that
 * the logged-in user has an active provider profile.
 */
class ProviderBaseController extends Controller
{
    /**
     * Get the active provider belonging to the logged-in user.
     *
     * Redirects users who are not authorized to access
     * provider management pages.
     *
     * @return array|false
     */
    protected function getProviderForServiceManagement()
    {
        // Require an authenticated user.
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return false;
        }

        // Retrieve the logged-in user.
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        // Require an active user account.
        if (!$user || $user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();

            $this->redirect(APP_URL . '/login');
            return false;
        }

        // Prevent administrators from accessing provider pages.
        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return false;
        }

        // Retrieve the provider profile.
        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        // Require an active provider profile.
        if (!$provider || $provider['status'] !== 'active') {
            $this->redirect(APP_URL . '/dashboard');
            return false;
        }

        return $provider;
    }
}
