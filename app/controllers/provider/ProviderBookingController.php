
<?php

/**
 * Handles provider customer bookings.
 *
 * Includes booking listing, booking details and status updates.
 */
class ProviderBookingController extends ProviderBaseController
{
    /**
     * Display all bookings belonging to the logged-in provider.
     */
    public function bookings()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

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

    /**
     * Display details of one booking belonging to this provider.
     */
    public function bookingDetails()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        $bookingId = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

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
            $_SESSION['booking_error'] =
                'The requested booking could not be found.';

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

    /**
     * Accept, reject, start or complete a booking.
     */
    public function updateBookingStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/bookings');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $_SESSION['booking_error'] =
                'Your session expired. Please refresh and try again.';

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

        // Only allow valid booking status transitions.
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
            $_SESSION['booking_error'] =
                'This booking cannot be moved to the selected status.';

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
            $_SESSION['booking_error'] =
                'Unable to update the booking. Please try again.';

            $this->redirect(
                APP_URL . '/provider/bookings/details?id=' . $bookingId
            );
            return;
        }

        $_SESSION['booking_message'] =
            'Booking status updated successfully.';

        $this->redirect(
            APP_URL . '/provider/bookings/details?id=' . $bookingId
        );
    }
}
