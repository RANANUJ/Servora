
<?php

class CustomerNotificationController extends Controller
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
     * Return recent notifications for the dashboard header popup.
     */
    public function notificationFeed()
    {
        if (empty($_SESSION['user_id'])) {
            $this->json([
                'success' => false,
                'message' => 'Please log in to continue.'
            ], 401);
        }

        $user = $this->getActiveCustomer();

        $notificationModel = new Notification();

        $notifications = $notificationModel->getRecentByUserId(
            $user['id'],
            10
        );

        $unreadNotifications = $notificationModel->countUnreadByUserId(
            $user['id']
        );

        $this->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadNotifications
        ]);
    }

    /**
     * Display customer notifications.
     */
    public function notifications()
    {
        $user = $this->getActiveCustomer();

        $notificationModel = new Notification();
        $bookingModel = new Booking();

        $notifications = $notificationModel->getByUserId($user['id']);

        $totalBookings = $bookingModel->countBookingsByCustomer(
            $user['id']
        );

        $unreadNotifications = $notificationModel->countUnreadByUserId(
            $user['id']
        );

        $this->view('dashboard.notifications', [
            'user' => $user,
            'notifications' => $notifications,
            'totalBookings' => $totalBookings,
            'unreadNotifications' => $unreadNotifications
        ]);
    }

    /**
     * Mark one notification as read.
     */
    public function markNotificationRead()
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

        $notificationId = filter_var(
            $_POST['notification_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$notificationId || $notificationId <= 0) {
            $this->json([
                'success' => false,
                'message' => 'Invalid notification.'
            ], 422);
        }

        $notificationModel = new Notification();

        $updated = $notificationModel->markAsRead(
            $notificationId,
            $_SESSION['user_id']
        );

        $this->json([
            'success' => true,
            'message' => $updated
                ? 'Notification marked as read.'
                : 'Notification was already read or does not exist.'
        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllNotificationsRead()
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

        $notificationModel = new Notification();

        $notificationModel->markAllAsRead($_SESSION['user_id']);

        $this->json([
            'success' => true,
            'message' => 'All notifications marked as read.'
        ]);
    }

    /**
     * Delete one notification owned by the signed-in customer.
     */
    public function deleteNotification()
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

        $notificationId = filter_var(
            $_POST['notification_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$notificationId || $notificationId < 1) {
            $this->json([
                'success' => false,
                'message' => 'Invalid notification.'
            ], 422);
        }

        $deleted = (new Notification())->deleteForUser(
            $notificationId,
            $_SESSION['user_id']
        );

        $this->json([
            'success' => $deleted,
            'message' => $deleted
                ? 'Notification deleted.'
                : 'Notification was not found.'
        ], $deleted ? 200 : 404);
    }

    /**
     * Delete all notifications owned by the signed-in customer.
     */
    public function deleteAllNotifications()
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

        (new Notification())->deleteAllForUser($_SESSION['user_id']);

        $this->json([
            'success' => true,
            'message' => 'All notifications have been deleted.'
        ]);
    }
}
