<?php
class CustomerProfileController extends Controller
{
    /**
     * Check whether the logged-in user can access customer pages.
     */
    private function getActiveCustomer()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            exit;
        }
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);
        if (!$user) {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            exit;
        }
        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            exit;
        }
        if ($user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            exit;
        }
        $_SESSION['user_name'] = $user['name'];
        return $user;
    }
    /**
     * Safely delete a generated profile image.
     */
    private function deleteStoredProfileImageFile($imagePath)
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
        $uploadDirectory = realpath(PUBLIC_PATH . '/uploads/profiles');
        $imageFile = realpath(PUBLIC_PATH . '/' . $imagePath);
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
     * Display the customer's personal profile.
     */
    public function profile()
    {
        $user = $this->getActiveCustomer();
        $notificationModel = new Notification();
        $bookingModel = new Booking();
        $this->view('dashboard.profile', [
            'user' => $user,
            'totalBookings' => $bookingModel->countBookingsByCustomer(
                $user['id']
            ),
            'unreadNotifications' => $notificationModel->countUnreadByUserId(
                $user['id']
            )
        ]);
    }
    /**
     * Update customer profile information.
     */
    public function updateProfile()
    {
        if (empty($_SESSION['user_id'])) {
            $this->json([
                'success' => false,
                'message' => 'Please log in to continue.'
            ], 401);
        }
        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->json([
                'success' => false,
                'message' => 'Invalid security token.'
            ], 403);
        }
        $userId = $_SESSION['user_id'];
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $serviceAddress = trim($_POST['service_address'] ?? '');
        $serviceCity = trim($_POST['service_city'] ?? '');
        $servicePincode = trim($_POST['service_pincode'] ?? '');
        if ($name === '') {
            $this->json([
                'success' => false,
                'message' => 'Please enter your full name.'
            ], 422);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json([
                'success' => false,
                'message' => 'Please enter a valid email address.'
            ], 422);
        }
        if ($phone === '') {
            $phone = null;
        } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
            $this->json([
                'success' => false,
                'message' => 'Please enter a valid phone number.'
            ], 422);
        }
        if (strlen($serviceAddress) > 5000) {
            $this->json([
                'success' => false,
                'message' => 'Service address is too long.'
            ], 422);
        }
        if ($serviceCity !== '' && strlen($serviceCity) > 100) {
            $this->json([
                'success' => false,
                'message' => 'City cannot exceed 100 characters.'
            ], 422);
        }
        if (
            $servicePincode !== '' &&
            !preg_match('/^[0-9]{4,10}$/', $servicePincode)
        ) {
            $this->json([
                'success' => false,
                'message' => 'Enter a valid service pincode.'
            ], 422);
        }
        if (
            ($serviceAddress === '') !== ($serviceCity === '') ||
            ($serviceAddress === '') !== ($servicePincode === '')
        ) {
            $this->json([
                'success' => false,
                'message' => 'Enter the address, city and pincode together, or leave all three blank.'
            ], 422);
        }
        $userModel = new User();
        if ($userModel->emailExistsForOtherUser($email, $userId)) {
            $this->json([
                'success' => false,
                'message' => 'This email address is already being used.'
            ], 409);
        }
        if (
            $phone !== null &&
            $userModel->phoneExistsForOtherUser($phone, $userId)
        ) {
            $this->json([
                'success' => false,
                'message' => 'This phone number is already being used.'
            ], 409);
        }
        try {
            $userModel->updateProfile(
                $userId,
                $name,
                $email,
                $phone
            );
            $userModel->updateServiceAddress(
                $userId,
                $serviceAddress !== '' ? $serviceAddress : null,
                $serviceCity !== '' ? $serviceCity : null,
                $servicePincode !== '' ? $servicePincode : null
            );
            $_SESSION['user_name'] = $name;
            $this->json([
                'success' => true,
                'message' => 'Your profile has been updated successfully.',
                'user' => [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'service_address' => $serviceAddress,
                    'service_city' => $serviceCity,
                    'service_pincode' => $servicePincode
                ]
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->json([
                'success' => false,
                'message' => 'Unable to update your profile. Please try again.'
            ], 500);
        }
    }
    /**
     * Upload or change customer profile photo.
     */
    public function uploadProfileImage()
    {
        if (empty($_SESSION['user_id'])) {
            $this->json([
                'success' => false,
                'message' => 'Please log in to continue.'
            ], 401);
        }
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
        $extension = $allowedTypes[$imageType];
        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
        $uploadDirectory = PUBLIC_PATH . '/uploads/profiles/';
        if (!is_dir($uploadDirectory)) {
            $this->json([
                'success' => false,
                'message' => 'Profile upload folder is unavailable.'
            ], 500);
        }
        $destination = $uploadDirectory . $fileName;
        if (!move_uploaded_file($image['tmp_name'], $destination)) {
            $this->json([
                'success' => false,
                'message' => 'Unable to upload your image. Please try again.'
            ], 500);
        }
        $imagePath = 'uploads/profiles/' . $fileName;
        try {
            $userModel = new User();
            $currentUser = $userModel->findById($_SESSION['user_id']);
            $oldImagePath = $currentUser['profile_image'] ?? null;
            $saved = $userModel->updateProfileImage(
                $_SESSION['user_id'],
                $imagePath
            );
            if (!$saved) {
                if (is_file($destination)) {
                    @unlink($destination);
                }
                $this->json([
                    'success' => false,
                    'message' => 'Unable to save your profile photo.'
                ], 500);
            }
            // Remove the previous photo only after the new path is saved.
            $this->deleteStoredProfileImageFile($oldImagePath);
            $this->json([
                'success' => true,
                'message' => 'Profile photo updated successfully.',
                'image' => APP_URL . '/' . $imagePath
            ]);
        } catch (Throwable $e) {
            if (is_file($destination)) {
                @unlink($destination);
            }
            error_log('Profile image upload error: ' . $e->getMessage());
            $this->json([
                'success' => false,
                'message' => 'Unable to save your profile photo.'
            ], 500);
        }
    }
    /**
     * Delete the signed-in customer's profile photo.
     */
    public function deleteProfileImage()
    {
        if (empty($_SESSION['user_id'])) {
            $this->json([
                'success' => false,
                'message' => 'Please log in to continue.'
            ], 401);
        }
        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->json([
                'success' => false,
                'message' => 'Invalid security token.'
            ], 403);
        }
        $user = $this->getActiveCustomer();
        $userModel = new User();
        $oldImagePath = $user['profile_image'] ?? null;
        try {
            // Clear the database path first.
            $removed = $userModel->removeProfileImage($user['id']);
            if (!$removed) {
                $this->json([
                    'success' => false,
                    'message' => 'Unable to remove your profile photo. Please try again.'
                ], 500);
            }
            // Remove only the user's generated profile image file.
            $this->deleteStoredProfileImageFile($oldImagePath);
            $this->json([
                'success' => true,
                'message' => 'Your profile photo has been removed.',
                'image' => null
            ]);
        } catch (Throwable $e) {
            error_log('Profile photo deletion error: ' . $e->getMessage());
            $this->json([
                'success' => false,
                'message' => 'Unable to remove your profile photo. Please try again.'
            ], 500);
        }
    }
}
