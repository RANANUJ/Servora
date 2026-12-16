
<?php

/**
 * Handles administrator settings, account updates and profile photos.
 */
class AdminSettingsController extends AdminBaseController
{
    /**
     * Display admin settings.
     */
    public function settings()
    {
        $this->requireAdmin();

        $adminModel = new Admin();
        $userModel = new User();

        $adminAccount = $adminModel->getAdminAccount(
            (int) $_SESSION['user_id']
        );

        // Get the saved profile photo from the users table.
        $currentAdmin = $userModel->findById(
            (int) $_SESSION['user_id']
        );

        if ($adminAccount && $currentAdmin) {
            $adminAccount['profile_image'] =
                $currentAdmin['profile_image'] ?? null;
        }

        $this->adminPage(
            'admin.settings.index',
            'Admin Settings',
            'settings',
            [
                'adminAccount' => $adminAccount
            ]
        );
    }

    /**
     * Update administrator profile details.
     */
    public function updateAdminProfile()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(
                APP_URL . '/admin/settings?result=failed'
            );
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if (
            $name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $this->redirect(
                APP_URL . '/admin/settings?result=invalid'
            );
        }

        try {
            $ok = (new Admin())->updateAdminAccount(
                (int) $_SESSION['user_id'],
                $name,
                $email,
                $phone
            );

            if ($ok) {
                $_SESSION['user_name'] = $name;
            }

            $this->redirect(
                APP_URL . '/admin/settings?result=' .
                ($ok ? 'profile_saved' : 'failed')
            );

        } catch (PDOException $e) {
            $this->redirect(
                APP_URL . '/admin/settings?result=email_used'
            );
        }
    }

    /**
     * Update administrator password.
     */
    public function updateAdminPassword()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(
                APP_URL . '/admin/settings?result=failed'
            );
        }

        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($new) < 8 || $new !== $confirm) {
            $this->redirect(
                APP_URL . '/admin/settings?result=password_invalid'
            );
        }

        $ok = (new Admin())->changeAdminPassword(
            (int) $_SESSION['user_id'],
            $current,
            $new
        );

        $this->redirect(
            APP_URL . '/admin/settings?result=' .
            ($ok ? 'password_saved' : 'password_failed')
        );
    }

    /**
     * Safely delete an admin profile photo from the upload folder.
     */
    private function deleteAdminProfileImageFile($imagePath)
    {
        if (
            !is_string($imagePath) ||
            !preg_match(
                '/^uploads\/profiles\/[a-f0-9]{32}\.(jpg|png|webp)$/i',
                $imagePath
            )
        ) {
            return;
        }

        $uploadDirectory = realpath(
            PUBLIC_PATH . '/uploads/profiles'
        );

        $imageFile = realpath(
            PUBLIC_PATH . '/' . $imagePath
        );

        if (
            $uploadDirectory !== false &&
            $imageFile !== false &&
            dirname($imageFile) === $uploadDirectory &&
            is_file($imageFile)
        ) {
            @unlink($imageFile);
        }
    }

    /**
     * Upload or replace the administrator profile photo.
     */
    public function uploadAdminProfileImage()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->json([
                'success' => false,
                'message' => 'Invalid security token.'
            ], 403);
        }

        if (
            !isset($_FILES['profile_image']) ||
            $_FILES['profile_image']['error'] !== UPLOAD_ERR_OK
        ) {
            $this->json([
                'success' => false,
                'message' => 'Please select a valid image.'
            ], 422);
        }

        $image = $_FILES['profile_image'];

        if ($image['size'] > 2 * 1024 * 1024) {
            $this->json([
                'success' => false,
                'message' => 'Image size must not exceed 2 MB.'
            ], 422);
        }

        $imageInfo = getimagesize($image['tmp_name']);

        if ($imageInfo === false) {
            $this->json([
                'success' => false,
                'message' => 'The uploaded file is not a valid image.'
            ], 422);
        }

        $allowedTypes = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp'
        ];

        $imageType = $imageInfo[2];

        if (!isset($allowedTypes[$imageType])) {
            $this->json([
                'success' => false,
                'message' => 'Only JPG, PNG and WebP images are allowed.'
            ], 422);
        }

        $uploadDirectory = PUBLIC_PATH . '/uploads/profiles/';

        if (!is_dir($uploadDirectory)) {
            $this->json([
                'success' => false,
                'message' => 'Profile upload folder is unavailable.'
            ], 500);
        }

        $fileName = bin2hex(random_bytes(16))
            . '.'
            . $allowedTypes[$imageType];

        $destination = $uploadDirectory . $fileName;

        if (!move_uploaded_file($image['tmp_name'], $destination)) {
            $this->json([
                'success' => false,
                'message' => 'Unable to upload the profile photo.'
            ], 500);
        }

        $imagePath = 'uploads/profiles/' . $fileName;

        try {
            $userModel = new User();

            $admin = $userModel->findById(
                (int) $_SESSION['user_id']
            );

            if (!$admin || ($admin['role'] ?? '') !== 'admin') {
                @unlink($destination);

                $this->json([
                    'success' => false,
                    'message' => 'Administrator account not found.'
                ], 403);
            }

            $oldImagePath = $admin['profile_image'] ?? null;

            $saved = $userModel->updateProfileImage(
                (int) $_SESSION['user_id'],
                $imagePath
            );

            if (!$saved) {
                @unlink($destination);

                $this->json([
                    'success' => false,
                    'message' => 'Unable to save the profile photo.'
                ], 500);
            }

            // Delete the old image only after the new image is saved.
            $this->deleteAdminProfileImageFile($oldImagePath);

            $this->json([
                'success' => true,
                'message' => 'Profile photo updated successfully.',
                'image' => APP_URL . '/' . $imagePath
            ]);

        } catch (Throwable $e) {
            if (is_file($destination)) {
                @unlink($destination);
            }

            error_log(
                'Admin profile image upload error: ' . $e->getMessage()
            );

            $this->json([
                'success' => false,
                'message' => 'Unable to save the profile photo.'
            ], 500);
        }
    }

    /**
     * Delete the administrator profile photo.
     */
    public function deleteAdminProfileImage()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->json([
                'success' => false,
                'message' => 'Invalid security token.'
            ], 403);
        }

        try {
            $userModel = new User();

            $admin = $userModel->findById(
                (int) $_SESSION['user_id']
            );

            if (!$admin || ($admin['role'] ?? '') !== 'admin') {
                $this->json([
                    'success' => false,
                    'message' => 'Administrator account not found.'
                ], 403);
            }

            $oldImagePath = $admin['profile_image'] ?? null;

            $removed = $userModel->removeProfileImage(
                (int) $_SESSION['user_id']
            );

            if (!$removed) {
                $this->json([
                    'success' => false,
                    'message' => 'Unable to delete the profile photo.'
                ], 500);
            }

            $this->deleteAdminProfileImageFile($oldImagePath);

            $this->json([
                'success' => true,
                'message' => 'Profile photo deleted successfully.',
                'image' => null
            ]);

        } catch (Throwable $e) {
            error_log(
                'Admin profile image deletion error: ' . $e->getMessage()
            );

            $this->json([
                'success' => false,
                'message' => 'Unable to delete the profile photo.'
            ], 500);
        }
    }
}
