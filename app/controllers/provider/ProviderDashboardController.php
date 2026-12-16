
<?php

/**
 * Handles the provider dashboard.
 *
 * Displays provider statistics, recent bookings,
 * recent reviews, and rating information.
 */
class ProviderDashboardController extends ProviderBaseController
{
    /**
     * Display the provider dashboard.
     */
    public function dashboard()
    {
        // User must be logged in.
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            return;
        }

        // Load the logged-in user.
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        // Log out users whose account is missing or inactive.
        if (!$user || ($user['status'] ?? '') !== 'active') {
            $_SESSION = [];
            session_destroy();

            $this->redirect(APP_URL . '/login');
            return;
        }

        // Administrators must use the admin dashboard.
        if (($user['role'] ?? '') === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            return;
        }

        // Find the provider profile.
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
         * Load dashboard information.
         * Statistics are calculated by the database.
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

        // Render the existing provider dashboard.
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
}
