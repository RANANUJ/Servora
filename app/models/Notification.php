
<?php

class Notification extends Model
{
    /**
     * Titles allowed in the admin notification feed.
     * Booking notifications are deliberately excluded.
     */
    private function getAdminNotificationTitles()
    {
        return [
            'New Customer Registered',
            'New Provider Application',
            'Provider Application Resubmitted',
            'New Service Created',
            'New Help & Support Request',
            'New Contact Us Message'
        ];
    }

    /**
     * Send a platform activity notification to every admin.
     */
    public function notifyAdmins($title, $message)
    {
        $allowedTitles = $this->getAdminNotificationTitles();

        if (!in_array($title, $allowedTitles, true)) {
            return false;
        }

        $adminQuery = $this->db->prepare("
            SELECT id
            FROM users
            WHERE role = 'admin'
        ");

        $adminQuery->execute();

        $adminIds = $adminQuery->fetchAll(PDO::FETCH_COLUMN);

        if (empty($adminIds)) {
            return false;
        }

        $insertQuery = $this->db->prepare("
            INSERT INTO notifications
                (user_id, title, message, type)
            VALUES
                (:user_id, :title, :message, 'system')
        ");

        foreach ($adminIds as $adminId) {
            $insertQuery->execute([
                ':user_id' => (int) $adminId,
                ':title' => $title,
                ':message' => $message
            ]);
        }

        return true;
    }

    /**
     * Get recent platform activity notifications for one admin.
     */
    public function getRecentAdminNotifications($adminId, $limit = 10)
    {
        $limit = max(1, min(50, (int) $limit));

        $allowedTitles = $this->getAdminNotificationTitles();
        $placeholders = implode(',', array_fill(0, count($allowedTitles), '?'));

        $sql = "
            SELECT *
            FROM notifications
            WHERE user_id = ?
              AND type = 'system'
              AND title IN ($placeholders)
            ORDER BY created_at DESC
            LIMIT $limit
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute(array_merge(
            [(int) $adminId],
            $allowedTitles
        ));

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count only unread platform activity notifications for one admin.
     */
    public function countUnreadAdminNotifications($adminId)
    {
        $allowedTitles = $this->getAdminNotificationTitles();
        $placeholders = implode(',', array_fill(0, count($allowedTitles), '?'));

        $sql = "
            SELECT COUNT(*)
            FROM notifications
            WHERE user_id = ?
              AND type = 'system'
              AND is_read = 0
              AND title IN ($placeholders)
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute(array_merge(
            [(int) $adminId],
            $allowedTitles
        ));

        return (int) $stmt->fetchColumn();
    }

    /**
     * Find an allowed admin notification belonging to the current admin.
     */
    public function findAdminNotificationForUser($notificationId, $adminId)
    {
        $allowedTitles = $this->getAdminNotificationTitles();
        $placeholders = implode(',', array_fill(0, count($allowedTitles), '?'));

        $sql = "
            SELECT *
            FROM notifications
            WHERE id = ?
              AND user_id = ?
              AND type = 'system'
              AND title IN ($placeholders)
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute(array_merge(
            [(int) $notificationId, (int) $adminId],
            $allowedTitles
        ));

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get all notifications for a user.
     * Existing customer/provider behaviour is preserved.
     */
    public function getByUserId($userId)
    {
        $sql = "
            SELECT *
            FROM notifications
            WHERE user_id = :user_id
            ORDER BY created_at DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get recent notifications for a user.
     */
    public function getRecentByUserId($userId, $limit = 5)
    {
        $limit = max(1, min(20, (int) $limit));

        $sql = "
            SELECT *
            FROM notifications
            WHERE user_id = :user_id
            ORDER BY created_at DESC
            LIMIT $limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count all unread notifications for a user.
     * Existing customer/provider behaviour is preserved.
     */
    public function countUnreadByUserId($userId)
    {
        $sql = "
            SELECT COUNT(*)
            FROM notifications
            WHERE user_id = :user_id
              AND is_read = 0
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Mark a user's notification as read.
     */
    public function markAsRead($notificationId, $userId)
    {
        $sql = "
            UPDATE notifications
            SET is_read = 1
            WHERE id = :id
              AND user_id = :user_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $notificationId,
            ':user_id' => $userId
        ]);
    }

    /**
     * Mark all notifications as read for a user.
     */
    public function markAllAsRead($userId)
    {
        $sql = "
            UPDATE notifications
            SET is_read = 1
            WHERE user_id = :user_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId
        ]);
    }

    /**
     * Delete one notification belonging to a user.
     */
    public function deleteForUser($notificationId, $userId)
    {
        $sql = "
            DELETE FROM notifications
            WHERE id = :id
              AND user_id = :user_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $notificationId,
            ':user_id' => $userId
        ]);
    }

    /**
     * Delete all notifications belonging to a user.
     */
    public function deleteAllForUser($userId)
    {
        $sql = "
            DELETE FROM notifications
            WHERE user_id = :user_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId
        ]);
    }

    /**
     * Find any notification belonging to a user.
     * Existing customer/provider behaviour is preserved.
     */
    public function findForUser($notificationId, $userId)
    {
        $sql = "
            SELECT *
            FROM notifications
            WHERE id = :id
              AND user_id = :user_id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $notificationId,
            ':user_id' => $userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
