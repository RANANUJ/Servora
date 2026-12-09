
<?php

class ProviderController extends Controller
{
    // Display all service providers
    public function index()
    {
        $this->view('providers.index', [
            'pageTitle' => 'Browse Service Providers'
        ]);
    }


    // Display provider dashboard
    public function dashboard()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || ($user['status'] ?? '') !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            return;
        }

        if (($user['role'] ?? '') === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        if (!$provider) {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        $applicationStatus = $provider['application_status'] ?? '';
        $providerStatus = $provider['status'] ?? '';

        // Pending or rejected applications cannot access the dashboard.
        if (in_array($applicationStatus, ['pending', 'rejected'], true)) {
            $this->redirect(APP_URL . '/provider/application/status');
            return;
        }

        // Only approved and active providers can access this dashboard.
        if (
            $applicationStatus !== 'approved' ||
            $providerStatus !== 'active'
        ) {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        /*
         * Load only the information required by the dashboard.
         * Aggregate statistics are calculated by the database.
         * Recent bookings and reviews are limited to five records.
         */

        $serviceModel = new Service();
        $bookingModel = new Booking();
        $reviewModel = new Review();

        $serviceStats = $serviceModel->getProviderDashboardStats(
            $provider['id']
        );

        $bookingStats = $bookingModel->getProviderDashboardStats(
            $provider['id']
        );

        $recentBookings = $bookingModel->getRecentBookingsByProvider(
            $provider['id'],
            5
        );

        $recentReviews = $reviewModel->getRecentPublishedByProviderId(
            $provider['id'],
            5
        );

        $ratingSummary = $reviewModel->getProviderRatingSummary(
            $provider['id']
        );

        // Keep the statistic keys expected by the existing dashboard view.
        $stats = [
            'total_services' => (int) ($serviceStats['total_services'] ?? 0),
            'active_services' => (int) ($serviceStats['active_services'] ?? 0),
            'inactive_services' => (int) ($serviceStats['inactive_services'] ?? 0),

            'total_bookings' => (int) ($bookingStats['total_bookings'] ?? 0),
            'pending_bookings' => (int) ($bookingStats['pending_bookings'] ?? 0),
            'accepted_bookings' => (int) ($bookingStats['accepted_bookings'] ?? 0),
            'ongoing_bookings' => (int) ($bookingStats['in_progress_bookings'] ?? 0),
            'completed_bookings' => (int) ($bookingStats['completed_bookings'] ?? 0),
            'rejected_bookings' => (int) ($bookingStats['rejected_bookings'] ?? 0),

            'total_reviews' => (int) ($ratingSummary['total_reviews'] ?? 0)
        ];

        $this->view('provider.dashboard.index', [
            'user' => $user,
            'provider' => $provider,
            'stats' => $stats,
            'recentBookings' => $recentBookings,
            'recentReviews' => $recentReviews,
            'ratingSummary' => $ratingSummary,
            'pageTitle' => 'Provider Dashboard'
        ]);
    }


    // Display provider's services
    public function services()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || $user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            return;
        }

        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        if (!$provider || $provider['status'] !== 'active') {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        $serviceModel = new Service();
        $services = $serviceModel->getServicesByProvider($provider['id']);

        // Retrieve flash messages
        $serviceMessage = $_SESSION['service_message'] ?? null;
        $serviceError = $_SESSION['service_error'] ?? null;

        unset(
            $_SESSION['service_message'],
            $_SESSION['service_error']
        );

        // Generate service management CSRF token
        if (empty($_SESSION['service_csrf_token'])) {
            $_SESSION['service_csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('provider.services.index', [
            'user' => $user,
            'provider' => $provider,
            'services' => $services,
            'serviceMessage' => $serviceMessage,
            'serviceError' => $serviceError,
            'csrfToken' => $_SESSION['service_csrf_token'],
            'pageTitle' => 'My Services'
        ]);
    }


    // Display create service form
    public function createService()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || $user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            return;
        }

        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        if (!$provider || $provider['status'] !== 'active') {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getMainCategories();

        if (empty($_SESSION['service_csrf_token'])) {
            $_SESSION['service_csrf_token'] = bin2hex(random_bytes(32));
        }

        $serviceError = $_SESSION['service_error'] ?? null;
        unset($_SESSION['service_error']);

        $this->view('provider.services.create', [
            'user' => $user,
            'provider' => $provider,
            'categories' => $categories,
            'csrfToken' => $_SESSION['service_csrf_token'],
            'serviceError' => $serviceError,
            'pageTitle' => 'Add New Service'
        ]);
    }


    // Save a new service submitted by the provider
    public function storeService()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || $user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            return;
        }

        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        if (!$provider || $provider['status'] !== 'active') {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        if (!$this->verifyServiceCsrfToken()) {
            $_SESSION['service_error'] = 'Your form session expired. Please try again.';
            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $mainCategoryId = filter_var(
            $_POST['main_category_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $categoryId = filter_var(
            $_POST['category_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $priceType = $_POST['price_type'] ?? '';
        $priceInput = trim($_POST['price'] ?? '');

        if (
            $title === '' ||
            $description === '' ||
            !$mainCategoryId ||
            !$categoryId
        ) {
            $_SESSION['service_error'] = 'Please complete all required fields.';
            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        if (strlen($title) > 180) {
            $_SESSION['service_error'] = 'Service title cannot exceed 180 characters.';
            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        $allowedPriceTypes = [
            'fixed',
            'starting_from',
            'hourly',
            'negotiable'
        ];

        if (!in_array($priceType, $allowedPriceTypes, true)) {
            $_SESSION['service_error'] = 'Please select a valid price type.';
            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        if ($priceType === 'negotiable' && $priceInput === '') {
            $price = 0;
        } else {
            if (
                $priceInput === '' ||
                !is_numeric($priceInput) ||
                (float) $priceInput < 0 ||
                (float) $priceInput > 99999999.99
            ) {
                $_SESSION['service_error'] = 'Please enter a valid service price.';
                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $price = round((float) $priceInput, 2);
        }

        $categoryModel = new Category();

        $mainCategory = $categoryModel->findMainCategoryById(
            $mainCategoryId
        );

        if (!$mainCategory) {
            $_SESSION['service_error'] = 'Please select a valid main category.';
            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        if (
            !$categoryModel->subcategoryBelongsToParent(
                $categoryId,
                $mainCategoryId
            )
        ) {
            $_SESSION['service_error'] = 'The selected subcategory is not valid.';
            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        $imagePath = null;
        $uploadedFilePath = null;

        if (
            isset($_FILES['service_image']) &&
            $_FILES['service_image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES['service_image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['service_error'] = 'There was a problem uploading your image.';
                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            if ($file['size'] > 3 * 1024 * 1024) {
                $_SESSION['service_error'] = 'The service image must be smaller than 3 MB.';
                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            $allowedMimeTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (
                !isset($allowedMimeTypes[$mimeType]) ||
                getimagesize($file['tmp_name']) === false
            ) {
                $_SESSION['service_error'] = 'Only valid JPG, PNG and WEBP images are allowed.';
                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $uploadDirectory = APP_ROOT . '/public/uploads/services';

            if (
                !is_dir($uploadDirectory) &&
                !mkdir($uploadDirectory, 0755, true)
            ) {
                $_SESSION['service_error'] = 'Unable to prepare the image upload folder.';
                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $extension = $allowedMimeTypes[$mimeType];
            $filename = bin2hex(random_bytes(16)) . '.' . $extension;

            $uploadedFilePath = $uploadDirectory . '/' . $filename;

            if (!move_uploaded_file($file['tmp_name'], $uploadedFilePath)) {
                $_SESSION['service_error'] = 'Unable to save the service image.';
                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $imagePath = 'uploads/services/' . $filename;
        }

        $slugTitle = strtolower($title);
        $slugTitle = preg_replace('/[^a-z0-9]+/', '-', $slugTitle);
        $slugTitle = trim($slugTitle, '-');

        if ($slugTitle === '') {
            $slugTitle = 'service';
        }

        $slug = $slugTitle . '-' . bin2hex(random_bytes(4));

        try {
            $serviceModel = new Service();

            $saved = $serviceModel->create(
                $provider['id'],
                $categoryId,
                $title,
                $slug,
                $description,
                $price,
                $priceType,
                $imagePath
            );

            if (!$saved) {
                throw new RuntimeException('Service could not be saved.');
            }

        } catch (Throwable $exception) {
            if ($uploadedFilePath && is_file($uploadedFilePath)) {
                unlink($uploadedFilePath);
            }

            error_log('Servora service creation error: ' . $exception->getMessage());

            $_SESSION['service_error'] = 'We could not save your service. Please try again.';
            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        $_SESSION['service_message'] = 'Service created successfully.';

        $this->redirect(APP_URL . '/provider/services');
    }

    // Display all bookings received by the provider
    public function bookings()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || $user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            return;
        }

        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        if (!$provider || $provider['status'] !== 'active') {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        $bookingModel = new Booking();
        $bookings = $bookingModel->getBookingsByProvider($provider['id']);

        $bookingMessage = $_SESSION['booking_message'] ?? null;
        unset($_SESSION['booking_message']);

        $bookingError = $_SESSION['booking_error'] ?? null;
        unset($_SESSION['booking_error']);

        $this->view('provider.bookings.index', [
            'user' => $user,
            'provider' => $provider,
            'bookings' => $bookings,
            'bookingMessage' => $bookingMessage,
            'bookingError' => $bookingError,
            'pageTitle' => 'Customer Bookings'
        ]);
    }


    // Display details of one booking belonging to this provider
    public function bookingDetails()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || $user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            return;
        }

        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        $providerModel = new Provider();

        $provider = $providerModel->findByUserId($user['id']);

        if (!$provider || $provider['status'] !== 'active') {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        $bookingId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$bookingId || $bookingId < 1) {
            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        $bookingModel = new Booking();

        $booking = $bookingModel->findForProvider(
            $bookingId,
            $provider['id']
        );

        if (!$booking) {
            $_SESSION['booking_error'] = 'The requested booking could not be found.';
            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        $reviewModel = new Review();
        $review = $reviewModel->getByBookingId($booking['id']);

        $bookingMessage = $_SESSION['booking_message'] ?? null;
        unset($_SESSION['booking_message']);

        $bookingError = $_SESSION['booking_error'] ?? null;
        unset($_SESSION['booking_error']);

        $this->view('provider.bookings.details', [
            'user' => $user,
            'provider' => $provider,
            'booking' => $booking,
            'review' => $review,
            'bookingMessage' => $bookingMessage,
            'bookingError' => $bookingError,
            'csrfToken' => Csrf::token(),
            'pageTitle' => 'Booking Details'
        ]);
    }


    // Accept, reject, start or complete a booking
    public function updateBookingStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || $user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            return;
        }

        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        if (!$provider || $provider['status'] !== 'active') {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $_SESSION['booking_error'] = 'Your session expired. Please refresh and try again.';
            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        $bookingId = filter_var(
            $_POST['booking_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $newStatus = trim($_POST['status'] ?? '');

        if (!$bookingId || $bookingId < 1) {
            $_SESSION['booking_error'] = 'Invalid booking selected.';
            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        $allowedStatuses = [
            'accepted',
            'rejected',
            'in_progress',
            'completed'
        ];

        if (!in_array($newStatus, $allowedStatuses, true)) {
            $_SESSION['booking_error'] = 'Invalid booking status.';
            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        $bookingModel = new Booking();

        $booking = $bookingModel->findForProvider(
            $bookingId,
            $provider['id']
        );

        if (!$booking) {
            $_SESSION['booking_error'] = 'Booking not found.';
            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        $currentStatus = $booking['status'] ?? '';

        $validTransitions = [
            'pending' => ['accepted', 'rejected'],
            'accepted' => ['in_progress'],
            'in_progress' => ['completed']
        ];

        if (
            !isset($validTransitions[$currentStatus]) ||
            !in_array(
                $newStatus,
                $validTransitions[$currentStatus],
                true
            )
        ) {
            $_SESSION['booking_error'] = 'This booking cannot be moved to the selected status.';
            $this->redirect(
                APP_URL . '/provider/bookings/details?id=' . $bookingId
            );
            return;
        }

        $updated = $bookingModel->updateStatus(
            $bookingId,
            $provider['id'],
            $newStatus
        );

        if (!$updated) {
            $_SESSION['booking_error'] = 'Unable to update the booking. Please try again.';
            $this->redirect(
                APP_URL . '/provider/bookings/details?id=' . $bookingId
            );
            return;
        }

        $_SESSION['booking_message'] = 'Booking status updated successfully.';

        $this->redirect(
            APP_URL . '/provider/bookings/details?id=' . $bookingId
        );
    }


    public function reviews()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || $user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            return;
        }

        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        if (!$provider || $provider['status'] !== 'active') {
            $this->redirect(APP_URL . '/dashboard');
            return;
        }

        $reviewModel = new Review();

        $reviews = $reviewModel->getPublishedByProviderId(
            $provider['id']
        );

        $ratingSummary = $reviewModel->getProviderRatingSummary(
            $provider['id']
        );

        $this->view('provider.reviews.index', [
            'user' => $user,
            'provider' => $provider,
            'reviews' => $reviews,
            'ratingSummary' => $ratingSummary,
            'pageTitle' => 'Customer Reviews'
        ]);
    }


    // Verify service management CSRF token
    private function verifyServiceCsrfToken()
    {
        $sessionToken = $_SESSION['service_csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';

        return (
            !empty($sessionToken) &&
            !empty($submittedToken) &&
            hash_equals($sessionToken, $submittedToken)
        );
    }


    // Get the currently logged-in active provider
    private function getProviderForServiceManagement()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return false;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || $user['status'] !== 'active') {
            $_SESSION = [];
            session_destroy();
            $this->redirect(APP_URL . '/login');
            return false;
        }

        if ($user['role'] === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return false;
        }

        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        if (!$provider || $provider['status'] !== 'active') {
            $this->redirect(APP_URL . '/dashboard');
            return false;
        }

        return $provider;
    }


    // Display the edit service form
    public function editService()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $serviceId = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$serviceId || $serviceId < 1) {
            $_SESSION['service_error'] = 'Invalid service selected.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $serviceModel = new Service();

        $service = $serviceModel->findByIdForProvider(
            $serviceId,
            $provider['id']
        );

        if (!$service) {
            $_SESSION['service_error'] = 'Service not found.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        if (empty($_SESSION['service_csrf_token'])) {
            $_SESSION['service_csrf_token'] = bin2hex(random_bytes(32));
        }

        $serviceError = $_SESSION['service_error'] ?? null;
        unset($_SESSION['service_error']);

        $this->view('provider.services.edit', [
            'provider' => $provider,
            'service' => $service,
            'csrfToken' => $_SESSION['service_csrf_token'],
            'serviceError' => $serviceError,
            'pageTitle' => 'Edit Service'
        ]);
    }


    // Save edited service details
    public function updateService()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $serviceId = filter_var(
            $_POST['service_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            !$serviceId ||
            $serviceId < 1 ||
            !$this->verifyServiceCsrfToken()
        ) {
            $_SESSION['service_error'] = 'Invalid request. Please try again.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $serviceModel = new Service();

        $service = $serviceModel->findByIdForProvider(
            $serviceId,
            $provider['id']
        );

        if (!$service) {
            $_SESSION['service_error'] = 'Service not found.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $editUrl = APP_URL . '/provider/services/edit?id=' . $serviceId;

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priceType = $_POST['price_type'] ?? '';
        $priceInput = trim($_POST['price'] ?? '');

        if ($title === '' || $description === '') {
            $_SESSION['service_error'] = 'Please complete all required fields.';
            $this->redirect($editUrl);
            return;
        }

        if (strlen($title) > 180 || strlen($description) > 10000) {
            $_SESSION['service_error'] = 'The service details are too long.';
            $this->redirect($editUrl);
            return;
        }

        $allowedPriceTypes = [
            'fixed',
            'starting_from',
            'hourly',
            'negotiable'
        ];

        if (!in_array($priceType, $allowedPriceTypes, true)) {
            $_SESSION['service_error'] = 'Please select a valid price type.';
            $this->redirect($editUrl);
            return;
        }

        if ($priceType === 'negotiable' && $priceInput === '') {
            $price = 0;
        } else {
            if (
                $priceInput === '' ||
                !is_numeric($priceInput) ||
                (float) $priceInput < 0 ||
                (float) $priceInput > 99999999.99
            ) {
                $_SESSION['service_error'] = 'Please enter a valid service price.';
                $this->redirect($editUrl);
                return;
            }

            $price = round((float) $priceInput, 2);
        }

        // Preserve existing image unless a replacement is uploaded.
        $imagePath = $service['service_image'];
        $uploadedFilePath = null;

        if (
            isset($_FILES['service_image']) &&
            $_FILES['service_image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES['service_image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['service_error'] = 'There was a problem uploading your image.';
                $this->redirect($editUrl);
                return;
            }

            if ($file['size'] > 3 * 1024 * 1024) {
                $_SESSION['service_error'] = 'The service image must be smaller than 3 MB.';
                $this->redirect($editUrl);
                return;
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            $allowedMimeTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (
                !isset($allowedMimeTypes[$mimeType]) ||
                getimagesize($file['tmp_name']) === false
            ) {
                $_SESSION['service_error'] = 'Only valid JPG, PNG and WEBP images are allowed.';
                $this->redirect($editUrl);
                return;
            }

            $uploadDirectory = APP_ROOT . '/public/uploads/services';

            if (
                !is_dir($uploadDirectory) &&
                !mkdir($uploadDirectory, 0755, true)
            ) {
                $_SESSION['service_error'] = 'Unable to prepare the image upload folder.';
                $this->redirect($editUrl);
                return;
            }

            $extension = $allowedMimeTypes[$mimeType];
            $filename = bin2hex(random_bytes(16)) . '.' . $extension;

            $uploadedFilePath = $uploadDirectory . '/' . $filename;

            if (!move_uploaded_file($file['tmp_name'], $uploadedFilePath)) {
                $_SESSION['service_error'] = 'Unable to save the service image.';
                $this->redirect($editUrl);
                return;
            }

            $imagePath = 'uploads/services/' . $filename;
        }

        $slugTitle = strtolower($title);
        $slugTitle = preg_replace('/[^a-z0-9]+/', '-', $slugTitle);
        $slugTitle = trim($slugTitle, '-');

        if ($slugTitle === '') {
            $slugTitle = 'service';
        }

        $slug = $slugTitle . '-' . bin2hex(random_bytes(4));

        try {
            $updated = $serviceModel->updateForProvider(
                $serviceId,
                $provider['id'],
                [
                    'category_id' => $service['category_id'],
                    'title' => $title,
                    'slug' => $slug,
                    'description' => $description,
                    'price' => $price,
                    'price_type' => $priceType,
                    'service_image' => $imagePath
                ]
            );

            if (!$updated) {
                throw new RuntimeException('Service update failed.');
            }

            // Remove old image only after successful database update.
            if (
                $uploadedFilePath &&
                !empty($service['service_image']) &&
                strpos($service['service_image'], 'uploads/services/') === 0
            ) {
                $oldImagePath = APP_ROOT . '/public/' . $service['service_image'];

                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $_SESSION['service_message'] = 'Service updated successfully.';

        } catch (Throwable $exception) {
            if ($uploadedFilePath && is_file($uploadedFilePath)) {
                unlink($uploadedFilePath);
            }

            error_log('Servora service update error: ' . $exception->getMessage());

            $_SESSION['service_error'] = 'We could not update your service. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/services');
    }

    public function toggleServiceStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $serviceId = filter_var(
            $_POST['service_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $status = $_POST['status'] ?? '';

        if (
            !$serviceId ||
            $serviceId < 1 ||
            !$this->verifyServiceCsrfToken()
        ) {
            $_SESSION['service_error'] = 'Invalid request. Please try again.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        if (!in_array($status, ['active', 'inactive'], true)) {
            $_SESSION['service_error'] = 'Invalid service status.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $serviceModel = new Service();

        $service = $serviceModel->findByIdForProvider(
            $serviceId,
            $provider['id']
        );

        if (!$service) {
            $_SESSION['service_error'] = 'Service not found.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $updated = $serviceModel->updateStatusForProvider(
            $serviceId,
            $provider['id'],
            $status
        );

        if ($updated) {
            $_SESSION['service_message'] =
                $status === 'inactive'
                    ? 'Service paused successfully.'
                    : 'Service activated successfully.';
        } else {
            $_SESSION['service_error'] = 'Unable to update service status.';
        }

        $this->redirect(APP_URL . '/provider/services');
    }


    // Delete a service if it has no booking history
    public function deleteService()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $serviceId = filter_var(
            $_POST['service_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            !$serviceId ||
            $serviceId < 1 ||
            !$this->verifyServiceCsrfToken()
        ) {
            $_SESSION['service_error'] = 'Invalid request. Please try again.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $serviceModel = new Service();

        $service = $serviceModel->findByIdForProvider(
            $serviceId,
            $provider['id']
        );

        if (!$service) {
            $_SESSION['service_error'] = 'Service not found.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $deleted = $serviceModel->deleteForProvider(
            $serviceId,
            $provider['id']
        );

        if ($deleted) {
            if (
                !empty($service['service_image']) &&
                strpos($service['service_image'], 'uploads/services/') === 0
            ) {
                $imagePath = APP_ROOT . '/public/' . $service['service_image'];

                if (is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            $_SESSION['service_message'] = 'Service deleted successfully.';
        } else {
            $_SESSION['service_error'] =
                'This service cannot be deleted because it has booking history or is no longer available.';
        }

        $this->redirect(APP_URL . '/provider/services');
    }


    // Display provider business profile edit form
    public function editProfile()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getMainCategories();

        if (empty($_SESSION['provider_profile_csrf_token'])) {
            $_SESSION['provider_profile_csrf_token'] =
                bin2hex(random_bytes(32));
        }

        $profileMessage = $_SESSION['provider_profile_message'] ?? null;
        $profileError = $_SESSION['provider_profile_error'] ?? null;

        unset(
            $_SESSION['provider_profile_message'],
            $_SESSION['provider_profile_error']
        );

        $this->view('provider.profile.edit', [
            'provider' => $provider,
            'categories' => $categories,
            'csrfToken' => $_SESSION['provider_profile_csrf_token'],
            'profileMessage' => $profileMessage,
            'profileError' => $profileError,
            'activePage' => 'profile',
            'pageTitle' => 'Business Profile'
        ]);
    }


    // Save updated provider business profile
    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $sessionToken = $_SESSION['provider_profile_csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';

        if (
            empty($sessionToken) ||
            empty($submittedToken) ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            $_SESSION['provider_profile_error'] =
                'Your session expired. Please try again.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $businessName = trim($_POST['business_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');

        $mainCategoryId = filter_var(
            $_POST['main_category_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $businessName === '' ||
            $description === '' ||
            $address === '' ||
            $city === '' ||
            $state === '' ||
            $pincode === '' ||
            !$mainCategoryId
        ) {
            $_SESSION['provider_profile_error'] =
                'Please complete all required fields.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (strlen($businessName) > 150) {
            $_SESSION['provider_profile_error'] =
                'Business name cannot exceed 150 characters.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (strlen($description) < 30 || strlen($description) > 2000) {
            $_SESSION['provider_profile_error'] =
                'Description must be between 30 and 2000 characters.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (
            strlen($address) > 255 ||
            strlen($city) > 100 ||
            strlen($state) > 100
        ) {
            $_SESSION['provider_profile_error'] =
                'Please check the length of your address details.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (!preg_match('/^[0-9]{6}$/', $pincode)) {
            $_SESSION['provider_profile_error'] =
                'Please enter a valid 6-digit pincode.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $categoryModel = new Category();

        $mainCategory = $categoryModel->findMainCategoryById(
            $mainCategoryId
        );

        if (!$mainCategory) {
            $_SESSION['provider_profile_error'] =
                'Please select a valid main category.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        try {
            $providerModel = new Provider();

            $updated = $providerModel->updateProfile(
                $provider['id'],
                $mainCategoryId,
                $businessName,
                $description,
                $address,
                $city,
                $state,
                $pincode
            );

            if (!$updated) {
                throw new RuntimeException(
                    'Provider profile update failed.'
                );
            }

            $_SESSION['provider_profile_message'] =
                'Business profile updated successfully.';

        } catch (Throwable $exception) {
            error_log(
                'Servora provider profile update error: ' .
                $exception->getMessage()
            );

            $_SESSION['provider_profile_error'] =
                'Unable to update your business profile. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/profile/edit');
    }


    // Remove only business profile images created by this application.
    private function deleteStoredBusinessImage($imagePath)
    {
        if (
            !is_string($imagePath) ||
            !preg_match(
                '#^uploads/business-profiles/[a-f0-9]{32}\.(jpg|png|webp)$#i',
                $imagePath
            )
        ) {
            return;
        }

        $uploadDirectory = realpath(
            APP_ROOT . '/public/uploads/business-profiles'
        );

        $filePath = APP_ROOT . '/public/' . $imagePath;
        $realFilePath = realpath($filePath);

        if (
            $uploadDirectory &&
            $realFilePath &&
            is_file($realFilePath) &&
            dirname($realFilePath) === $uploadDirectory
        ) {
            unlink($realFilePath);
        }
    }


    // Upload or replace the provider's business profile photo.
    public function uploadBusinessImage()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $sessionToken = $_SESSION['provider_profile_csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';

        if (
            $sessionToken === '' ||
            $submittedToken === '' ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            $_SESSION['provider_profile_error'] =
                'Your session expired. Please refresh the page and try again.';
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (
            !isset($_FILES['business_image']) ||
            $_FILES['business_image']['error'] !== UPLOAD_ERR_OK
        ) {
            $_SESSION['provider_profile_error'] =
                'Please choose a valid business profile photo.';
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $image = $_FILES['business_image'];

        if ($image['size'] > 2 * 1024 * 1024) {
            $_SESSION['provider_profile_error'] =
                'Business profile photo must not exceed 2 MB.';
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($image['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => [
                'extension' => 'jpg',
                'type' => IMAGETYPE_JPEG
            ],
            'image/png' => [
                'extension' => 'png',
                'type' => IMAGETYPE_PNG
            ],
            'image/webp' => [
                'extension' => 'webp',
                'type' => IMAGETYPE_WEBP
            ]
        ];

        $imageInfo = @getimagesize($image['tmp_name']);

        if (
            !isset($allowedTypes[$mimeType]) ||
            $imageInfo === false ||
            $imageInfo[2] !== $allowedTypes[$mimeType]['type']
        ) {
            $_SESSION['provider_profile_error'] =
                'Only valid JPG, PNG and WebP images are allowed.';
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $uploadDirectory = APP_ROOT . '/public/uploads/business-profiles';

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0755, true) &&
            !is_dir($uploadDirectory)
        ) {
            $_SESSION['provider_profile_error'] =
                'The business photo upload folder is unavailable.';
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $fileName = bin2hex(random_bytes(16)) . '.' .
            $allowedTypes[$mimeType]['extension'];

        $destination = $uploadDirectory . '/' . $fileName;

        $imagePath = 'uploads/business-profiles/' . $fileName;

        if (!move_uploaded_file($image['tmp_name'], $destination)) {
            $_SESSION['provider_profile_error'] =
                'Unable to upload the business photo. Please try again.';
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        try {
            $providerModel = new Provider();

            $saved = $providerModel->updateBusinessImage(
                $provider['id'],
                $imagePath
            );

            if (!$saved) {
                throw new RuntimeException(
                    'Business photo could not be saved.'
                );
            }

            // Delete the previous photo only after the new path is saved.
            if (!empty($provider['business_image'])) {
                $this->deleteStoredBusinessImage(
                    $provider['business_image']
                );
            }

            $_SESSION['provider_profile_message'] =
                'Business profile photo updated successfully.';

        } catch (Throwable $exception) {

            if (is_file($destination)) {
                unlink($destination);
            }

            error_log(
                'Servora business photo upload error: ' .
                $exception->getMessage()
            );

            $_SESSION['provider_profile_error'] =
                'Unable to save the business photo. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/profile/edit');
    }


    // Delete the provider's business profile photo.
    public function deleteBusinessImage()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $sessionToken = $_SESSION['provider_profile_csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';

        if (
            $sessionToken === '' ||
            $submittedToken === '' ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            $_SESSION['provider_profile_error'] =
                'Your session expired. Please refresh the page and try again.';
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        try {
            $providerModel = new Provider();

            $saved = $providerModel->updateBusinessImage(
                $provider['id'],
                null
            );

            if (!$saved) {  
                throw new RuntimeException(
                    'Business photo could not be removed.'
                );
            }

            if (!empty($provider['business_image'])) {
                $this->deleteStoredBusinessImage(
                    $provider['business_image']
                );
            }

            $_SESSION['provider_profile_message'] =
                'Business profile photo deleted successfully.';

        } catch (Throwable $exception) {

            error_log(
                'Servora business photo deletion error: ' .
                $exception->getMessage()
            );

            $_SESSION['provider_profile_error'] =
                'Unable to delete the business photo. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/profile/edit');
    }

    /**
     * Return provider notifications for the dashboard popup.
     */
    public function notificationFeed()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $provider = $this->getProviderForServiceManagement();

            if (!$provider) {
                http_response_code(401);

                echo json_encode([
                    'success' => false,
                    'message' => 'Please log in as a provider.'
                ]);
                return;
            }

            $notificationModel = new Notification();

            $notifications = $notificationModel->getRecentByUserId(
                $_SESSION['user_id'],
                10
            );

            $unreadCount = $notificationModel->countUnreadByUserId(
                $_SESSION['user_id']
            );

            echo json_encode([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
            return;

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification feed error: ' .
                $exception->getMessage()
            );

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Unable to load notifications.'
            ]);
            return;
        }
    }


    /**
     * Mark one provider notification as read using AJAX.
     */
    public function notificationMarkReadAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);

                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid request method.'
                ]);
                return;
            }

            $provider = $this->getProviderForServiceManagement();

            if (!$provider) {
                http_response_code(401);

                echo json_encode([
                    'success' => false,
                    'message' => 'Please log in as a provider.'
                ]);
                return;
            }

            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                http_response_code(419);

                echo json_encode([
                    'success' => false,
                    'message' => 'Your session expired. Refresh the page and try again.'
                ]);
                return;
            }

            $notificationId = filter_var(
                $_POST['notification_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$notificationId || $notificationId < 1) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid notification.'
                ]);
                return;
            }

            $notificationModel = new Notification();

            $notification = $notificationModel->findForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            if (!$notification) {
                http_response_code(404);

                echo json_encode([
                    'success' => false,
                    'message' => 'Notification not found.'
                ]);
                return;
            }

            $notificationModel->markAsRead(
                $notificationId,
                $_SESSION['user_id']
            );

            echo json_encode([
                'success' => true,
                'unread_count' => $notificationModel->countUnreadByUserId(
                    $_SESSION['user_id']
                )
            ]);
            return;

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification read error: ' .
                $exception->getMessage()
            );

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Unable to update notification.'
            ]);
            return;
        }
    }


    /**
     * Delete one provider notification using AJAX.
     */
    public function notificationDeleteAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);

                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid request method.'
                ]);
                return;
            }

            $provider = $this->getProviderForServiceManagement();

            if (!$provider) {
                http_response_code(401);

                echo json_encode([
                    'success' => false,
                    'message' => 'Please log in as a provider.'
                ]);
                return;
            }

            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                http_response_code(419);

                echo json_encode([
                    'success' => false,
                    'message' => 'Your session expired. Refresh the page and try again.'
                ]);
                return;
            }

            $notificationId = filter_var(
                $_POST['notification_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$notificationId || $notificationId < 1) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid notification.'
                ]);
                return;
            }

            $notificationModel = new Notification();

            $notification = $notificationModel->findForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            if (!$notification) {
                http_response_code(404);

                echo json_encode([
                    'success' => false,
                    'message' => 'Notification not found.'
                ]);
                return;
            }

            $notificationModel->deleteForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            echo json_encode([
                'success' => true,
                'unread_count' => $notificationModel->countUnreadByUserId(
                    $_SESSION['user_id']
                )
            ]);
            return;

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification delete error: ' .
                $exception->getMessage()
            );

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Unable to delete notification.'
            ]);
            return;
        }
    }



    /**
     * Open a provider notification.
     * Mark it as read and redirect to the provider bookings page.
     */
    public function openNotification()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $notificationId = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$notificationId || $notificationId < 1) {
            $_SESSION['booking_error'] =
                'Invalid notification selected.';

            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        try {
            $notificationModel = new Notification();

            // Confirm that this notification belongs to the logged-in provider.
            $notification = $notificationModel->findForUser(
                $notificationId,
                $_SESSION['user_id']
            );

            if (!$notification) {
                $_SESSION['booking_error'] =
                    'Notification not found.';

                $this->redirect(APP_URL . '/provider/bookings');
                return;
            }

            // Mark the notification as read.
            $notificationModel->markAsRead(
                $notificationId,
                $_SESSION['user_id']
            );

            // Provider notifications currently lead to the bookings section.
            $this->redirect(APP_URL . '/provider/bookings');
            return;

        } catch (Throwable $exception) {
            error_log(
                'Servora provider notification open error: ' .
                $exception->getMessage()
            );

            $_SESSION['booking_error'] =
                'Unable to open this notification. Please try again.';

            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }
    }

}
