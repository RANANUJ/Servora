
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

}
