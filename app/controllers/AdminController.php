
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
     * Admin Dashboard Overview
     */
    public function dashboard()
    {
        $this->requireAdmin();

        $adminModel = new Admin();

        $stats = $adminModel->getDashboardStats();
        $recentBookings = $adminModel->getRecentBookings(5);
        $recentApplications = $adminModel->getRecentApplications(5);

        $this->view('admin.dashboard', [
            'pageTitle' => 'Dashboard Overview',
            'activePage' => 'overview',
            'stats' => $stats,
            'recentBookings' => $recentBookings,
            'recentApplications' => $recentApplications
        ]);
    }


    /**
     * Display pending provider applications
     */
    public function providerApplications()
    {
        $this->requireAdmin();

        $providerModel = new Provider();

        $applications = $providerModel->getPendingApplications();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('admin.providers.index', [
            'pageTitle' => 'Provider Applications',
            'activePage' => 'applications',
            'applications' => $applications,
            'csrfToken' => $_SESSION['csrf_token']
        ]);
    }


    /**
     * Display one provider application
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

        if (
            !$application ||
            ($application['application_status'] ?? '') !== 'pending'
        ) {
            $this->redirect(APP_URL . '/admin/provider-applications');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('admin.providers.details', [
            'pageTitle' => 'Review Provider Application',
            'activePage' => 'applications',
            'application' => $application,
            'csrfToken' => $_SESSION['csrf_token']
        ]);
    }


    /**
     * Approve a provider application
     */
    public function approveProviderApplication()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/provider-applications');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);

        if ($userId <= 0) {
            $this->redirect(APP_URL . '/admin/provider-applications');
        }

        $providerModel = new Provider();

        $approved = $providerModel->approveApplication($userId);

        $this->redirect(
            APP_URL . '/admin/provider-applications' .
            ($approved ? '?result=approved' : '?result=failed')
        );
    }


    /**
     * Reject a provider application
     */
    public function rejectProviderApplication()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/provider-applications');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $reason = trim($_POST['rejection_reason'] ?? '');

        if ($userId <= 0 || $reason === '') {
            $this->redirect(
                APP_URL . '/admin/provider-applications?result=missing'
            );
        }

        $providerModel = new Provider();

        $rejected = $providerModel->rejectApplication($userId, $reason);

        $this->redirect(
            APP_URL . '/admin/provider-applications' .
            ($rejected ? '?result=rejected' : '?result=failed')
        );
    }
}
