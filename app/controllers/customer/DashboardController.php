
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
}
