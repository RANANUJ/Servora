
<?php

class Provider extends Model
{
    // Find provider profile using user ID
    public function findByUserId($userId)
    {
        $sql = "SELECT *
                FROM provider_profiles
                WHERE user_id = :user_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetch();
    }


    // Save or remove the business profile photo for this provider.
    public function updateBusinessImage($providerId, $imagePath)
    {
        $sql = "UPDATE provider_profiles
                SET business_image = :business_image,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :provider_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':business_image' => $imagePath,
            ':provider_id' => $providerId
        ]);
    }


    // Create a new provider profile
    public function create(
        $userId,
        $categoryId,
        $businessName,
        $description,
        $address,
        $city,
        $state,
        $pincode
    ) {
        $sql = "INSERT INTO provider_profiles
                (
                    user_id,
                    category_id,
                    business_name,
                    description,
                    address,
                    city,
                    state,
                    pincode,
                    status
                )
                VALUES
                (
                    :user_id,
                    :category_id,
                    :business_name,
                    :description,
                    :address,
                    :city,
                    :state,
                    :pincode,
                    'active'
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId,
            ':category_id' => $categoryId,
            ':business_name' => $businessName,
            ':description' => $description,
            ':address' => $address,
            ':city' => $city,
            ':state' => $state,
            ':pincode' => $pincode
        ]);
    }


    // Update provider business profile
    public function updateProfile(
        $providerId,
        $categoryId,
        $businessName,
        $description,
        $address,
        $city,
        $state,
        $pincode
    ) {
        $sql = "UPDATE provider_profiles
                SET
                    category_id = :category_id,
                    business_name = :business_name,
                    description = :description,
                    address = :address,
                    city = :city,
                    state = :state,
                    pincode = :pincode,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :provider_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':category_id' => $categoryId,
            ':business_name' => $businessName,
            ':description' => $description,
            ':address' => $address,
            ':city' => $city,
            ':state' => $state,
            ':pincode' => $pincode,
            ':provider_id' => $providerId
        ]);
    }


    // Deactivate provider profile without deleting customer account
    public function deactivate($providerId)
    {
        $sql = "UPDATE provider_profiles
                SET status = 'inactive',
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :provider_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':provider_id' => $providerId
        ]);
    }


    // Reactivate an existing provider account
    public function reactivate($providerId)
    {
        $sql = "UPDATE provider_profiles
                SET status = 'active'
                WHERE id = :provider_id
                AND status = 'inactive'";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':provider_id' => $providerId
        ]);

        return $stmt->rowCount() > 0;
    }


    // Create a new provider application.
    // New applications must wait for admin approval.
    public function createApplication(
        $userId,
        $categoryId,
        $businessName,
        $description,
        $address,
        $city,
        $state,
        $pincode
    ) {
        $sql = "
            INSERT INTO provider_profiles (
                user_id,
                category_id,
                business_name,
                description,
                address,
                city,
                state,
                pincode,
                status,
                application_status,
                rejection_reason,
                application_submitted_at,
                reviewed_at,
                created_at,
                updated_at
            )
            VALUES (
                :user_id,
                :category_id,
                :business_name,
                :description,
                :address,
                :city,
                :state,
                :pincode,
                'inactive',
                'pending',
                NULL,
                NOW(),
                NULL,
                NOW(),
                NOW()
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId,
            ':category_id' => $categoryId,
            ':business_name' => $businessName,
            ':description' => $description,
            ':address' => $address,
            ':city' => $city,
            ':state' => $state,
            ':pincode' => $pincode
        ]);
    }


    // Update a rejected provider application and submit it again.
    public function resubmitApplication(
        $userId,
        $categoryId,
        $businessName,
        $description,
        $address,
        $city,
        $state,
        $pincode,
        $resubmissionNote
    ) {
        $sql = "
            UPDATE provider_profiles
            SET
                category_id = :category_id,
                business_name = :business_name,
                description = :description,
                address = :address,
                city = :city,
                state = :state,
                pincode = :pincode,
                resubmission_note = :resubmission_note,
                status = 'inactive',
                application_status = 'pending',
                rejection_reason = NULL,
                application_submitted_at = NOW(),
                reviewed_at = NULL,
                updated_at = NOW()
            WHERE user_id = :user_id
              AND application_status = 'rejected'
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':category_id' => $categoryId,
            ':business_name' => $businessName,
            ':description' => $description,
            ':address' => $address,
            ':city' => $city,
            ':state' => $state,
            ':pincode' => $pincode,
            ':resubmission_note' => $resubmissionNote,
            ':user_id' => $userId
        ]);

        return $stmt->rowCount() > 0;
    }


    // Approve a provider application.
    public function approveApplication($userId)
    {
        $sql = "
            UPDATE provider_profiles
            SET
                application_status = 'approved',
                status = 'active',
                rejection_reason = NULL,
                reviewed_at = NOW(),
                updated_at = NOW()
            WHERE user_id = :user_id
              AND application_status = 'pending'
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->rowCount() > 0;
    }


    // Reject a provider application with a mandatory reason.
    public function rejectApplication($userId, $reason)
    {
        $reason = trim($reason);

        if ($reason === '') {
            return false;
        }

        $sql = "
            UPDATE provider_profiles
            SET
                application_status = 'rejected',
                status = 'inactive',
                rejection_reason = :reason,
                reviewed_at = NOW(),
                updated_at = NOW()
            WHERE user_id = :user_id
              AND application_status = 'pending'
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':reason' => $reason,
            ':user_id' => $userId
        ]);

        return $stmt->rowCount() > 0;
    }


    // Get all provider applications waiting for admin review.
    public function getPendingApplications()
    {
        $sql = "
            SELECT
                pp.*,
                u.name AS applicant_name,
                u.email AS applicant_email,
                u.phone AS applicant_phone,
                c.name AS category_name
            FROM provider_profiles pp
            INNER JOIN users u
                ON u.id = pp.user_id
            LEFT JOIN categories c
                ON c.id = pp.category_id
            WHERE pp.application_status = 'pending'
            ORDER BY pp.application_submitted_at ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Get one provider application for admin review.
    public function findApplicationByUserId($userId)
    {
        $sql = "
            SELECT
                pp.*,
                u.name AS applicant_name,
                u.email AS applicant_email,
                u.phone AS applicant_phone,
                c.name AS category_name
            FROM provider_profiles pp
            INNER JOIN users u
                ON u.id = pp.user_id
            LEFT JOIN categories c
                ON c.id = pp.category_id
            WHERE pp.user_id = :user_id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
