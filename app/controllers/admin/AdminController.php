
<?php

/**
 * Handles the main admin dashboard and provider applications.
 */
class AdminController extends AdminBaseController
{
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
}
