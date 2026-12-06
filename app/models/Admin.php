
<?php

class Admin extends Model
{
    /**
     * Get live statistics for the Admin Dashboard.
     */
    public function getDashboardStats()
    {
        $sql = "
            SELECT
                (SELECT COUNT(*) FROM users WHERE role = 'customer') AS total_customers,
                (SELECT COUNT(*) FROM provider_profiles WHERE application_status = 'approved') AS total_providers,
                (SELECT COUNT(*) FROM provider_profiles WHERE application_status = 'pending') AS pending_applications,
                (SELECT COUNT(*) FROM services) AS total_services,
                (SELECT COUNT(*) FROM bookings) AS total_bookings,
                (SELECT COUNT(*) FROM reviews) AS total_reviews,
                (SELECT COUNT(*) FROM categories) AS total_categories,
                (SELECT COUNT(*) FROM contact_messages WHERE status = 'new') AS new_messages
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getRecentBookings($limit = 5)
    {
        $limit = max(1, min(20, (int) $limit));

        $sql = "
            SELECT b.id, b.booking_number, b.booking_date, b.booking_time,
                   b.price, b.status, u.name AS customer_name,
                   s.title AS service_title, pp.business_name
            FROM bookings b
            LEFT JOIN users u ON u.id = b.customer_id
            LEFT JOIN services s ON s.id = b.service_id
            LEFT JOIN provider_profiles pp ON pp.id = b.provider_id
            ORDER BY b.created_at DESC
            LIMIT $limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentApplications($limit = 5)
    {
        $limit = max(1, min(20, (int) $limit));

        $sql = "
            SELECT pp.user_id, pp.business_name, pp.application_submitted_at,
                   u.name AS applicant_name, c.name AS category_name
            FROM provider_profiles pp
            INNER JOIN users u ON u.id = pp.user_id
            LEFT JOIN categories c ON c.id = pp.category_id
            WHERE pp.application_status = 'pending'
            ORDER BY pp.application_submitted_at ASC
            LIMIT $limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countUsers($search = '', $role = '', $status = '')
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = "(u.name LIKE :search_name OR u.email LIKE :search_email OR u.phone LIKE :search_phone)";
            $term = '%' . $search . '%';
            $params[':search_name'] = $term;
            $params[':search_email'] = $term;
            $params[':search_phone'] = $term;
        }

        if (in_array($role, ['customer', 'provider', 'admin'], true)) {
            $where[] = "u.role = :role";
            $params[':role'] = $role;
        }

        if (in_array($status, ['active', 'suspended'], true)) {
            $where[] = "u.status = :status";
            $params[':status'] = $status;
        }

        $sql = "SELECT COUNT(*) FROM users u";

        if ($where) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function getUsers($search = '', $role = '', $status = '', $limit = 20, $offset = 0)
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = "(u.name LIKE :search_name OR u.email LIKE :search_email OR u.phone LIKE :search_phone)";
            $term = '%' . $search . '%';
            $params[':search_name'] = $term;
            $params[':search_email'] = $term;
            $params[':search_phone'] = $term;
        }

        if (in_array($role, ['customer', 'provider', 'admin'], true)) {
            $where[] = "u.role = :role";
            $params[':role'] = $role;
        }

        if (in_array($status, ['active', 'suspended'], true)) {
            $where[] = "u.status = :status";
            $params[':status'] = $status;
        }

        $sql = "
            SELECT u.id, u.name, u.email, u.phone, u.role, u.status,
                   u.created_at, pp.business_name, pp.application_status,
                   pp.status AS provider_status
            FROM users u
            LEFT JOIN provider_profiles pp ON pp.user_id = u.id
        ";

        if ($where) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " ORDER BY u.created_at DESC, u.id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }

        $stmt->bindValue(':limit', max(1, (int) $limit), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, (int) $offset), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateUserStatus($userId, $status, $currentAdminId)
    {
        if (!in_array($status, ['active', 'suspended'], true)) {
            return false;
        }

        if ((int) $userId === (int) $currentAdminId) {
            return false;
        }

        $sql = "
            UPDATE users
            SET status = :status, updated_at = NOW()
            WHERE id = :user_id AND role <> 'admin'
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':status' => $status,
            ':user_id' => (int) $userId
        ]);

        return $stmt->rowCount() > 0;
    }

    /* ---------------- Provider management ---------------- */

    public function getManagedProviders($search = '', $status = '')
    {
        $where = ["pp.application_status = 'approved'"];
        $params = [];

        if ($search !== '') {
            $where[] = '(u.name LIKE :name OR u.email LIKE :email OR pp.business_name LIKE :business OR u.phone LIKE :phone)';
            $term = '%' . $search . '%';
            $params = [
                ':name' => $term,
                ':email' => $term,
                ':business' => $term,
                ':phone' => $term
            ];
        }

        if (in_array($status, ['active', 'inactive', 'suspended'], true)) {
            $where[] = 'pp.status = :provider_status';
            $params[':provider_status'] = $status;
        }

        $sql = "
            SELECT pp.id, pp.user_id, pp.business_name, pp.city, pp.state,
                   pp.status, pp.application_status, pp.created_at,
                   u.name AS owner_name, u.email, u.phone,
                   c.name AS category_name,
                   (SELECT COUNT(*) FROM services s WHERE s.provider_id = pp.id) AS service_count,
                   (SELECT COUNT(*) FROM bookings b WHERE b.provider_id = pp.id) AS booking_count
            FROM provider_profiles pp
            INNER JOIN users u ON u.id = pp.user_id
            LEFT JOIN categories c ON c.id = pp.category_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY pp.created_at DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateProviderStatus($providerId, $status)
    {
        if (!in_array($status, ['active', 'inactive', 'suspended'], true)) {
            return false;
        }

        $find = $this->db->prepare("
            SELECT user_id, business_name, status
            FROM provider_profiles
            WHERE id = :id AND application_status = 'approved'
            LIMIT 1
        ");

        $find->execute([':id' => (int) $providerId]);
        $provider = $find->fetch(PDO::FETCH_ASSOC);

        if (!$provider) {
            return false;
        }

        if ($provider['status'] === $status) {
            return true;
        }

        $stmt = $this->db->prepare("
            UPDATE provider_profiles
            SET status = :status, updated_at = NOW()
            WHERE id = :id AND application_status = 'approved'
        ");

        $stmt->execute([
            ':status' => $status,
            ':id' => (int) $providerId
        ]);

        $notice = $this->db->prepare("
            INSERT INTO notifications (user_id, title, message, type)
            VALUES (:user_id, :title, :message, 'account')
        ");

        $notice->execute([
            ':user_id' => (int) $provider['user_id'],
            ':title' => 'Provider account status updated',
            ':message' => 'Your provider profile (' . $provider['business_name'] . ') status was changed to ' . $status . ' by Servora administration.'
        ]);

        return true;
    }

    /* ---------------- Category management ---------------- */

    public function getAdminCategories($search = '')
    {
        $sql = "
            SELECT c.*, p.name AS parent_name
            FROM categories c
            LEFT JOIN categories p ON p.id = c.parent_id
        ";

        $params = [];

        if ($search !== '') {
            $sql .= " WHERE c.name LIKE :name";
            $params[':name'] = '%' . $search . '%';
        }

        $sql .= "
            ORDER BY
                COALESCE(c.parent_id, c.id),
                c.parent_id IS NOT NULL,
                c.sort_order,
                c.name
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoryOptions()
    {
        $stmt = $this->db->query("
            SELECT id, name
            FROM categories
            WHERE parent_id IS NULL
            ORDER BY sort_order ASC, name ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create or update a main category or subcategory.
     *
     * Main category: parent_id = NULL
     * Subcategory: parent_id = selected main category ID
     */
    public function saveCategory($id, $parentId, $name, $description, $sortOrder, $status)
    {
        $id = (int) $id;
        $parentId = (int) $parentId;
        $name = trim($name);
        $description = trim($description);
        $sortOrder = (int) $sortOrder;
        $status = trim($status);

        if (
            $name === '' ||
            strlen($name) > 120 ||
            !in_array($status, ['active', 'inactive'], true)
        ) {
            return false;
        }

        // Convert 0 into NULL for a main category.
        $parentId = $parentId > 0 ? $parentId : null;

        // A category cannot be its own parent.
        if ($id > 0 && $parentId !== null && $parentId === $id) {
            return false;
        }

        // If a parent is selected, it must be an existing main category.
        if ($parentId !== null) {
            $parentCheck = $this->db->prepare("
                SELECT id
                FROM categories
                WHERE id = :id
                  AND parent_id IS NULL
                LIMIT 1
            ");

            $parentCheck->execute([':id' => $parentId]);

            if (!$parentCheck->fetchColumn()) {
                return false;
            }
        }

        // Do not convert a main category with children into a subcategory.
        if ($id > 0 && $parentId !== null) {
            $childrenCheck = $this->db->prepare("
                SELECT COUNT(*)
                FROM categories
                WHERE parent_id = :id
            ");

            $childrenCheck->execute([':id' => $id]);

            if ((int) $childrenCheck->fetchColumn() > 0) {
                return false;
            }
        }

        // Ensure the category exists when editing.
        if ($id > 0) {
            $existsCheck = $this->db->prepare("
                SELECT id
                FROM categories
                WHERE id = :id
                LIMIT 1
            ");

            $existsCheck->execute([':id' => $id]);

            if (!$existsCheck->fetchColumn()) {
                return false;
            }
        }

        // Generate a URL-friendly unique slug.
        $baseSlug = strtolower(trim(
            preg_replace('/[^A-Za-z0-9-]+/', '-', $name),
            '-'
        ));

        if ($baseSlug === '') {
            return false;
        }

        $baseSlug = substr($baseSlug, 0, 140);
        $slug = $baseSlug;
        $suffix = 1;

        while (true) {
            $check = $this->db->prepare("
                SELECT COUNT(*)
                FROM categories
                WHERE slug = :slug
                  AND id <> :id
            ");

            $check->execute([
                ':slug' => $slug,
                ':id' => $id
            ]);

            if ((int) $check->fetchColumn() === 0) {
                break;
            }

            $suffix++;

            if ($suffix > 100) {
                return false;
            }

            $slug = $baseSlug . '-' . $suffix;
        }

        if ($id > 0) {
            $stmt = $this->db->prepare("
                UPDATE categories
                SET parent_id = :parent_id,
                    name = :name,
                    slug = :slug,
                    description = :description,
                    sort_order = :sort_order,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id
            ");

            return $stmt->execute([
                ':parent_id' => $parentId,
                ':name' => $name,
                ':slug' => $slug,
                ':description' => $description,
                ':sort_order' => $sortOrder,
                ':status' => $status,
                ':id' => $id
            ]);
        }

        // Create a new category.
        $stmt = $this->db->prepare("
            INSERT INTO categories (
                parent_id,
                name,
                slug,
                description,
                sort_order,
                status
            )
            VALUES (
                :parent_id,
                :name,
                :slug,
                :description,
                :sort_order,
                :status
            )
        ");

        return $stmt->execute([
            ':parent_id' => $parentId,
            ':name' => $name,
            ':slug' => $slug,
            ':description' => $description,
            ':sort_order' => $sortOrder,
            ':status' => $status
        ]);
    }

    public function toggleCategoryStatus($id, $status)
    {
        if (!in_array($status, ['active', 'inactive'], true)) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE categories
            SET status = :status, updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->execute([
            ':status' => $status,
            ':id' => (int) $id
        ]);

        return $stmt->rowCount() > 0 ||
            $this->recordExists('categories', (int) $id);
    }

    /* ---------------- Service management ---------------- */

    public function getAdminServices($search = '', $status = '')
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(s.title LIKE :title OR pp.business_name LIKE :business OR u.name LIKE :owner)';
            $term = '%' . $search . '%';
            $params = [
                ':title' => $term,
                ':business' => $term,
                ':owner' => $term
            ];
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $where[] = 's.status = :status';
            $params[':status'] = $status;
        }

        $sql = "
            SELECT s.id, s.title, s.price, s.price_type, s.status,
                   s.created_at, c.name AS category_name,
                   pp.business_name, u.name AS owner_name
            FROM services s
            INNER JOIN provider_profiles pp ON pp.id = s.provider_id
            INNER JOIN users u ON u.id = pp.user_id
            LEFT JOIN categories c ON c.id = s.category_id
        ";

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY s.created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateServiceStatus($id, $status)
    {
        if (!in_array($status, ['active', 'inactive'], true)) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE services
            SET status = :status, updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->execute([
            ':status' => $status,
            ':id' => (int) $id
        ]);

        return $stmt->rowCount() > 0 ||
            $this->recordExists('services', (int) $id);
    }

    /* ---------------- Booking management ---------------- */

    public function getAdminBookings($search = '', $status = '')
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(b.booking_number LIKE :number OR cu.name LIKE :customer OR pp.business_name LIKE :business OR s.title LIKE :service)';
            $term = '%' . $search . '%';
            $params = [
                ':number' => $term,
                ':customer' => $term,
                ':business' => $term,
                ':service' => $term
            ];
        }

        $valid = ['pending', 'accepted', 'rejected', 'in_progress', 'completed', 'cancelled'];

        if (in_array($status, $valid, true)) {
            $where[] = 'b.status = :status';
            $params[':status'] = $status;
        }

        $sql = "
            SELECT b.id, b.booking_number, b.booking_date, b.booking_time,
                   b.price, b.status, b.created_at,
                   cu.name AS customer_name, pp.business_name,
                   s.title AS service_title
            FROM bookings b
            LEFT JOIN users cu ON cu.id = b.customer_id
            LEFT JOIN provider_profiles pp ON pp.id = b.provider_id
            LEFT JOIN services s ON s.id = b.service_id
        ";

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY b.created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateBookingStatus($id, $status)
    {
        $valid = ['pending', 'accepted', 'rejected', 'in_progress', 'completed', 'cancelled'];

        if (!in_array($status, $valid, true)) {
            return false;
        }

        $find = $this->db->prepare("
            SELECT b.customer_id, b.booking_number, b.status,
                   pp.user_id AS provider_user_id
            FROM bookings b
            LEFT JOIN provider_profiles pp ON pp.id = b.provider_id
            WHERE b.id = :id
            LIMIT 1
        ");

        $find->execute([':id' => (int) $id]);
        $booking = $find->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            return false;
        }

        if ($booking['status'] === $status) {
            return true;
        }

        $stmt = $this->db->prepare("
            UPDATE bookings
            SET status = :status, updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->execute([
            ':status' => $status,
            ':id' => (int) $id
        ]);

        $label = ucwords(str_replace('_', ' ', $status));

        $notice = $this->db->prepare("
            INSERT INTO notifications
                (user_id, title, message, type, related_booking_id)
            VALUES
                (:user_id, :title, :message, 'booking', :booking_id)
        ");

        $message = 'Booking ' . $booking['booking_number'] .
            ' status was updated to ' . $label .
            ' by Servora administration.';

        $notice->execute([
            ':user_id' => (int) $booking['customer_id'],
            ':title' => 'Booking status updated',
            ':message' => $message,
            ':booking_id' => (int) $id
        ]);

        if (!empty($booking['provider_user_id'])) {
            $notice->execute([
                ':user_id' => (int) $booking['provider_user_id'],
                ':title' => 'Booking status updated',
                ':message' => $message,
                ':booking_id' => (int) $id
            ]);
        }

        return true;
    }

    /* ---------------- Review management ---------------- */

    public function getAdminReviews($status = '')
    {
        $params = [];

        $sql = "
            SELECT r.id, r.rating, r.comment, r.status, r.created_at,
                   cu.name AS customer_name, pp.business_name,
                   s.title AS service_title, b.booking_number
            FROM reviews r
            LEFT JOIN users cu ON cu.id = r.customer_id
            LEFT JOIN provider_profiles pp ON pp.id = r.provider_id
            LEFT JOIN services s ON s.id = r.service_id
            LEFT JOIN bookings b ON b.id = r.booking_id
        ";

        if (in_array($status, ['published', 'hidden'], true)) {
            $sql .= ' WHERE r.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY r.created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateReviewStatus($id, $status)
    {
        if (!in_array($status, ['published', 'hidden'], true)) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE reviews
            SET status = :status, updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->execute([
            ':status' => $status,
            ':id' => (int) $id
        ]);

        return $stmt->rowCount() > 0 ||
            $this->recordExists('reviews', (int) $id);
    }

    /* ---------------- Contact messages ---------------- */

    public function getAdminMessages($search = '', $status = '')
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(name LIKE :name OR email LIKE :email OR subject LIKE :subject)';
            $term = '%' . $search . '%';
            $params = [
                ':name' => $term,
                ':email' => $term,
                ':subject' => $term
            ];
        }

        if (in_array($status, ['new', 'read', 'replied', 'closed'], true)) {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }

        $sql = 'SELECT * FROM contact_messages';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateMessageStatus($id, $status)
    {
        if (!in_array($status, ['new', 'read', 'replied', 'closed'], true)) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE contact_messages
            SET status = :status, updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->execute([
            ':status' => $status,
            ':id' => (int) $id
        ]);

        return $stmt->rowCount() > 0 ||
            $this->recordExists('contact_messages', (int) $id);
    }

    /* ---------------- Reports and analytics ---------------- */

    public function getAdminReports()
    {
        $summary = $this->db->query("
            SELECT
                (SELECT COUNT(*) FROM users WHERE role = 'customer') customers,
                (SELECT COUNT(*) FROM provider_profiles WHERE application_status = 'approved') providers,
                (SELECT COUNT(*) FROM services) services,
                (SELECT COUNT(*) FROM bookings) bookings,
                (SELECT COALESCE(SUM(price), 0) FROM bookings WHERE status = 'completed') completed_booking_value,
                (SELECT COUNT(*) FROM reviews) reviews,
                (SELECT COALESCE(AVG(rating), 0) FROM reviews WHERE status = 'published') average_rating
        ")->fetch(PDO::FETCH_ASSOC);

        $monthly = $this->db->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') month,
                   COUNT(*) total
            FROM bookings
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month
        ")->fetchAll(PDO::FETCH_ASSOC);

        $statuses = $this->db->query("
            SELECT status, COUNT(*) total
            FROM bookings
            GROUP BY status
            ORDER BY total DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $popular = $this->db->query("
            SELECT c.name, COUNT(b.id) total
            FROM categories c
            LEFT JOIN services s ON s.category_id = c.id
            LEFT JOIN bookings b ON b.service_id = s.id
            GROUP BY c.id, c.name
            ORDER BY total DESC, c.name
            LIMIT 8
        ")->fetchAll(PDO::FETCH_ASSOC);

        return [
            'summary' => $summary,
            'monthly' => $monthly,
            'statuses' => $statuses,
            'popular' => $popular
        ];
    }

    /* ---------------- Platform notifications ---------------- */

    public function getAdminNotifications()
    {
        $sql = "
            SELECT n.id, n.title, n.message, n.type, n.is_read,
                   n.created_at, u.name AS recipient_name, u.email
            FROM notifications n
            LEFT JOIN users u ON u.id = n.user_id
            ORDER BY n.created_at DESC
            LIMIT 200
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ---------------- Admin settings ---------------- */

    public function getAdminAccount($id)
    {
        $stmt = $this->db->prepare("
            SELECT id, name, email, phone, created_at
            FROM users
            WHERE id = :id AND role = 'admin'
            LIMIT 1
        ");

        $stmt->execute([':id' => (int) $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateAdminAccount($id, $name, $email, $phone)
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET name = :name, email = :email, phone = :phone,
                updated_at = NOW()
            WHERE id = :id AND role = 'admin'
        ");

        return $stmt->execute([
            ':name' => trim($name),
            ':email' => trim($email),
            ':phone' => trim($phone),
            ':id' => (int) $id
        ]);
    }

    public function changeAdminPassword($id, $currentPassword, $newPassword)
    {
        $stmt = $this->db->prepare("
            SELECT password
            FROM users
            WHERE id = :id AND role = 'admin'
            LIMIT 1
        ");

        $stmt->execute([':id' => (int) $id]);
        $hash = $stmt->fetchColumn();

        if (!$hash || !password_verify($currentPassword, $hash)) {
            return false;
        }

        $update = $this->db->prepare("
            UPDATE users
            SET password = :password, updated_at = NOW()
            WHERE id = :id AND role = 'admin'
        ");

        return $update->execute([
            ':password' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':id' => (int) $id
        ]);
    }

    private function recordExists($table, $id)
    {
        $allowed = [
            'categories',
            'services',
            'bookings',
            'reviews',
            'contact_messages'
        ];

        if (!in_array($table, $allowed, true)) {
            return false;
        }

        $stmt = $this->db->prepare("
            SELECT 1 FROM {$table} WHERE id = :id LIMIT 1
        ");

        $stmt->execute([':id' => $id]);

        return (bool) $stmt->fetchColumn();
    }

    private function providerRecordExists($id)
    {
        $stmt = $this->db->prepare("
            SELECT 1
            FROM provider_profiles
            WHERE id = :id AND application_status = 'approved'
            LIMIT 1
        ");

        $stmt->execute([':id' => $id]);

        return (bool) $stmt->fetchColumn();
    }
}
