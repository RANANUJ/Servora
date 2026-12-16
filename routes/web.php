<?php

/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE ROUTES
|--------------------------------------------------------------------------
*/

// Homepage
$router->get('/', function () {
    $controller = new HomeController();
    $controller->index();
});



/*
|--------------------------------------------------------------------------
| PUBLIC INFORMATION PAGES
|--------------------------------------------------------------------------
*/

// How It Works
$router->get('/how-it-works', function () {
    (new PageController())->howItWorks();
});

// About Servora
$router->get('/about', function () {
    (new PageController())->about();
});

// Contact Servora
$router->get('/contact', function () {
    (new PageController())->contact();
});



// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

// Login page
$router->get('/login', function () {
    $controller = new AuthController();
    $controller->login();
});

// Registration page
$router->get('/register', function () {
    $controller = new AuthController();
    $controller->register();
});

// Handle registration
$router->post('/register', function () {
    $controller = new RegistrationController();
    $controller->registerSubmit();
});

// Handle login
$router->post('/login', function () {
    $controller = new AuthController();
    $controller->loginSubmit();
});

// Password recovery
$router->get('/forgot-password', function () {
    $controller = new PasswordController();
    $controller->forgotPassword();
});

$router->post('/forgot-password', function () {
    $controller = new PasswordController();
    $controller->forgotPasswordSubmit();
});

$router->get('/reset-password', function () {
    $controller = new PasswordController();
    $controller->resetPassword();
});

$router->post('/reset-password', function () {
    $controller = new PasswordController();
    $controller->resetPasswordSubmit();
});

// Verify customer or provider email address
$router->get('/email/verify', function () {
    $controller = new EmailVerificationController();
    $controller->verifyEmail();
});


// Browse services
$router->get('/services', function () {
    $controller = new ServiceController();
    $controller->index();
});


// Service details
$router->get('/service/details', function () {
    $controller = new ServiceController();
    $controller->details();
});


// Browse service providers
$router->get('/providers', function () {
    $controller = new ProviderController();
    $controller->index();
});


// Contact form submission
$router->post('/contact/store', function () {
    (new ContactController())->store();
});








/*
|--------------------------------------------------------------------------
| GOOGLE GMAIL API AUTHORIZATION
|--------------------------------------------------------------------------
*/

// Start Google Gmail authorization.
$router->get('/google/oauth/connect', function () {
    (new GoogleOAuthController())->connect();
});

// Google OAuth callback.
$router->get('/google/oauth/callback', function () {
    (new GoogleOAuthController())->callback();
});

// Gmail connection success page.
$router->get('/google/oauth/success', function () {
    (new GoogleOAuthController())->success();
});



/*
|--------------------------------------------------------------------------
| CUSTOMER DASHBOARD ROUTES
|--------------------------------------------------------------------------
*/

// Customer dashboard
$router->get('/dashboard', function () {
    (new DashboardController())->index();
});

// Customer bookings
$router->get('/dashboard/bookings', function () {
    (new DashboardController())->myBookings();
});

// Customer reviews
$router->get('/dashboard/my-reviews', function () {
    (new DashboardController())->myReviews();
});

// Customer notifications
$router->get('/dashboard/notifications', function () {
    (new CustomerNotificationController())->notifications();
});

// Customer notification popup feed
$router->get('/dashboard/notifications/feed', function () {
    (new CustomerNotificationController())->notificationFeed();
});

// Delete one customer notification
$router->post('/dashboard/notifications/delete', function () {
    (new CustomerNotificationController())->deleteNotification();
});

// Delete all customer notifications
$router->post('/dashboard/notifications/delete-all', function () {
    (new CustomerNotificationController())->deleteAllNotifications();
});

// Mark one notification as read
$router->post('/dashboard/notifications/read', function () {
    (new CustomerNotificationController())->markNotificationRead();
});

// Mark all notifications as read
$router->post('/dashboard/notifications/read-all', function () {
    (new CustomerNotificationController())->markAllNotificationsRead();
});

// Customer profile page
$router->get('/dashboard/profile', function () {
    (new CustomerProfileController())->profile();
});

// Update customer profile
$router->post('/dashboard/profile/update', function () {
    (new CustomerProfileController())->updateProfile();
});

// Upload or change customer profile photo
$router->post('/dashboard/profile/upload-image', function () {
    (new CustomerProfileController())->uploadProfileImage();
});

// Delete customer profile photo
$router->post('/dashboard/profile/delete-image', function () {
    (new CustomerProfileController())->deleteProfileImage();
});

// Customer account settings
$router->get('/dashboard/settings', function () {
    (new CustomerAccountController())->accountSettings();
});

// Update customer password
$router->post('/dashboard/settings/password', function () {
    (new CustomerAccountController())->updatePassword();
});

// Customer help and support
$router->get('/dashboard/help', function () {
    (new CustomerAccountController())->helpSupport();
});


/*
|--------------------------------------------------------------------------
| CUSTOMER BOOKING ROUTES
|--------------------------------------------------------------------------
*/

// Submit customer booking
$router->post('/booking/store', function () {
    $controller = new BookingController();
    $controller->store();
});


// Booking confirmation
$router->get('/booking/confirmation', function () {
    $controller = new BookingController();
    $controller->confirmation();
});


// Customer booking details
$router->get('/booking/details', function () {
    $controller = new BookingController();
    $controller->details();
});


// Submit a service review
$router->post('/booking/review', function () {
    $controller = new BookingController();
    $controller->submitReview();
});


/*
|--------------------------------------------------------------------------
| PROVIDER APPLICATION ROUTES
|--------------------------------------------------------------------------
*/


// Fetch provider subcategories using AJAX
// Fetch provider service subcategories using AJAX
$router->get('/provider/subcategories', function () {
    $controller = new ProviderController();
    $controller->providerSubcategories();
});


// Display provider application status
$router->get(
    '/provider/application/status',
    [new ProviderApplicationController(), 'status']
);


// Display rejected application edit form
$router->get(
    '/provider/application/edit',
    [new ProviderApplicationController(), 'edit']
);


// Save and resubmit rejected application
$router->post(
    '/provider/application/resubmit',
    [new ProviderApplicationController(), 'update']
);
$router->get('/provider/notifications/open', function () {
    $controller = new ProviderController();
    $controller->openNotification();
});

$router->post('/provider/notifications/mark-read', function () {
    $controller = new ProviderController();
    $controller->markNotificationRead();
});

$router->post('/provider/notifications/delete', function () {
    $controller = new ProviderController();
    $controller->deleteNotification();
});

/*
|--------------------------------------------------------------------------
| PROVIDER DASHBOARD ROUTES
|--------------------------------------------------------------------------
*/

// Provider dashboard
$router->get('/provider/dashboard', function () {
    $controller = new ProviderController();
    $controller->dashboard();
});


// Provider bookings
$router->get('/provider/bookings', function () {
    $controller = new ProviderController();
    $controller->bookings();
});


// Provider booking details
$router->get('/provider/bookings/details', function () {
    $controller = new ProviderController();
    $controller->bookingDetails();
});


// Update provider booking status
$router->post('/provider/bookings/update-status', function () {
    $controller = new ProviderController();
    $controller->updateBookingStatus();
});


// Provider reviews
$router->get('/provider/reviews', function () {
    $controller = new ProviderController();
    $controller->reviews();
});


// Provider notification popup feed
$router->get('/provider/notifications/feed', function () {
    (new ProviderController())->notificationFeed();
});

// Mark provider notification as read using AJAX
$router->post('/provider/notifications/popup/read', function () {
    (new ProviderController())->notificationMarkReadAjax();
});

// Delete provider notification using AJAX
$router->post('/provider/notifications/popup/delete', function () {
    (new ProviderController())->notificationDeleteAjax();
});

/*
|--------------------------------------------------------------------------
| PROVIDER SERVICE MANAGEMENT ROUTES
|--------------------------------------------------------------------------
*/

// Provider services
$router->get('/provider/services', function () {
    $controller = new ProviderController();
    $controller->services();
});


// Create service page
$router->get('/provider/services/create', function () {
    $controller = new ProviderController();
    $controller->createService();
});


// Save new service
$router->post('/provider/services/store', function () {
    $controller = new ProviderController();
    $controller->storeService();
});


// Edit existing service
$router->get('/provider/services/edit', function () {
    $controller = new ProviderController();
    $controller->editService();
});


// Update existing service
$router->post('/provider/services/update', function () {
    $controller = new ProviderController();
    $controller->updateService();
});


// Activate or pause service
$router->post('/provider/services/toggle-status', function () {
    $controller = new ProviderController();
    $controller->toggleServiceStatus();
});


// Delete service
$router->post('/provider/services/delete', function () {
    $controller = new ProviderController();
    $controller->deleteService();
});


/*
|--------------------------------------------------------------------------
| PROVIDER PROFILE AND ACCOUNT ROUTES
|--------------------------------------------------------------------------
*/

// Edit provider business profile
$router->get('/provider/profile/edit', function () {
    $controller = new ProviderController();
    $controller->editProfile();
});


// Update provider business profile
$router->post('/provider/profile/update', function () {
    $controller = new ProviderController();
    $controller->updateProfile();
});


// Deactivate provider account
$router->post('/provider/account/deactivate', function () {
    $controller = new ProviderController();
    $controller->deactivateAccount();
});


// Reactivate provider account
$router->post('/provider/account/reactivate', function () {
    $controller = new ProviderController();
    $controller->reactivateAccount();
});

// Provider notifications
$router->get('/provider/notifications', function () {
    $controller = new ProviderController();
    $controller->notifications();
});

// Update provider business profile
$router->post('/provider/profile/update', function () {
    $controller = new ProviderController();
    $controller->updateProfile();
});

// Upload or replace business profile photo
$router->post('/provider/profile/photo/upload', function () {
    $controller = new ProviderController();
    $controller->uploadBusinessImage();
});

// Delete business profile photo
$router->post('/provider/profile/photo/delete', function () {
    $controller = new ProviderController();
    $controller->deleteBusinessImage();
});


/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD ROUTES
|--------------------------------------------------------------------------
*/

// Initialize admin controllers.
$adminController = new AdminController();
$adminUserController = new AdminUserController();
$adminCatalogController = new AdminCatalogController();
$adminBookingController = new AdminBookingController();
$adminNotificationController = new AdminNotificationController();
$adminReportController = new AdminReportController();
$adminSettingsController = new AdminSettingsController();


// Admin dashboard
$router->get(
    '/admin/dashboard',
    [$adminController, 'dashboard']
);


// Provider application management
$router->get(
    '/admin/provider-applications',
    [$adminController, 'providerApplications']
);

$router->get(
    '/admin/provider-application/details',
    [$adminController, 'providerApplicationDetails']
);

$router->post(
    '/admin/provider-application/approve',
    [$adminController, 'approveProviderApplication']
);

$router->post(
    '/admin/provider-application/reject',
    [$adminController, 'rejectProviderApplication']
);


// Admin user management
$router->get(
    '/admin/users',
    [$adminUserController, 'users']
);

$router->post(
    '/admin/users/update-status',
    [$adminUserController, 'updateUserStatus']
);


// Admin provider management
$router->get(
    '/admin/providers',
    [$adminUserController, 'providers']
);

$router->post(
    '/admin/providers/update-status',
    [$adminUserController, 'updateProviderStatus']
);


// Admin category management
$router->get(
    '/admin/categories',
    [$adminCatalogController, 'categories']
);

$router->post(
    '/admin/categories/save',
    [$adminCatalogController, 'saveCategory']
);

$router->post(
    '/admin/categories/update-status',
    [$adminCatalogController, 'updateCategoryStatus']
);


// Admin service management
$router->get(
    '/admin/services',
    [$adminCatalogController, 'services']
);

$router->post(
    '/admin/services/update-status',
    [$adminCatalogController, 'updateServiceStatus']
);


// Admin booking management
$router->get(
    '/admin/bookings',
    [$adminBookingController, 'bookings']
);

$router->post(
    '/admin/bookings/update-status',
    [$adminBookingController, 'updateBookingStatus']
);


// Admin review management
$router->get(
    '/admin/reviews',
    [$adminBookingController, 'reviews']
);

$router->post(
    '/admin/reviews/update-status',
    [$adminBookingController, 'updateReviewStatus']
);


// Admin contact messages
$router->get(
    '/admin/messages',
    [$adminReportController, 'messages']
);

$router->post(
    '/admin/messages/update-status',
    [$adminReportController, 'updateMessageStatus']
);


// Admin reports
$router->get(
    '/admin/reports',
    [$adminReportController, 'reports']
);


// Admin notifications

// Notification popup feed
$router->get(
    '/admin/notifications/feed',
    [$adminNotificationController, 'notificationFeed']
);

$router->post(
    '/admin/notifications/popup/read',
    [$adminNotificationController, 'notificationMarkReadAjax']
);

$router->post(
    '/admin/notifications/popup/delete',
    [$adminNotificationController, 'notificationDeleteAjax']
);

// Full notifications page
$router->get(
    '/admin/notifications',
    [$adminNotificationController, 'notifications']
);


// Admin settings
$router->get(
    '/admin/settings',
    [$adminSettingsController, 'settings']
);

$router->post(
    '/admin/settings/profile',
    [$adminSettingsController, 'updateAdminProfile']
);

$router->post(
    '/admin/settings/password',
    [$adminSettingsController, 'updateAdminPassword']
);

// Upload or replace admin profile photo
$router->post(
    '/admin/settings/profile/upload-image',
    [$adminSettingsController, 'uploadAdminProfileImage']
);

// Delete admin profile photo
$router->post(
    '/admin/settings/profile/delete-image',
    [$adminSettingsController, 'deleteAdminProfileImage']
);


// Privacy Policy
$router->get('/privacy-policy', function () {
    (new PageController())->privacyPolicy();
});

// Terms of Service
$router->get('/terms', function () {
    (new PageController())->terms();
});


/*
|--------------------------------------------------------------------------
| LOCATION AJAX ROUTES
|--------------------------------------------------------------------------
*/

$router->get('/locations/states', function () {
    (new LocationController())->states();
});

$router->get('/locations/districts', function () {
    (new LocationController())->districts();
});

$router->get('/locations/post-offices', function () {
    (new LocationController())->postOffices();
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

$router->get('/logout', function () {

    // Clear all session data
    $_SESSION = [];

    // Remove session cookie
    if (ini_get('session.use_cookies')) {

        $cookieParams = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $cookieParams['path'],
            'domain' => $cookieParams['domain'],
            'secure' => $cookieParams['secure'],
            'httponly' => $cookieParams['httponly'],
            'samesite' => $cookieParams['samesite']
        ]);
    }

    // Destroy session
    session_destroy();

    // Redirect to homepage
    header('Location: ' . APP_URL . '/');
    exit;
});


/*
|--------------------------------------------------------------------------
| TEMPORARY GMAIL API TEST
|--------------------------------------------------------------------------
*/

