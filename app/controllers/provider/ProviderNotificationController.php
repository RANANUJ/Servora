
<?php

/**
 * Handles the provider notifications page and page actions.
 */
class ProviderNotificationController extends ProviderBaseController
{
    /**
     * Display all notifications for the logged-in provider.
     */
    public function notifications()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        try {
            $notificationModel = new Notification();
            $userId = $_SESSION['user_id'];

            $notifications = $notificationModel->getByUserId($userId);
            $unreadCount = $notificationModel->countUnreadByUserId($userId);

            $notificationMessage = $_SESSION['notification_message'] ?? null;
            $notificationError = $_SESSION['notification_error'] ?? null;

            unset(
                $_SESSION['notification_message'],
                $_SESSION['notification_error']
            );

            $this->view('provider.notifications.index', [
                'notifications' => $notifications,
                'unreadCount' => $unreadCount,
                'csrfToken' => Csrf::token(),
                'notificationMessage' => $notificationMessage,
                'notificationError' => $notificationError,
                'pageTitle' => 'Notifications',
                'activePage' => 'notifications'
            ]);

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notifications page error: ' .
                $exception->getMessage()
            );

            $_SESSION['notification_error'] =
                'Unable to load notifications. Please try again.';

            $this->redirect(APP_URL . '/provider/dashboard');
            return;
        }
    }

    /**
     * Mark one notification as read from the notifications page.
     */
    public function markNotificationRead()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/notifications');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $_SESSION['notification_error'] =
                'Your session expired. Refresh the page and try again.';

            $this->redirect(APP_URL . '/provider/notifications');
            return;
        }

        $notificationId = filter_var(
            $_POST['notification_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$notificationId || $notificationId < 1) {
            $_SESSION['notification_error'] =
                'Invalid notification selected.';

            $this->redirect(APP_URL . '/provider/notifications');
            return;
        }

        try {
            $notificationModel = new Notification();

            $notification = $notificationModel->findForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            if (!$notification) {
                $_SESSION['notification_error'] =
                    'Notification not found.';
            } else {
                $notificationModel->markAsRead(
                    $notificationId,
                    $_SESSION['user_id']
                );

                $_SESSION['notification_message'] =
                    'Notification marked as read.';
            }

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification read error: ' .
                $exception->getMessage()
            );

            $_SESSION['notification_error'] =
                'Unable to update notification. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    /**
     * Delete one notification from the notifications page.
     */
    public function deleteNotification()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/notifications');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $_SESSION['notification_error'] =
                'Your session expired. Refresh the page and try again.';

            $this->redirect(APP_URL . '/provider/notifications');
            return;
        }

        $notificationId = filter_var(
            $_POST['notification_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$notificationId || $notificationId < 1) {
            $_SESSION['notification_error'] =
                'Invalid notification selected.';

            $this->redirect(APP_URL . '/provider/notifications');
            return;
        }

        try {
            $notificationModel = new Notification();

            $notification = $notificationModel->findForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            if (!$notification) {
                $_SESSION['notification_error'] =
                    'Notification not found.';
            } else {
                $notificationModel->deleteForUser(
                    $notificationId,
                    $_SESSION['user_id']
                );

                $_SESSION['notification_message'] =
                    'Notification deleted successfully.';
            }

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification delete error: ' .
                $exception->getMessage()
            );

            $_SESSION['notification_error'] =
                'Unable to delete notification. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    /**
     * Open a provider notification.
     * Mark it as read and redirect to provider bookings.
     */
    public function openNotification()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $notificationId = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$notificationId || $notificationId < 1) {
            $_SESSION['booking_error'] =
                'Invalid notification selected.';

            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        try {
            $notificationModel = new Notification();

            $notification = $notificationModel->findForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            if (!$notification) {
                $_SESSION['booking_error'] =
                    'Notification not found.';

                $this->redirect(APP_URL . '/provider/bookings');
                return;
            }

            $notificationModel->markAsRead(
                $notificationId,
                $_SESSION['user_id']
            );

            $this->redirect(APP_URL . '/provider/bookings');
            return;

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification open error: ' .
                $exception->getMessage()
            );

            $_SESSION['booking_error'] =
                'Unable to open this notification. Please try again.';

            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }
    }
}
