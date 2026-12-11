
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


    // Generate and save a secure email verification token.
    public function createEmailVerificationToken($userId)
    {
        $token = bin2hex(random_bytes(32));

        // Store only the SHA-256 hash of the token.
        $hashedToken = hash('sha256', $token);

        $sql = "
            UPDATE users
            SET email_verification_token = :token,
                email_verification_expires_at =
                    DATE_ADD(NOW(), INTERVAL 24 HOUR)
            WHERE id = :user_id
              AND email_verified_at IS NULL
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':token' => $hashedToken,
            ':user_id' => $userId
        ]);

        if ($stmt->rowCount() < 1) {
            return false;
        }

        return $token;
    }


    // Verify an email using its original verification token.
    public function verifyEmailToken($token)
    {
        if (
            !is_string($token) ||
            !preg_match('/^[a-f0-9]{64}$/', $token)
        ) {
            return false;
        }

        $hashedToken = hash('sha256', $token);

        $sql = "
            UPDATE users
            SET email_verified_at = NOW(),
                email_verification_token = NULL,
                email_verification_expires_at = NULL,
                updated_at = NOW()
            WHERE email_verification_token = :token
              AND email_verification_expires_at > NOW()
              AND email_verified_at IS NULL
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':token' => $hashedToken
        ]);

        return $stmt->rowCount() === 1;
    }


    // Check whether a user's email address is verified.
    public function isEmailVerified($userId)
    {
        $sql = "
            SELECT email_verified_at
            FROM users
            WHERE id = :user_id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        $user = $stmt->fetch();

        return $user && $user['email_verified_at'] !== null;
    }


    // Generate a password reset token for a registered email.
    // Only the token hash is stored in the database.
    public function createPasswordResetToken($email)
    {
        $user = $this->findByEmail($email);

        if (!$user) {
            return false;
        }

        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);

        $sql = "
            UPDATE users
            SET password_reset_token = :token,
                password_reset_expires_at =
                    DATE_ADD(NOW(), INTERVAL 30 MINUTE)
            WHERE id = :user_id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':token' => $hashedToken,
            ':user_id' => $user['id']
        ]);

        if ($stmt->rowCount() !== 1) {
            return false;
        }

        return [
            'user' => $user,
            'token' => $token
        ];
    }


    // Check whether a password reset token is valid and not expired.
    public function isPasswordResetTokenValid($token)
    {
        if (
            !is_string($token) ||
            !preg_match('/^[a-f0-9]{64}$/', $token)
        ) {
            return false;
        }

        $hashedToken = hash('sha256', $token);

        $sql = "
            SELECT id
            FROM users
            WHERE password_reset_token = :token
              AND password_reset_expires_at > NOW()
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':token' => $hashedToken
        ]);

        return (bool) $stmt->fetch();
    }


    // Update the password and invalidate the reset token.
    // The token can only be used once.
    public function resetPasswordWithToken($token, $newPassword)
    {
        if (
            !is_string($token) ||
            !preg_match('/^[a-f0-9]{64}$/', $token)
        ) {
            return false;
        }

        $hashedToken = hash('sha256', $token);

        $hashedPassword = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $sql = "
            UPDATE users
            SET password = :password,
                password_reset_token = NULL,
                password_reset_expires_at = NULL,
                updated_at = NOW()
            WHERE password_reset_token = :token
              AND password_reset_expires_at > NOW()
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':password' => $hashedPassword,
            ':token' => $hashedToken
        ]);

        return $stmt->rowCount() === 1;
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
