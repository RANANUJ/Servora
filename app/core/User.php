
<?php

class User extends Model
{
    // Find a user using their email address.
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users
                WHERE email = :email
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch();
    }


    // Find a user using their ID.
    public function findById($id)
    {
        $sql = "SELECT * FROM users
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch();
    }


    // Create a new user account.
    public function create(
        $name,
        $email,
        $phone,
        $password,
        $role = 'customer'
    ) {
        // Public registration may create only customer or provider accounts.
        if (!in_array($role, ['customer', 'provider'], true)) {
            throw new InvalidArgumentException(
                'Invalid account type selected.'
            );
        }

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "
            INSERT INTO users (
                name,
                email,
                phone,
                password,
                role,
                status,
                created_at,
                updated_at
            )
            VALUES (
                :name,
                :email,
                :phone,
                :password,
                :role,
                'active',
                NOW(),
                NOW()
            )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':password' => $hashedPassword,
            ':role' => $role
        ]);

        return (int) $this->db->lastInsertId();
    }


    // Check whether another user already uses this email.
    public function emailExistsForOtherUser($email, $userId)
    {
        $sql = "SELECT id FROM users
                WHERE email = :email
                AND id != :user_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':email' => $email,
            ':user_id' => $userId
        ]);

        return (bool) $stmt->fetch();
    }


    // Check whether another user already uses this phone number.
    public function phoneExistsForOtherUser($phone, $userId)
    {
        $sql = "SELECT id FROM users
                WHERE phone = :phone
                AND id != :user_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':phone' => $phone,
            ':user_id' => $userId
        ]);

        return (bool) $stmt->fetch();
    }


    // Update customer profile information.
    public function updateProfile($userId, $name, $email, $phone)
    {
        $sql = "UPDATE users
                SET name = :name,
                    email = :email,
                    phone = :phone
                WHERE id = :user_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':user_id' => $userId
        ]);
    }


    // Save the customer's default service address for future bookings.
    public function updateServiceAddress($userId, $address, $city, $pincode)
    {
        $sql = "UPDATE users
                SET service_address = :service_address,
                    service_city = :service_city,
                    service_pincode = :service_pincode
                WHERE id = :user_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':service_address' => $address,
            ':service_city' => $city,
            ':service_pincode' => $pincode,
            ':user_id' => $userId
        ]);
    }


    // Save the uploaded profile photo path.
    public function updateProfileImage($userId, $imagePath)
    {
        $sql = "UPDATE users
                SET profile_image = :profile_image
                WHERE id = :user_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':profile_image' => $imagePath,
            ':user_id' => $userId
        ]);
    }


    // Clear the saved profile photo path.
    // Returns true when the database query executes successfully,
    // even if the profile image was already empty.
    public function clearProfileImage($userId)
    {
        $sql = "UPDATE users
                SET profile_image = NULL
                WHERE id = :user_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId
        ]);
    }


    // Keep the previous method name working for existing code.
    public function removeProfileImage($userId)
    {
        return $this->clearProfileImage($userId);
    }


    // Save a newly hashed password for an existing user.
    public function updatePassword($userId, $newPassword)
    {
        $sql = "UPDATE users
                SET password = :password,
                    updated_at = NOW()
                WHERE id = :user_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':password' => password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            ),
            ':user_id' => $userId
        ]);
    }
}
