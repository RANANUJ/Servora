<?php

class AdminController extends Controller
{
    /**
     * Check whether the logged-in user is an admin.
     */
    private function requireAdmin()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
        }

        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            $this->redirect(APP_URL . '/dashboard');
        }
    }

    /**
     * Admin Dashboard Overview.
     */
    public function dashboard()
    {
        $this->requireAdmin();

        $adminModel = new Admin();

        $this->view('admin.dashboard', [
            'pageTitle' => 'Dashboard Overview',
            'activePage' => 'overview',
            'stats' => $adminModel->getDashboardStats(),
            'recentBookings' => $adminModel->getRecentBookings(5),
            'recentApplications' => $adminModel->getRecentApplications(5)
        ]);
    }

    /**
     * Display pending provider applications.
     */
    public function providerApplications()
    {
        $this->requireAdmin();

        $providerModel = new Provider();
        $applications = $providerModel->getPendingApplications();

        $this->view('admin.providers.index', [
            'pageTitle' => 'Provider Applications',
            'activePage' => 'applications',
            'applications' => $applications,
            'csrfToken' => Csrf::token()
        ]);
    }

    /**
     * Display one provider application.
     */
    public function providerApplicationDetails()
    {
        $this->requireAdmin();

        $userId = (int) ($_GET['user_id'] ?? 0);

        if ($userId <= 0) {
            $this->redirect(APP_URL . '/admin/provider-applications');
        }

        $providerModel = new Provider();
        $application = $providerModel->findApplicationByUserId($userId);

        if (!$application || ($application['application_status'] ?? '') !== 'pending') {
            $this->redirect(APP_URL . '/admin/provider-applications');
        }

        $this->view('admin.providers.details', [
            'pageTitle' => 'Review Provider Application',
            'activePage' => 'applications',
            'application' => $application,
            'csrfToken' => Csrf::token()
        ]);
    }

    /**
     * Approve a provider application.
     */
    public function approveProviderApplication()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/provider-applications?result=failed');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->redirect(APP_URL . '/admin/provider-applications?result=failed');
        }

        $approved = (new Provider())->approveApplication($userId);

        $this->redirect(
            APP_URL . '/admin/provider-applications?result=' .
            ($approved ? 'approved' : 'failed')
        );
    }

    /**
     * Reject a provider application.
     */
    public function rejectProviderApplication()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/provider-applications?result=failed');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $reason = trim($_POST['rejection_reason'] ?? '');

        if ($userId <= 0 || $reason === '') {
            $this->redirect(APP_URL . '/admin/provider-applications?result=missing');
        }

        $rejected = (new Provider())->rejectApplication($userId, $reason);

        $this->redirect(
            APP_URL . '/admin/provider-applications?result=' .
            ($rejected ? 'rejected' : 'failed')
        );
    }

    /**
     * Display User Management.
     */
    public function users()
    {
        $this->requireAdmin();

        $search = trim($_GET['search'] ?? '');
        $role = trim($_GET['role'] ?? '');
        $status = trim($_GET['status'] ?? '');

        // Ignore unsupported filter values.
        if (!in_array($role, ['', 'customer', 'provider', 'admin'], true)) {
            $role = '';
        }

        if (!in_array($status, ['', 'active', 'suspended'], true)) {
            $status = '';
        }

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 20;

        $adminModel = new Admin();
        $totalUsers = $adminModel->countUsers($search, $role, $status);
        $totalPages = max(1, (int) ceil($totalUsers / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $users = $adminModel->getUsers(
            $search,
            $role,
            $status,
            $perPage,
            ($page - 1) * $perPage
        );

        $this->view('admin.users.index', [
            'pageTitle' => 'User Management',
            'activePage' => 'users',
            'users' => $users,
            'search' => $search,
            'roleFilter' => $role,
            'statusFilter' => $status,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalUsers' => $totalUsers,
            'csrfToken' => Csrf::token()
        ]);
    }

    /**
     * Activate or suspend a user account.
     */
    public function updateUserStatus()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/users?result=failed');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $status = trim($_POST['status'] ?? '');

        if ($userId <= 0 || !in_array($status, ['active', 'suspended'], true)) {
            $this->redirect(APP_URL . '/admin/users?result=failed');
        }

        $updated = (new Admin())->updateUserStatus(
            $userId,
            $status,
            (int) $_SESSION['user_id']
        );

        $result = $updated ? 'updated' : 'failed';

        $this->redirect(APP_URL . '/admin/users?result=' . $result);
    }


    private function adminPage($view, $title, $active, $data = [])
    {
        $this->requireAdmin();
        $data['pageTitle'] = $title;
        $data['activePage'] = $active;
        $data['csrfToken'] = Csrf::token();
        $this->view($view, $data);
    }

    public function providers()
    {
        $this->requireAdmin();
        $model = new Admin();
        $this->adminPage('admin.providers.manage', 'Provider Management', 'providers', [
            'providers' => $model->getManagedProviders(trim($_GET['search'] ?? ''), trim($_GET['status'] ?? '')),
            'search' => trim($_GET['search'] ?? ''), 'statusFilter' => trim($_GET['status'] ?? '')
        ]);
    }

    public function updateProviderStatus()
    {
        $this->requireAdmin();
        if (!Csrf::verify($_POST['csrf_token'] ?? ''))
             $this->redirect(APP_URL.'/admin/providers?result=failed');

        $ok=(new Admin())->updateProviderStatus((int)($_POST['provider_id']??0),
         trim($_POST['status']??''));
        $this->redirect(APP_URL.'/admin/providers?result='.($ok?'updated':'failed'));
    }

    public function categories()
    {
        $this->requireAdmin(); $model=new Admin();
        $this->adminPage('admin.categories.index','Category Management','categories',
        [
            'categories'=>$model->getAdminCategories(trim($_GET['search']??'')),
            'parentCategories'=>$model->getCategoryOptions(), 'search'=>trim($_GET['search']??'')
        ]);
    }

    public function saveCategory()
    {
        $this->requireAdmin();
        if(!Csrf::verify($_POST['csrf_token']??'')) $this->redirect(APP_URL.'/admin/categories?result=failed');
        $ok=(new Admin())->saveCategory((int)($_POST['category_id']??0)
    ,(int)($_POST['parent_id']??0),trim($_POST['name']??''),
    trim($_POST['description']??''),
    (int)($_POST['sort_order']??0),
    trim($_POST['status']??'active'));
        $this->redirect(APP_URL.'/admin/categories?result='.($ok?'saved':'failed'));
    }

    public function updateCategoryStatus()
    {
        $this->requireAdmin();
        if(!Csrf::verify($_POST['csrf_token']??'')) $this->redirect(APP_URL.'/admin/categories?result=failed');
        $ok=(new Admin())->toggleCategoryStatus((int)($_POST['category_id']??0),trim($_POST['status']??''));
        $this->redirect(APP_URL.'/admin/categories?result='.($ok?'updated':'failed'));
    }

    public function services()
    {
        $this->requireAdmin(); $model=new Admin();
        $this->adminPage('admin.services.index','Service Management','services',[
            'services'=>$model->getAdminServices(trim($_GET['search']??''),trim($_GET['status']??'')),
            'search'=>trim($_GET['search']??''),'statusFilter'=>trim($_GET['status']??'')
        ]);
    }

    public function updateServiceStatus()
    {
        $this->requireAdmin();
        if(!Csrf::verify($_POST['csrf_token']??'')) $this->redirect(APP_URL.'/admin/services?result=failed');
        $ok=(new Admin())->updateServiceStatus((int)($_POST['service_id']??0),trim($_POST['status']??''));
        $this->redirect(APP_URL.'/admin/services?result='.($ok?'updated':'failed'));
    }

    public function bookings()
    {
        $this->requireAdmin(); $model=new Admin();
        $this->adminPage('admin.bookings.index','Booking Management','bookings',[
            'bookings'=>$model->getAdminBookings(trim($_GET['search']??''),trim($_GET['status']??'')),
            'search'=>trim($_GET['search']??''),'statusFilter'=>trim($_GET['status']??'')
        ]);
    }

    public function updateBookingStatus()
    {
        $this->requireAdmin();
        if(!Csrf::verify($_POST['csrf_token']??'')) $this->redirect(APP_URL.'/admin/bookings?result=failed');
        $ok=(new Admin())->updateBookingStatus((int)($_POST['booking_id']??0),trim($_POST['status']??''));
        $this->redirect(APP_URL.'/admin/bookings?result='.($ok?'updated':'failed'));
    }

    public function reviews()
    {
        $this->requireAdmin(); $model=new Admin();
        $this->adminPage('admin.reviews.index','Review Management','reviews',[
            'reviews'=>$model->getAdminReviews(trim($_GET['status']??'')),'statusFilter'=>trim($_GET['status']??'')
        ]);
    }

    public function updateReviewStatus()
    {
        $this->requireAdmin();
        if(!Csrf::verify($_POST['csrf_token']??'')) $this->redirect(APP_URL.'/admin/reviews?result=failed');
        $ok=(new Admin())->updateReviewStatus((int)($_POST['review_id']??0),trim($_POST['status']??''));
        $this->redirect(APP_URL.'/admin/reviews?result='.($ok?'updated':'failed'));
    }

    public function messages()
    {
        $this->requireAdmin(); $model=new Admin();
        $this->adminPage('admin.messages.index','Contact Messages','messages',[
            'messages'=>$model->getAdminMessages(trim($_GET['search']??''),trim($_GET['status']??'')),
            'search'=>trim($_GET['search']??''),'statusFilter'=>trim($_GET['status']??'')
        ]);
    }

    public function updateMessageStatus()
    {
        $this->requireAdmin();
        if(!Csrf::verify($_POST['csrf_token']??'')) $this->redirect(APP_URL.'/admin/messages?result=failed');
        $ok=(new Admin())->updateMessageStatus((int)($_POST['message_id']??0),trim($_POST['status']??''));
        $this->redirect(APP_URL.'/admin/messages?result='.($ok?'updated':'failed'));
    }

    public function reports()
    {
        $this->requireAdmin(); $this->adminPage('admin.reports.index','Reports & Analytics','reports',['reports'=>(new Admin())->getAdminReports()]);
    }




/**
 * Return recent notifications for the admin notification popup.
 */

public function notificationFeed()
{
    if (
        empty($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'admin'
    ) {
        return $this->json([
            'success' => false,
            'message' => 'Unauthorized access.'
        ]);
    }

    $notificationModel = new Notification();
    $adminId = (int) $_SESSION['user_id'];

    return $this->json([
        'success' => true,
        'notifications' => $notificationModel->getRecentAdminNotifications($adminId, 10),
        'unread_count' => $notificationModel->countUnreadAdminNotifications($adminId)
    ]);
}

/**
 * Mark one admin notification as read.
 */

public function notificationMarkReadAjax()
{
    if (
        empty($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'admin'
    ) {
        return $this->json([
            'success' => false,
            'message' => 'Unauthorized access.'
        ]);
    }

     if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
        return $this->json([
            'success' => false,
            'message' => 'Invalid security token.'
        ]);
    }

    $notificationId = (int) ($_POST['notification_id'] ?? 0);
    $adminId = (int) $_SESSION['user_id'];

    if ($notificationId <= 0) {
        return $this->json([
            'success' => false,
            'message' => 'Invalid notification.'
        ]);
    }

    $notificationModel = new Notification();

    $notification = $notificationModel->findAdminNotificationForUser(
        $notificationId,
        $adminId
    );

    if (!$notification) {
        return $this->json([
            'success' => false,
            'message' => 'Notification not found.'
        ]);
    }

    $notificationModel->markAsRead($notificationId, $adminId);

    return $this->json([
        'success' => true,
        'unread_count' => $notificationModel->countUnreadAdminNotifications($adminId)
    ]);
}


/**
 * Delete one admin notification.
 */

public function notificationDeleteAjax()
{
    if (
        empty($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'admin'
    ) {
        return $this->json([
            'success' => false,
            'message' => 'Unauthorized access.'
        ]);
    }

    if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
        return $this->json([
            'success' => false,
            'message' => 'Invalid security token.'
        ]);
    }

    $notificationId = (int) ($_POST['notification_id'] ?? 0);
    $adminId = (int) $_SESSION['user_id'];

    if ($notificationId <= 0) {
        return $this->json([
            'success' => false,
            'message' => 'Invalid notification.'
        ]);
    }

    $notificationModel = new Notification();

    $notification = $notificationModel->findAdminNotificationForUser(
        $notificationId,
        $adminId
    );

    if (!$notification) {
        return $this->json([
            'success' => false,
            'message' => 'Notification not found.'
        ]);
    }

    $deleted = $notificationModel->deleteForUser(
        $notificationId,
        $adminId
    );

    if (!$deleted) {
        return $this->json([
            'success' => false,
            'message' => 'Unable to delete notification.'
        ], 500);
    }

    return $this->json([
        'success' => true,
        'unread_count' => $notificationModel->countUnreadAdminNotifications($adminId)
    ]);
}


public function notifications()
{
    $this->requireAdmin();

    $adminId = (int) $_SESSION['user_id'];
    $notificationModel = new Notification();

    $this->adminPage(
        'admin.notifications.index',
        'Notifications',
        'notifications',
        [
            'notifications' => $notificationModel->getRecentAdminNotifications($adminId, 50)
        ]
    );
}

/**
 * Display Admin Settings.
 */

/**
 * Display Admin Settings.
 */

    /**
     * Display Admin Settings.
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


    public function updateAdminProfile()
    {
        $this->requireAdmin();
        if(!Csrf::verify($_POST['csrf_token']??'')) $this->redirect(APP_URL.'/admin/settings?result=failed');
        $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??'');
        if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) $this->redirect(APP_URL.'/admin/settings?result=invalid');
        try {
            $ok=(new Admin())->updateAdminAccount((int)$_SESSION['user_id'],$name,$email,$phone);
            if($ok) $_SESSION['user_name']=$name;
            $this->redirect(APP_URL.'/admin/settings?result='.($ok?'profile_saved':'failed'));
        } catch(PDOException $e) {
            $this->redirect(APP_URL.'/admin/settings?result=email_used');
        }
    }

    public function updateAdminPassword()
    {
        $this->requireAdmin();
        if(!Csrf::verify($_POST['csrf_token']??'')) $this->redirect(APP_URL.'/admin/settings?result=failed');
        $current=$_POST['current_password']??''; $new=$_POST['new_password']??''; $confirm=$_POST['confirm_password']??'';
        if(strlen($new)<8 || $new!==$confirm) $this->redirect(APP_URL.'/admin/settings?result=password_invalid');
        $ok=(new Admin())->changeAdminPassword((int)$_SESSION['user_id'],$current,$new);
        $this->redirect(APP_URL.'/admin/settings?result='.($ok?'password_saved':'password_failed'));
    }



    /**
     * Safely delete an admin profile photo from the profile upload folder.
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
