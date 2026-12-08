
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
   
    // Display the new provider dashboard overview
    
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

        $bookingId = filter_var(
            $_POST['booking_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $newStatus = $_POST['status'] ?? '';

        if (
            !$bookingId ||
            $bookingId < 1 ||
            !Csrf::verify($_POST['csrf_token'] ?? '')
        ) {
            $_SESSION['booking_error'] = 'Invalid request. Please try again.';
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
            $_SESSION['booking_error'] = 'Invalid booking status selected.';
            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        try {
            $bookingModel = new Booking();

            $updated = $bookingModel->updateStatus(
                $bookingId,
                $provider['id'],
                $newStatus
            );

            if (!$updated) {
                $_SESSION['booking_error'] =
                    'This booking could not be updated. It may have already changed.';
            } else {
                $_SESSION['booking_message'] =
                    'Booking status updated successfully.';
            }

        } catch (Throwable $exception) {
            error_log(
                'Servora booking status update error: ' .
                $exception->getMessage()
            );

            $_SESSION['booking_error'] =
                'Something went wrong while updating the booking.';
        }

        $this->redirect(
            APP_URL . '/provider/bookings/details?id=' . $bookingId
        );
    }


    // Display customer reviews received by this provider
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

    // Fetch service details along with original category names.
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

        // Preserve existing image unless a replacement is uploaded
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
                    // Preserve the original subcategory selected during service creation.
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

            // Remove old image only after successful database update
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


    // Pause or reactivate a service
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
            // Remove service image after successful deletion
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

    // Verify CSRF token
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

    // Read submitted form values
    $businessName = trim($_POST['business_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $pincode = trim($_POST['pincode'] ?? '');

    // Provider profile stores the MAIN category ID
    $mainCategoryId = filter_var(
        $_POST['main_category_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    // Required fields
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

    // Verify that the selected category is an active main category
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

        // Save the MAIN category ID, not a subcategory ID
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
    // Deactivate provider profile while keeping the customer account active
    public function deactivateAccount()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/dashboard');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        // Verify CSRF token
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

        try {
            // Do not deactivate while bookings are unfinished
            $bookingModel = new Booking();

            if ($bookingModel->hasActiveBookings($provider['id'])) {
                $_SESSION['provider_profile_error'] =
                    'You cannot deactivate your provider profile while you have pending or ongoing bookings. Please finish or resolve them first.';

                $this->redirect(APP_URL . '/provider/profile/edit');
                return;
            }

            $providerModel = new Provider();

            $deactivated = $providerModel->deactivate(
                $provider['id']
            );

            if (!$deactivated) {
                throw new RuntimeException(
                    'Provider profile deactivation failed.'
                );
            }

            // Keep the user account active as a customer
            $_SESSION['provider_profile_message'] =
                'Your provider profile has been deactivated. Your customer account is still active.';

            $this->redirect(APP_URL . '/dashboard');
            return;

        } catch (Throwable $exception) {
            error_log(
                'Servora provider deactivation error: ' .
                $exception->getMessage()
            );

            $_SESSION['provider_profile_error'] =
                'Unable to deactivate your provider profile. Please try again.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }
    }

    // Reactivate an inactive provider profile
   
public function reactivateAccount()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . APP_URL . '/dashboard');
        exit;
    }

    if (empty($_SESSION['user_id'])) {
        header('Location: ' . APP_URL . '/login');
        exit;
    }

    $userModel = new User();
    $user = $userModel->findById($_SESSION['user_id']);

    if (!$user || $user['role'] === 'admin' || $user['status'] !== 'active') {
        $_SESSION['error'] = 'You cannot reactivate this account.';
        header('Location: ' . APP_URL . '/dashboard');
        exit;
    }

    // Verify provider profile CSRF token
    $token = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['provider_profile_csrf_token'] ?? '';

    if (
        empty($token) ||
        empty($sessionToken) ||
        !hash_equals($sessionToken, $token)
    ) {
        $_SESSION['error'] = 'Invalid security token. Please try again.';
        header('Location: ' . APP_URL . '/dashboard');
        exit;
    }

    $providerModel = new Provider();
    $provider = $providerModel->findByUserId($user['id']);

    if (!$provider || $provider['status'] !== 'inactive') {
        $_SESSION['error'] = 'Your provider account cannot be reactivated.';
        header('Location: ' . APP_URL . '/dashboard');
        exit;
    }

    $updated = $providerModel->reactivate($provider['id']);

    if ($updated) {
        $_SESSION['success'] = 'Your provider account has been reactivated successfully.';
        header('Location: ' . APP_URL . '/provider/dashboard');
        exit;
    }

    $_SESSION['error'] = 'Unable to reactivate your provider account.';
    header('Location: ' . APP_URL . '/dashboard');
    exit;
}

    // Display notifications belonging to the signed-in provider.
    public function notifications()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user || ($user['status'] ?? '') !== 'active') {
            $this->redirect(APP_URL . '/login');
            return;
        }

        if (($user['role'] ?? '') === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        $providerModel = new Provider();
        $provider = $providerModel->findByUserId($user['id']);

        if (
            !$provider ||
            ($provider['application_status'] ?? '') !== 'approved' ||
            ($provider['status'] ?? '') !== 'active'
        ) {
            $this->redirect(APP_URL . '/provider/application/status');
            return;
        }

        $notificationModel = new Notification();

        $notifications = $notificationModel->getByUserId($user['id']);
        $unreadCount = $notificationModel->countUnreadByUserId($user['id']);

        $this->view('provider.notifications.index', [
            'csrfToken' => Csrf::token(),
            'notificationMessage' => $_SESSION['notification_message'] ?? null,
             'notificationError' => $_SESSION['notification_error'] ?? null,
            'user' => $user,
            'provider' => $provider,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'pageTitle' => 'Notifications'
        ]);
    }


/**
 * Get the currently logged-in, approved and active provider
 * for notification actions.
 */
private function getProviderForNotificationActions()
{
    if (empty($_SESSION['user_id'])) {
        $this->redirect(APP_URL . '/login');
        return false;
    }

    $userModel = new User();
    $user = $userModel->findById($_SESSION['user_id']);

    if (!$user || ($user['status'] ?? '') !== 'active') {
        $_SESSION = [];
        session_destroy();

        $this->redirect(APP_URL . '/login');
        return false;
    }

    if (($user['role'] ?? '') === 'admin') {
        $this->redirect(APP_URL . '/admin/dashboard');
        return false;
    }

    $providerModel = new Provider();
    $provider = $providerModel->findByUserId($user['id']);

    if (!$provider) {
        $this->redirect(APP_URL . '/dashboard');
        return false;
    }

    if (
        ($provider['application_status'] ?? '') !== 'approved' ||
        ($provider['status'] ?? '') !== 'active'
    ) {
        $this->redirect(APP_URL . '/provider/application/status');
        return false;
    }

    return [
        'user' => $user,
        'provider' => $provider
    ];
}


/**
 * Open a notification.
 * Mark it as read and redirect to its related booking.
 */
public function openNotification()
{
    $context = $this->getProviderForNotificationActions();

    if (!$context) {
        return;
    }

    $user = $context['user'];

    $notificationId = filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT
    );

    if (!$notificationId || $notificationId < 1) {
        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    $notificationModel = new Notification();

    $notification = $notificationModel->findForUser(
        $notificationId,
        $user['id']
    );

    if (!$notification) {
        $_SESSION['notification_error'] =
            'Notification not found.';

        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    // Mark notification as read when opened.
    $notificationModel->markAsRead(
        $notificationId,
        $user['id']
    );

    // Open related booking when the notification has one.
    $bookingId = (int) ($notification['related_booking_id'] ?? 0);

    if ($bookingId > 0) {
        $this->redirect(
            APP_URL . '/provider/bookings/details?id=' . $bookingId
        );
        return;
    }

    // Notifications without a related booking return to the list.
    $this->redirect(APP_URL . '/provider/notifications');
}


/**
 * Mark one notification as read without opening it.
 */
public function markNotificationRead()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    $context = $this->getProviderForNotificationActions();

    if (!$context) {
        return;
    }

    $user = $context['user'];

    if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
        $_SESSION['notification_error'] =
            'Your session expired. Please try again.';

        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    $notificationId = filter_var(
        $_POST['notification_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$notificationId || $notificationId < 1) {
        $_SESSION['notification_error'] =
            'Invalid notification selected.';

        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    $notificationModel = new Notification();

    $updated = $notificationModel->markAsRead(
        $notificationId,
        $user['id']
    );

    if ($updated) {
        $_SESSION['notification_message'] =
            'Notification marked as read.';
    } else {
        // It may already be read, or may not belong to this user.
        $notification = $notificationModel->findForUser(
            $notificationId,
            $user['id']
        );

        if ($notification && (int) $notification['is_read'] === 1) {
            $_SESSION['notification_message'] =
                'This notification is already marked as read.';
        } else {
            $_SESSION['notification_error'] =
                'Notification not found.';
        }
    }

    $this->redirect(APP_URL . '/provider/notifications');
}


/**
 * Delete one notification belonging to the logged-in provider.
 */
public function deleteNotification()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    $context = $this->getProviderForNotificationActions();

    if (!$context) {
        return;
    }

    $user = $context['user'];

    if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
        $_SESSION['notification_error'] =
            'Your session expired. Please try again.';

        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    $notificationId = filter_var(
        $_POST['notification_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$notificationId || $notificationId < 1) {
        $_SESSION['notification_error'] =
            'Invalid notification selected.';

        $this->redirect(APP_URL . '/provider/notifications');
        return;
    }

    $notificationModel = new Notification();

    $deleted = $notificationModel->deleteForUser(
        $notificationId,
        $user['id']
    );

    if ($deleted) {
        $_SESSION['notification_message'] =
            'Notification deleted successfully.';
    } else {
        $_SESSION['notification_error'] =
            'Notification could not be found or deleted.';
    }

    $this->redirect(APP_URL . '/provider/notifications');
}



    /**
     * Return recent notifications for the provider header popup.
     */
    public function notificationFeed()
    {
        $context = $this->getProviderForNotificationActions();

        if (!$context) {
            return;
        }

        $user = $context['user'];

        $notificationModel = new Notification();

        $notifications = $notificationModel->getRecentByUserId(
            $user['id'],
            10
        );

        $unreadCount = $notificationModel->countUnreadByUserId(
            $user['id']
        );

        $this->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Mark a provider notification as read using AJAX.
     */
    public function notificationMarkReadAjax()
    {
        if (empty($_SESSION['user_id'])) {
            $this->json([
                'success' => false,
                'message' => 'Please log in to continue.'
            ], 401);
        }

        $context = $this->getProviderForNotificationActions();

        if (!$context) {
            return;
        }

        $submittedToken = $_POST['csrf_token']
    ?? $_SERVER['HTTP_X_CSRF_TOKEN']
    ?? '';

if (!Csrf::verify($submittedToken)) {
    $this->json([
        'success' => false,
        'message' => 'Invalid security token. Please refresh the page and try again.'
    ], 403);
    return;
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

        $notificationModel = new Notification();

        $notification = $notificationModel->findForUser(
            $notificationId,
            $context['user']['id']
        );

        if (!$notification) {
            $this->json([
                'success' => false,
                'message' => 'Notification not found.'
            ], 404);
        }

        $notificationModel->markAsRead(
            $notificationId,
            $context['user']['id']
        );

        $this->json([
            'success' => true,
            'unread_count' => $notificationModel->countUnreadByUserId(
                $context['user']['id']
            )
        ]);
    }

    /**
     * Delete a provider notification using AJAX.
     */
    public function notificationDeleteAjax()
    {
        if (empty($_SESSION['user_id'])) {
            $this->json([
                'success' => false,
                'message' => 'Please log in to continue.'
            ], 401);
        }

        $context = $this->getProviderForNotificationActions();

        if (!$context) {
            return;
        }

       $submittedToken = $_POST['csrf_token']
    ?? $_SERVER['HTTP_X_CSRF_TOKEN']
    ?? '';

if (!Csrf::verify($submittedToken)) {
    $this->json([
        'success' => false,
        'message' => 'Invalid security token. Please refresh the page and try again.'
    ], 403);
    return;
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

        $notificationModel = new Notification();

        $deleted = $notificationModel->deleteForUser(
            $notificationId,
            $context['user']['id']
        );

        if (!$deleted) {
            $this->json([
                'success' => false,
                'message' => 'Notification not found.'
            ], 404);
        }

        $this->json([
            'success' => true,
            'message' => 'Notification deleted.',
            'unread_count' => $notificationModel->countUnreadByUserId(
                $context['user']['id']
            )
        ]);
    }


// Return subcategories for the selected main category using AJAX
public function providerSubcategories()
{
    header('Content-Type: application/json; charset=utf-8');

    if (empty($_SESSION['user_id'])) {
        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Please log in to continue.',
            'subcategories' => []
        ]);

        return;
    }

    $userModel = new User();
    $user = $userModel->findById($_SESSION['user_id']);

    if (!$user || ($user['status'] ?? '') !== 'active') {
        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Your account is not active.',
            'subcategories' => []
        ]);

        return;
    }

    if (($user['role'] ?? '') === 'admin') {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Access denied.',
            'subcategories' => []
        ]);

        return;
    }

    $providerModel = new Provider();
    $provider = $providerModel->findByUserId($user['id']);

    if (
        !$provider ||
        ($provider['application_status'] ?? '') !== 'approved' ||
        ($provider['status'] ?? '') !== 'active'
    ) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'An approved active provider account is required.',
            'subcategories' => []
        ]);

        return;
    }

    $parentId = filter_var(
        $_GET['parent_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$parentId || $parentId < 1) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Please select a valid main category.',
            'subcategories' => []
        ]);

        return;
    }

    try {
        $categoryModel = new Category();

        $mainCategory = $categoryModel->findMainCategoryById(
            $parentId
        );

        if (!$mainCategory) {
            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => 'Main category not found.',
                'subcategories' => []
            ]);

            return;
        }

        $subcategories = $categoryModel->getSubcategories($parentId);

        echo json_encode([
            'success' => true,
            'subcategories' => $subcategories
        ]);

    } catch (Throwable $exception) {

        error_log(
            'Provider subcategory loading error: ' .
            $exception->getMessage()
        );

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Unable to load subcategories.',
            'subcategories' => []
        ]);
    }
}
}
