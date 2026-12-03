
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
                (
                    SELECT COUNT(*)
                    FROM users
                    WHERE role = 'customer'
                ) AS total_customers,

                (
                    SELECT COUNT(*)
                    FROM provider_profiles
                    WHERE application_status = 'approved'
                ) AS total_providers,

                (
                    SELECT COUNT(*)
                    FROM provider_profiles
                    WHERE application_status = 'pending'
                ) AS pending_applications,

                (
                    SELECT COUNT(*)
                    FROM services
                ) AS total_services,

                (
                    SELECT COUNT(*)
                    FROM bookings
                ) AS total_bookings,

                (
                    SELECT COUNT(*)
                    FROM reviews
                ) AS total_reviews,

                (
                    SELECT COUNT(*)
                    FROM categories
                ) AS total_categories,

                (
                    SELECT COUNT(*)
                    FROM contact_messages
                    WHERE status = 'new'
                ) AS new_messages
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * Get the latest bookings.
     */
    public function getRecentBookings($limit = 5)
    {
        $limit = max(1, min(20, (int) $limit));

        $sql = "
            SELECT
                b.id,
                b.booking_number,
                b.booking_date,
                b.booking_time,
                b.price,
                b.status,

                u.name AS customer_name,

                s.title AS service_title,

                pp.business_name

            FROM bookings b

            LEFT JOIN users u
                ON u.id = b.customer_id

            LEFT JOIN services s
                ON s.id = b.service_id

            LEFT JOIN provider_profiles pp
                ON pp.id = b.provider_id

            ORDER BY b.created_at DESC

            LIMIT $limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Get the latest pending provider applications.
     */
    public function getRecentApplications($limit = 5)
    {
        $limit = max(1, min(20, (int) $limit));

        $sql = "
            SELECT
                pp.user_id,
                pp.business_name,
                pp.application_submitted_at,

                u.name AS applicant_name,

                c.name AS category_name

            FROM provider_profiles pp

            INNER JOIN users u
                ON u.id = pp.user_id

            LEFT JOIN categories c
                ON c.id = pp.category_id

            WHERE pp.application_status = 'pending'

            ORDER BY pp.application_submitted_at ASC

            LIMIT $limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
