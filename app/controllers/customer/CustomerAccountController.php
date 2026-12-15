
<?php

class CustomerAccountController extends Controller
{
    /**
     * Check whether the logged-in user can access customer pages.
     */
    private function getActiveCustomer()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            exit;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user) {
            $_SESSION = [];
            session_destroy();

            $this->redirect(APP_URL . '/login');
            exit;
        }

        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            exit;
        }

        if ($user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();

            $this->redirect(APP_URL . '/login');
            exit;
        }

        $_SESSION['user_name'] = $user['name'];

        return $user;
    }

    /**
     * Display account security and settings.
     */
    public function accountSettings()
    {
        $user = $this->getActiveCustomer();

        $notificationModel = new Notification();
        $bookingModel = new Booking();

        $this->view('dashboard.account-settings', [
            'user' => $user,
            'totalBookings' => $bookingModel->countBookingsByCustomer(
                $user['id']
            ),
            'unreadNotifications' => $notificationModel->countUnreadByUserId(
                $user['id']
            )
        ]);
    }

    /**
     * Change the customer's password after verifying the current password.
     */
    public function updatePassword()
    {
        if (empty($_SESSION['user_id'])) {
            $this->json([
                'success' => false,
                'message' => 'Please log in to continue.'
            ], 401);
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->json([
                'success' => false,
                'message' => 'Invalid security token.'
            ], 403);
        }

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if (
            $currentPassword === '' ||
            $newPassword === '' ||
            $confirmPassword === ''
        ) {
            $this->json([
                'success' => false,
                'message' => 'Please complete all password fields.'
            ], 422);
        }

        if (strlen($newPassword) < 8 || strlen($newPassword) > 64) {
            $this->json([
                'success' => false,
                'message' => 'Your new password must be between 8 and 64 characters.'
            ], 422);
        }

        if (
            !preg_match('/[a-z]/', $newPassword) ||
            !preg_match('/[A-Z]/', $newPassword) ||
            !preg_match('/[0-9]/', $newPassword)
        ) {
            $this->json([
                'success' => false,
                'message' => 'Use at least one uppercase letter, one lowercase letter and one number.'
            ], 422);
        }

        if ($newPassword !== $confirmPassword) {
            $this->json([
                'success' => false,
                'message' => 'The new password and confirmation do not match.'
            ], 422);
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || !password_verify($currentPassword, $user['password'])) {
            $this->json([
                'success' => false,
                'message' => 'Your current password is incorrect.'
            ], 422);
        }

        if (password_verify($newPassword, $user['password'])) {
            $this->json([
                'success' => false,
                'message' => 'Choose a password different from your current password.'
            ], 422);
        }

        try {
            $userModel->updatePassword(
                $_SESSION['user_id'],
                $newPassword
            );

            $this->json([
                'success' => true,
                'message' => 'Your password has been changed successfully.'
            ]);
        } catch (Throwable $exception) {
            error_log('Password update error: ' . $exception->getMessage());

            $this->json([
                'success' => false,
                'message' => 'Unable to update your password right now. Please try again.'
            ], 500);
        }
    }

    /**
     * Display the customer help and support page.
     */
    public function helpSupport()
    {
        $user = $this->getActiveCustomer();

        $notificationModel = new Notification();
        $bookingModel = new Booking();

        $this->view('dashboard.help-support', [
            'user' => $user,
            'totalBookings' => $bookingModel->countBookingsByCustomer(
                $user['id']
            ),
            'unreadNotifications' => $notificationModel->countUnreadByUserId(
                $user['id']
            )
        ]);
    }
}
