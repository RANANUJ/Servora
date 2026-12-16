
<?php

/**
 * Handles admin notifications and AJAX notification actions.
 */
class AdminNotificationController extends AdminBaseController
{
    /**
     * Return recent notifications for the admin notification popup.
     */
    public function notificationFeed()
    {
        if (
            empty($_SESSION['user_id']) ||
            ($_SESSION['user_role'] ?? '') !== 'admin'
        ) {
            return $this->json([
                'success' => false,
                'message' => 'Unauthorized access.'
            ]);
        }

        $notificationModel = new Notification();
        $adminId = (int) $_SESSION['user_id'];

        return $this->json([
            'success' => true,
            'notifications' => $notificationModel->getRecentAdminNotifications(
                $adminId,
                10
            ),
            'unread_count' => $notificationModel->countUnreadAdminNotifications(
                $adminId
            )
        ]);
    }

    /**
     * Mark one admin notification as read.
     */
    public function notificationMarkReadAjax()
    {
        if (
            empty($_SESSION['user_id']) ||
            ($_SESSION['user_role'] ?? '') !== 'admin'
        ) {
            return $this->json([
                'success' => false,
                'message' => 'Unauthorized access.'
            ]);
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid security token.'
            ]);
        }

        $notificationId = (int) ($_POST['notification_id'] ?? 0);
        $adminId = (int) $_SESSION['user_id'];

        if ($notificationId <= 0) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid notification.'
            ]);
        }

        $notificationModel = new Notification();

        $notification = $notificationModel->findAdminNotificationForUser(
            $notificationId,
            $adminId
        );

        if (!$notification) {
            return $this->json([
                'success' => false,
                'message' => 'Notification not found.'
            ]);
        }

        $notificationModel->markAsRead($notificationId, $adminId);

        return $this->json([
            'success' => true,
            'unread_count' => $notificationModel->countUnreadAdminNotifications(
                $adminId
            )
        ]);
    }

    /**
     * Delete one admin notification.
     */
    public function notificationDeleteAjax()
    {
        if (
            empty($_SESSION['user_id']) ||
            ($_SESSION['user_role'] ?? '') !== 'admin'
        ) {
            return $this->json([
                'success' => false,
                'message' => 'Unauthorized access.'
            ]);
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid security token.'
            ]);
        }

        $notificationId = (int) ($_POST['notification_id'] ?? 0);
        $adminId = (int) $_SESSION['user_id'];

        if ($notificationId <= 0) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid notification.'
            ]);
        }

        $notificationModel = new Notification();

        $notification = $notificationModel->findAdminNotificationForUser(
            $notificationId,
            $adminId
        );

        if (!$notification) {
            return $this->json([
                'success' => false,
                'message' => 'Notification not found.'
            ]);
        }

        $deleted = $notificationModel->deleteForUser(
            $notificationId,
            $adminId
        );

        if (!$deleted) {
            return $this->json([
                'success' => false,
                'message' => 'Unable to delete notification.'
            ], 500);
        }

        return $this->json([
            'success' => true,
            'unread_count' => $notificationModel->countUnreadAdminNotifications(
                $adminId
            )
        ]);
    }

    /**
     * Display the full admin notifications page.
     */
    public function notifications()
    {
        $this->requireAdmin();

        $adminId = (int) $_SESSION['user_id'];
        $notificationModel = new Notification();

        $this->adminPage(
            'admin.notifications.index',
            'Notifications',
            'notifications',
            [
                'notifications' => $notificationModel->getRecentAdminNotifications(
                    $adminId,
                    50
                )
            ]
        );
    }
}
