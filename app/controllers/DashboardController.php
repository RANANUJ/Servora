
<?php

class DashboardController extends Controller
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
     * Safely delete a profile image stored in the profile upload folder.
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
     * Display the customer dashboard.
     */
    public function index()
    {
        $user = $this->getActiveCustomer();

        $bookingModel = new Booking();
        $reviewModel = new Review();
        $notificationModel = new Notification();

        $bookings = $bookingModel->getBookingsByCustomer($user['id']);

        // Retrieve customer reviews for the dashboard overview.
        $reviews = $reviewModel->getByCustomerId($user['id']);

        $notifications = $notificationModel->getRecentByUserId(
            $user['id'],
            4
        );

        $unreadNotifications = $notificationModel->countUnreadByUserId(
            $user['id']
        );

        $totalBookings = count($bookings);
        $pendingBookings = 0;
        $completedBookings = 0;

        foreach ($bookings as $booking) {
            if ($booking['status'] === 'pending') {
                $pendingBookings++;
            }

            if ($booking['status'] === 'completed') {
                $completedBookings++;
            }
        }

        $this->view('dashboard.index', [
            'user' => $user,
            'bookings' => $bookings,
            'reviews' => $reviews,
            'notifications' => $notifications,
            'unreadNotifications' => $unreadNotifications,
            'totalBookings' => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'completedBookings' => $completedBookings,
            'totalReviews' => count($reviews)
        ]);
    }

    /**
     * Display customer bookings with database pagination.
     */
    public function myBookings()
    {
        $user = $this->getActiveCustomer();

        $bookingModel = new Booking();
        $notificationModel = new Notification();

        $perPage = 10;

        $totalBookings = $bookingModel->countBookingsByCustomer(
            $user['id']
        );

        $totalPages = max(
            1,
            (int) ceil($totalBookings / $perPage)
        );

        $requestedPage = filter_var(
            $_GET['page'] ?? 1,
            FILTER_VALIDATE_INT
        );

        $currentPage = max(
            1,
            min($totalPages, (int) ($requestedPage ?: 1))
        );

        $offset = ($currentPage - 1) * $perPage;

        $bookings = $bookingModel->getBookingsByCustomerPaginated(
            $user['id'],
            $perPage,
            $offset
        );

        $this->view('dashboard.my-bookings', [
            'user' => $user,
            'bookings' => $bookings,
            'totalBookings' => $totalBookings,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'unreadNotifications' => $notificationModel->countUnreadByUserId(
                $user['id']
            )
        ]);
    }

    /**
     * Return recent notifications for the dashboard header popup.
     */
    public function notificationFeed()
    {
        if (empty($_SESSION['user_id'])) {
            $this->json([
                'success' => false,
                'message' => 'Please log in to continue.'
            ], 401);
        }

        $user = $this->getActiveCustomer();

        $notificationModel = new Notification();

        $notifications = $notificationModel->getRecentByUserId(
            $user['id'],
            10
        );

        $unreadNotifications = $notificationModel->countUnreadByUserId(
            $user['id']
        );

        $this->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadNotifications
        ]);
    }

    /**
     * Display customer notifications.
     */
    public function notifications()
    {
        $user = $this->getActiveCustomer();

        $notificationModel = new Notification();
        $bookingModel = new Booking();

        $notifications = $notificationModel->getByUserId($user['id']);

        $totalBookings = $bookingModel->countBookingsByCustomer(
            $user['id']
        );

        $unreadNotifications = $notificationModel->countUnreadByUserId(
            $user['id']
        );

        $this->view('dashboard.notifications', [
            'user' => $user,
            'notifications' => $notifications,
            'totalBookings' => $totalBookings,
            'unreadNotifications' => $unreadNotifications
        ]);
    }

    /**
     * Mark one notification as read.
     */
    public function markNotificationRead()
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

        $notificationId = filter_var(
            $_POST['notification_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$notificationId || $notificationId <= 0) {
            $this->json([
                'success' => false,
                'message' => 'Invalid notification.'
            ], 422);
        }

        $notificationModel = new Notification();

        $updated = $notificationModel->markAsRead(
            $notificationId,
            $_SESSION['user_id']
        );

        $this->json([
            'success' => true,
            'message' => $updated
                ? 'Notification marked as read.'
                : 'Notification was already read or does not exist.'
        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllNotificationsRead()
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

        $notificationModel = new Notification();

        $notificationModel->markAllAsRead($_SESSION['user_id']);

        $this->json([
            'success' => true,
            'message' => 'All notifications marked as read.'
        ]);
    }

    /**
     * Delete one notification owned by the signed-in customer.
     */
    public function deleteNotification()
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

        $notificationId = filter_var(
            $_POST['notification_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$notificationId || $notificationId < 1) {
            $this->json([
                'success' => false,
                'message' => 'Invalid notification.'
            ], 422);
        }

        $deleted = (new Notification())->deleteForUser(
            $notificationId,
            $_SESSION['user_id']
        );

        $this->json([
            'success' => $deleted,
            'message' => $deleted
                ? 'Notification deleted.'
                : 'Notification was not found.'
        ], $deleted ? 200 : 404);
    }

    /**
     * Delete all notifications owned by the signed-in customer.
     */
    public function deleteAllNotifications()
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

        (new Notification())->deleteAllForUser($_SESSION['user_id']);

        $this->json([
            'success' => true,
            'message' => 'All notifications have been deleted.'
        ]);
    }

    /**
     * Display customer reviews with database pagination.
     */
    public function myReviews()
    {
        $user = $this->getActiveCustomer();

        $reviewModel = new Review();
        $bookingModel = new Booking();
        $notificationModel = new Notification();

        $perPage = 10;

        $totalReviews = $reviewModel->countByCustomerId(
            $user['id']
        );

        $totalPages = max(
            1,
            (int) ceil($totalReviews / $perPage)
        );

        $requestedPage = filter_var(
            $_GET['page'] ?? 1,
            FILTER_VALIDATE_INT
        );

        $currentPage = max(
            1,
            min($totalPages, (int) ($requestedPage ?: 1))
        );

        $offset = ($currentPage - 1) * $perPage;

        // Use the method name that exists in the loaded Review model.
        $reviews = $reviewModel->getPaginatedByCustomerId(
            $user['id'],
            $perPage,
            $offset
        );

        $this->view('dashboard.my-reviews', [
            'user' => $user,
            'reviews' => $reviews,
            'totalReviews' => $totalReviews,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalBookings' => $bookingModel->countBookingsByCustomer(
                $user['id']
            ),
            'unreadNotifications' => $notificationModel->countUnreadByUserId(
                $user['id']
            )
        ]);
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
     * Display account security and settings.
     */
    public function accountSettings()
    {
        $user = $this->getActiveCustomer();

        $notificationModel = new Notification();
        $bookingModel = new Booking();

        $this->view('dashboard.account-settings', [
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
     * Change the customer's password after verifying the current password.
     */
    public function updatePassword()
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

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if (
            $currentPassword === '' ||
            $newPassword === '' ||
            $confirmPassword === ''
        ) {
            $this->json([
                'success' => false,
                'message' => 'Please complete all password fields.'
            ], 422);
        }

        if (strlen($newPassword) < 8 || strlen($newPassword) > 64) {
            $this->json([
                'success' => false,
                'message' => 'Your new password must be between 8 and 64 characters.'
            ], 422);
        }

        if (
            !preg_match('/[a-z]/', $newPassword) ||
            !preg_match('/[A-Z]/', $newPassword) ||
            !preg_match('/[0-9]/', $newPassword)
        ) {
            $this->json([
                'success' => false,
                'message' => 'Use at least one uppercase letter, one lowercase letter and one number.'
            ], 422);
        }

        if ($newPassword !== $confirmPassword) {
            $this->json([
                'success' => false,
                'message' => 'The new password and confirmation do not match.'
            ], 422);
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || !password_verify($currentPassword, $user['password'])) {
            $this->json([
                'success' => false,
                'message' => 'Your current password is incorrect.'
            ], 422);
        }

        if (password_verify($newPassword, $user['password'])) {
            $this->json([
                'success' => false,
                'message' => 'Choose a password different from your current password.'
            ], 422);
        }

        try {
            $userModel->updatePassword(
                $_SESSION['user_id'],
                $newPassword
            );

            $this->json([
                'success' => true,
                'message' => 'Your password has been changed successfully.'
            ]);
        } catch (Throwable $exception) {
            error_log('Password update error: ' . $exception->getMessage());

            $this->json([
                'success' => false,
                'message' => 'Unable to update your password right now. Please try again.'
            ], 500);
        }
    }

    /**
     * Display the customer help and support page.
     */
    public function helpSupport()
    {
        $user = $this->getActiveCustomer();

        $notificationModel = new Notification();
        $bookingModel = new Booking();

        $this->view('dashboard.help-support', [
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
