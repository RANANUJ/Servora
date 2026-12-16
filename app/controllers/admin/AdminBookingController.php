
<?php

/**
 * Handles admin booking and review management.
 */
class AdminBookingController extends AdminBaseController
{
    /**
     * Display booking management.
     */
    public function bookings()
    {
        $this->requireAdmin();

        $model = new Admin();

        $this->adminPage(
            'admin.bookings.index',
            'Booking Management',
            'bookings',
            [
                'bookings' => $model->getAdminBookings(
                    trim($_GET['search'] ?? ''),
                    trim($_GET['status'] ?? '')
                ),
                'search' => trim($_GET['search'] ?? ''),
                'statusFilter' => trim($_GET['status'] ?? '')
            ]
        );
    }

    /**
     * Update a booking status.
     */
    public function updateBookingStatus()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/bookings?result=failed');
        }

        $ok = (new Admin())->updateBookingStatus(
            (int) ($_POST['booking_id'] ?? 0),
            trim($_POST['status'] ?? '')
        );

        $this->redirect(
            APP_URL . '/admin/bookings?result=' .
            ($ok ? 'updated' : 'failed')
        );
    }

    /**
     * Display review management.
     */
    public function reviews()
    {
        $this->requireAdmin();

        $model = new Admin();

        $this->adminPage(
            'admin.reviews.index',
            'Review Management',
            'reviews',
            [
                'reviews' => $model->getAdminReviews(
                    trim($_GET['status'] ?? '')
                ),
                'statusFilter' => trim($_GET['status'] ?? '')
            ]
        );
    }

    /**
     * Update a review status.
     */
    public function updateReviewStatus()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/reviews?result=failed');
        }

        $ok = (new Admin())->updateReviewStatus(
            (int) ($_POST['review_id'] ?? 0),
            trim($_POST['status'] ?? '')
        );

        $this->redirect(
            APP_URL . '/admin/reviews?result=' .
            ($ok ? 'updated' : 'failed')
        );
    }
}
