
<?php

class ProviderDashboardController extends Controller
{
    public function index()
    {
        // Make the database connection available.
        global $pdo;

        // Make sure the user is logged in.
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];

        // Find the approved provider profile belonging to this user.
        $providerStatement = $pdo->prepare("
            SELECT
                pp.*,
                u.name,
                u.email,
                u.phone
            FROM provider_profiles pp
            INNER JOIN users u ON u.id = pp.user_id
            WHERE pp.user_id = :user_id
              AND pp.application_status = 'approved'
              AND pp.status = 'active'
            LIMIT 1
        ");

        $providerStatement->execute([
            'user_id' => $userId
        ]);

        $provider = $providerStatement->fetch(PDO::FETCH_ASSOC);

        // Only active, approved providers can access this dashboard.
        if (!$provider) {
            header('Location: ' . APP_URL . '/provider/application/status');
            exit;
        }

        $providerId = (int) $provider['id'];

        // Get booking statistics.
        $bookingStatsStatement = $pdo->prepare("
            SELECT
                COUNT(*) AS total_bookings,
                SUM(status = 'pending') AS pending_bookings,
                SUM(status = 'accepted') AS accepted_bookings,
                SUM(status = 'in_progress') AS in_progress_bookings,
                SUM(status = 'completed') AS completed_bookings,
                SUM(status = 'rejected') AS rejected_bookings,
                SUM(status = 'cancelled') AS cancelled_bookings
            FROM bookings
            WHERE provider_id = :provider_id
        ");

        $bookingStatsStatement->execute([
            'provider_id' => $providerId
        ]);

        $bookingStats = $bookingStatsStatement->fetch(PDO::FETCH_ASSOC);

        // Get service statistics.
        $serviceStatsStatement = $pdo->prepare("
            SELECT
                COUNT(*) AS total_services,
                SUM(status = 'active') AS active_services,
                SUM(status = 'inactive') AS inactive_services
            FROM services
            WHERE provider_id = :provider_id
        ");

        $serviceStatsStatement->execute([
            'provider_id' => $providerId
        ]);

        $serviceStats = $serviceStatsStatement->fetch(PDO::FETCH_ASSOC);

        // Get published review statistics.
        $reviewStatsStatement = $pdo->prepare("
            SELECT
                COUNT(*) AS total_reviews,
                COALESCE(ROUND(AVG(rating), 1), 0) AS average_rating
            FROM reviews
            WHERE provider_id = :provider_id
              AND status = 'published'
        ");

        $reviewStatsStatement->execute([
            'provider_id' => $providerId
        ]);

        $reviewStats = $reviewStatsStatement->fetch(PDO::FETCH_ASSOC);

        // Get the latest bookings for this provider.
        $recentBookingsStatement = $pdo->prepare("
            SELECT
                b.id,
                b.booking_number,
                b.booking_date,
                b.booking_time,
                b.price,
                b.status,
                b.created_at,
                u.name AS customer_name,
                u.phone AS customer_phone,
                s.title AS service_title
            FROM bookings b
            INNER JOIN users u ON u.id = b.customer_id
            INNER JOIN services s ON s.id = b.service_id
            WHERE b.provider_id = :provider_id
            ORDER BY b.created_at DESC
            LIMIT 6
        ");

        $recentBookingsStatement->execute([
            'provider_id' => $providerId
        ]);

        $recentBookings = $recentBookingsStatement->fetchAll(PDO::FETCH_ASSOC);

        // Send the information to the overview view.
        $this->view('provider.dashboard.index', [
            'provider' => $provider,
            'bookingStats' => $bookingStats,
            'serviceStats' => $serviceStats,
            'reviewStats' => $reviewStats,
            'recentBookings' => $recentBookings,
            'pageTitle' => 'Provider Overview',
            'activePage' => 'overview'
        ]);
    }
}
