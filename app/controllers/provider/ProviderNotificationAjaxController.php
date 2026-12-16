
<?php

/**
 * Handles provider notification popup and AJAX actions.
 */
class ProviderNotificationAjaxController extends ProviderBaseController
{
    /**
     * Return recent provider notifications for the header popup.
     */
    public function notificationFeed()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $provider = $this->getProviderForServiceManagement();

            if (!$provider) {
                http_response_code(401);

                echo json_encode([
                    'success' => false,
                    'message' => 'Please log in as a provider.'
                ]);
                return;
            }

            $notificationModel = new Notification();
            $userId = $_SESSION['user_id'];

            $notifications = $notificationModel->getRecentByUserId(
                $userId,
                10
            );

            $unreadCount = $notificationModel->countUnreadByUserId(
                $userId
            );

            echo json_encode([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
            return;

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification feed error: ' .
                $exception->getMessage()
            );

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Unable to load notifications.'
            ]);
            return;
        }
    }

    /**
     * Mark one provider notification as read using AJAX.
     */
    public function notificationMarkReadAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);

                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid request method.'
                ]);
                return;
            }

            $provider = $this->getProviderForServiceManagement();

            if (!$provider) {
                http_response_code(401);

                echo json_encode([
                    'success' => false,
                    'message' => 'Please log in as a provider.'
                ]);
                return;
            }

            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                http_response_code(419);

                echo json_encode([
                    'success' => false,
                    'message' => 'Your session expired. Refresh the page and try again.'
                ]);
                return;
            }

            $notificationId = filter_var(
                $_POST['notification_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$notificationId || $notificationId < 1) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid notification.'
                ]);
                return;
            }

            $notificationModel = new Notification();

            $notification = $notificationModel->findForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            if (!$notification) {
                http_response_code(404);

                echo json_encode([
                    'success' => false,
                    'message' => 'Notification not found.'
                ]);
                return;
            }

            $notificationModel->markAsRead(
                $notificationId,
                $_SESSION['user_id']
            );

            echo json_encode([
                'success' => true,
                'unread_count' => $notificationModel->countUnreadByUserId(
                    $_SESSION['user_id']
                )
            ]);
            return;

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification read error: ' .
                $exception->getMessage()
            );

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Unable to update notification.'
            ]);
            return;
        }
    }

    /**
     * Delete one provider notification using AJAX.
     */
    public function notificationDeleteAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);

                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid request method.'
                ]);
                return;
            }

            $provider = $this->getProviderForServiceManagement();

            if (!$provider) {
                http_response_code(401);

                echo json_encode([
                    'success' => false,
                    'message' => 'Please log in as a provider.'
                ]);
                return;
            }

            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                http_response_code(419);

                echo json_encode([
                    'success' => false,
                    'message' => 'Your session expired. Refresh the page and try again.'
                ]);
                return;
            }

            $notificationId = filter_var(
                $_POST['notification_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$notificationId || $notificationId < 1) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid notification.'
                ]);
                return;
            }

            $notificationModel = new Notification();

            $notification = $notificationModel->findForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            if (!$notification) {
                http_response_code(404);

                echo json_encode([
                    'success' => false,
                    'message' => 'Notification not found.'
                ]);
                return;
            }

            $notificationModel->deleteForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            echo json_encode([
                'success' => true,
                'unread_count' => $notificationModel->countUnreadByUserId(
                    $_SESSION['user_id']
                )
            ]);
            return;

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification delete error: ' .
                $exception->getMessage()
            );

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Unable to delete notification.'
            ]);
            return;
        }
    }
}
