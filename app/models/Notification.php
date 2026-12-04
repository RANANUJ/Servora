
<?php

class Notification extends Model
{
    /**
     * Get all notifications belonging to a user.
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

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get recent notifications for the dashboard.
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

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count unread notifications.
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

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Mark one notification as read.
     *
     * The user_id condition prevents users from
     * updating another user's notification.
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

        $stmt->execute([
            ':id' => $notificationId,
            ':user_id' => $userId
        ]);

        return $stmt->rowCount() > 0;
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
            AND is_read = 0
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId
        ]);
    }


    /** Delete one notification belonging to the signed-in user. */
    public function deleteForUser($notificationId, $userId)
    {
        $sql = "DELETE FROM notifications WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $notificationId,
            ':user_id' => $userId
        ]);
        return $stmt->rowCount() === 1;
    }

    /** Delete all notifications belonging to one user only. */
    public function deleteAllForUser($userId)
    {
        $sql = "DELETE FROM notifications WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->rowCount();
    }


/**
 * Find one notification belonging to a specific user.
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

    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

}
