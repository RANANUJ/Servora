
<?php

class Service extends Model
{
    // Get services belonging to a main category
    public function getServicesByMainCategory($categoryId)
    {
        $sql = "SELECT
                    s.id,
                    s.category_id,
                    subcategory.parent_id AS main_category_id,
                    s.title,
                    s.slug,
                    s.description,
                    s.price,
                    s.price_type,
                    s.service_image,
                    s.created_at,
                    subcategory.name AS subcategory_name,
                    main_category.name AS main_category_name,
                    provider.id AS provider_id,
                    provider.business_name,
                    provider.city,
                    provider.state,
                    users.name AS provider_name,
                    (
                        SELECT ROUND(AVG(r.rating), 1)
                        FROM reviews r
                        WHERE r.service_id = s.id
                        AND r.status = 'published'
                    ) AS average_rating,
                    (
                        SELECT COUNT(*)
                        FROM reviews r
                        WHERE r.service_id = s.id
                        AND r.status = 'published'
                    ) AS review_count
                FROM services s
                INNER JOIN categories subcategory
                    ON s.category_id = subcategory.id
                INNER JOIN categories main_category
                    ON subcategory.parent_id = main_category.id
                INNER JOIN provider_profiles provider
                    ON s.provider_id = provider.id
                INNER JOIN users
                    ON provider.user_id = users.id
                WHERE main_category.id = :category_id
                AND main_category.status = 'active'
                AND subcategory.status = 'active'
                AND s.status = 'active'
                AND provider.status = 'active'
                AND users.status = 'active'
                ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':category_id' => $categoryId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Search active services by service name and provider location
    public function searchServices($query, $location = '')
    {
        $sql = "SELECT
                    s.id,
                    s.category_id,
                    subcategory.parent_id AS main_category_id,
                    s.title,
                    s.slug,
                    s.description,
                    s.price,
                    s.price_type,
                    s.service_image,
                    s.created_at,
                    subcategory.name AS subcategory_name,
                    main_category.name AS main_category_name,
                    provider.id AS provider_id,
                    provider.business_name,
                    provider.address AS provider_address,
                    provider.city,
                    provider.state,
                    provider.pincode,
                    users.name AS provider_name,
                    (
                        SELECT ROUND(AVG(r.rating), 1)
                        FROM reviews r
                        WHERE r.service_id = s.id
                        AND r.status = 'published'
                    ) AS average_rating,
                    (
                        SELECT COUNT(*)
                        FROM reviews r
                        WHERE r.service_id = s.id
                        AND r.status = 'published'
                    ) AS review_count
                FROM services s
                INNER JOIN categories subcategory
                    ON s.category_id = subcategory.id
                INNER JOIN categories main_category
                    ON subcategory.parent_id = main_category.id
                INNER JOIN provider_profiles provider
                    ON s.provider_id = provider.id
                INNER JOIN users
                    ON provider.user_id = users.id
                WHERE s.status = 'active'
                AND subcategory.status = 'active'
                AND main_category.status = 'active'
                AND provider.status = 'active'
                AND users.status = 'active'
                AND (
                    s.title LIKE :title_search
                    OR s.description LIKE :description_search
                    OR subcategory.name LIKE :subcategory_search
                    OR main_category.name LIKE :main_category_search
                    OR provider.business_name LIKE :business_search
                )";

        $params = [
            ':title_search' => '%' . $query . '%',
            ':description_search' => '%' . $query . '%',
            ':subcategory_search' => '%' . $query . '%',
            ':main_category_search' => '%' . $query . '%',
            ':business_search' => '%' . $query . '%'
        ];

        if ($location !== '') {
            $sql .= "
                AND (
                    provider.address LIKE :address_search
                    OR provider.city LIKE :city_search
                    OR provider.state LIKE :state_search
                    OR provider.pincode LIKE :pincode_search
                )";

            $locationSearch = '%' . $location . '%';

            $params[':address_search'] = $locationSearch;
            $params[':city_search'] = $locationSearch;
            $params[':state_search'] = $locationSearch;
            $params[':pincode_search'] = $locationSearch;
        }

        $sql .= " ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Get active service and category names for spelling suggestions
    public function getSearchableTerms()
    {
        $sql = "SELECT DISTINCT searchable_term
                FROM (
                    SELECT s.title AS searchable_term
                    FROM services s
                    INNER JOIN provider_profiles provider
                        ON s.provider_id = provider.id
                    INNER JOIN users
                        ON provider.user_id = users.id
                    WHERE s.status = 'active'
                    AND provider.status = 'active'
                    AND users.status = 'active'

                    UNION

                    SELECT category.name AS searchable_term
                    FROM categories category
                    WHERE category.status = 'active'
                ) AS search_terms
                WHERE searchable_term IS NOT NULL
                AND searchable_term <> ''
                ORDER BY searchable_term ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }


    // Find one active service with its provider details
    public static function findActiveById($id)
    {
        global $pdo;

        $sql = "SELECT
                    s.*,
                    sc.name AS subcategory_name,
                    mc.name AS main_category_name,
                    pp.id AS provider_id,
                    pp.user_id AS provider_user_id,
                    pp.business_name,
                    pp.address AS provider_address,
                    pp.city AS provider_city,
                    pp.state AS provider_state,
                    u.name AS provider_name
                FROM services s
                INNER JOIN categories sc
                    ON s.category_id = sc.id
                INNER JOIN categories mc
                    ON sc.parent_id = mc.id
                INNER JOIN provider_profiles pp
                    ON s.provider_id = pp.id
                INNER JOIN users u
                    ON pp.user_id = u.id
                WHERE s.id = :id
                AND s.status = 'active'
                AND pp.status = 'active'
                AND u.status = 'active'
                AND sc.status = 'active'
                AND mc.status = 'active'
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }


    // Get recently added active services for the homepage
    public function getFeaturedServices($limit = 8)
    {
        $limit = max(1, min((int) $limit, 12));

        $sql = "SELECT
                    s.id,
                    s.title,
                    s.price,
                    s.price_type,
                    s.service_image,
                    subcategory.name AS subcategory_name,
                    main_category.name AS main_category_name,
                    provider.business_name,
                    users.name AS provider_name,
                    (
                        SELECT ROUND(AVG(r.rating), 1)
                        FROM reviews r
                        WHERE r.service_id = s.id
                        AND r.status = 'published'
                    ) AS average_rating,
                    (
                        SELECT COUNT(*)
                        FROM reviews r
                        WHERE r.service_id = s.id
                        AND r.status = 'published'
                    ) AS review_count
                FROM services s
                INNER JOIN categories subcategory
                    ON s.category_id = subcategory.id
                INNER JOIN categories main_category
                    ON subcategory.parent_id = main_category.id
                INNER JOIN provider_profiles provider
                    ON s.provider_id = provider.id
                INNER JOIN users
                    ON provider.user_id = users.id
                WHERE s.status = 'active'
                AND subcategory.status = 'active'
                AND main_category.status = 'active'
                AND provider.status = 'active'
                AND users.status = 'active'
                ORDER BY s.created_at DESC
                LIMIT {$limit}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Get all services belonging to one provider
    // Used by the complete My Services page
    public function getServicesByProvider($providerId)
    {
        $sql = "SELECT
                    s.id,
                    s.title,
                    s.slug,
                    s.description,
                    s.price,
                    s.price_type,
                    s.service_image,
                    s.status,
                    s.created_at,
                    subcategory.name AS subcategory_name,
                    main_category.name AS main_category_name
                FROM services s
                LEFT JOIN categories subcategory
                    ON s.category_id = subcategory.id
                LEFT JOIN categories main_category
                    ON subcategory.parent_id = main_category.id
                WHERE s.provider_id = :provider_id
                ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':provider_id' => $providerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Get service statistics for the provider dashboard only
    public function getProviderDashboardStats($providerId)
    {
        $sql = "SELECT
                    COUNT(*) AS total_services,
                    COALESCE(
                        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END),
                        0
                    ) AS active_services
                FROM services
                WHERE provider_id = :provider_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':provider_id' => $providerId]);

        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'total_services' => (int) ($stats['total_services'] ?? 0),
            'active_services' => (int) ($stats['active_services'] ?? 0)
        ];
    }


    // Create a new service
    public function create(
        $providerId,
        $categoryId,
        $title,
        $slug,
        $description,
        $price,
        $priceType,
        $serviceImage
    ) {
        $sql = "INSERT INTO services
                (
                    provider_id,
                    category_id,
                    title,
                    slug,
                    description,
                    price,
                    price_type,
                    service_image,
                    status
                )
                VALUES
                (
                    :provider_id,
                    :category_id,
                    :title,
                    :slug,
                    :description,
                    :price,
                    :price_type,
                    :service_image,
                    'active'
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':provider_id' => $providerId,
            ':category_id' => $categoryId,
            ':title' => $title,
            ':slug' => $slug,
            ':description' => $description,
            ':price' => $price,
            ':price_type' => $priceType,
            ':service_image' => $serviceImage
        ]);
    }


    // Find a service only if it belongs to the provider
    public function findByIdForProvider($serviceId, $providerId)
    {
        $sql = "SELECT
                    s.*,
                    subcategory.id AS category_id,
                    subcategory.name AS subcategory_name,
                    subcategory.parent_id AS main_category_id,
                    main_category.name AS main_category_name
                FROM services s
                LEFT JOIN categories subcategory
                    ON s.category_id = subcategory.id
                LEFT JOIN categories main_category
                    ON subcategory.parent_id = main_category.id
                WHERE s.id = :service_id
                AND s.provider_id = :provider_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':service_id' => $serviceId,
            ':provider_id' => $providerId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }


    // Update a service belonging to the provider
    public function updateForProvider($serviceId, $providerId, $data)
    {
        $sql = "UPDATE services
                SET
                    category_id = :category_id,
                    title = :title,
                    slug = :slug,
                    description = :description,
                    price = :price,
                    price_type = :price_type,
                    service_image = :service_image
                WHERE id = :service_id
                AND provider_id = :provider_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':category_id' => $data['category_id'],
            ':title' => $data['title'],
            ':slug' => $data['slug'],
            ':description' => $data['description'],
            ':price' => $data['price'],
            ':price_type' => $data['price_type'],
            ':service_image' => $data['service_image'],
            ':service_id' => $serviceId,
            ':provider_id' => $providerId
        ]);
    }


    // Pause or activate a provider's service
    public function updateStatusForProvider(
        $serviceId,
        $providerId,
        $status
    ) {
        if (!in_array($status, ['active', 'inactive'], true)) {
            return false;
        }

        $sql = "UPDATE services
                SET status = :status
                WHERE id = :service_id
                AND provider_id = :provider_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':service_id' => $serviceId,
            ':provider_id' => $providerId
        ]);
    }


    // Delete a service only when it has no booking history
    public function deleteForProvider($serviceId, $providerId)
    {
        $sql = "DELETE FROM services
                WHERE id = :service_id
                AND provider_id = :provider_id
                AND NOT EXISTS (
                    SELECT 1
                    FROM bookings
                    WHERE bookings.service_id = services.id
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':service_id' => $serviceId,
            ':provider_id' => $providerId
        ]);

        return $stmt->rowCount() > 0;
    }
}
