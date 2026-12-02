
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
     * Display the customer dashboard.
     */
    public function index()
    {
        $user = $this->getActiveCustomer();

        $bookingModel = new Booking();
        $reviewModel = new Review();
        $notificationModel = new Notification();

        $bookings = $bookingModel->getBookingsByCustomer($user['id']);
        $reviews = $reviewModel->getByCustomerId($user['id']);

        $notifications = $notificationModel->getRecentByUserId(
            $user['id'],
            5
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
     * Display all customer bookings.
     */
    public function myBookings()
    {
        $user = $this->getActiveCustomer();

        $bookingModel = new Booking();

        $bookings = $bookingModel->getBookingsByCustomer($user['id']);

        $this->view('dashboard.my-bookings', [
            'user' => $user,
            'bookings' => $bookings
        ]);
    }

    /**
     * Display customer notifications.
     */
    public function notifications()
    {
        $user = $this->getActiveCustomer();

        $notificationModel = new Notification();

        $notifications = $notificationModel->getByUserId($user['id']);

        $unreadNotifications = $notificationModel->countUnreadByUserId(
            $user['id']
        );

        $this->view('dashboard.notifications', [
            'user' => $user,
            'notifications' => $notifications,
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
     * Display reviews submitted by the customer.
     */
    public function myReviews()
    {
        $user = $this->getActiveCustomer();

        $reviewModel = new Review();

        $reviews = $reviewModel->getByCustomerId($user['id']);

        $this->view('dashboard.my-reviews', [
            'user' => $user,
            'reviews' => $reviews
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

            $_SESSION['user_name'] = $name;

            $this->json([
                'success' => true,
                'message' => 'Your profile has been updated successfully.',
                'user' => [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone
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

            $userModel->updateProfileImage(
                $_SESSION['user_id'],
                $imagePath
            );

            $this->json([
                'success' => true,
                'message' => 'Profile photo updated successfully.',
                'image' => APP_URL . '/' . $imagePath
            ]);
        } catch (PDOException $e) {
            if (is_file($destination)) {
                unlink($destination);
            }

            error_log($e->getMessage());

            $this->json([
                'success' => false,
                'message' => 'Unable to save your profile photo.'
            ], 500);
        }
    }
}
