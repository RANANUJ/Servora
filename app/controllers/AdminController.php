
<?php

class AdminController extends Controller
{

    // Admin dashboard entry point.
    public function dashboard()
    {
        $this->requireAdmin();

        // For now, open the provider application review page.
        $this->redirect(
            APP_URL . '/admin/provider-applications'
        );
    }

    // Ensure only administrators can access these pages.
    private function requireAdmin()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
        }

        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            $this->redirect(APP_URL . '/dashboard');
        }
    }


    // Show pending provider applications.
    public function providerApplications()
    {
        $this->requireAdmin();

        $providerModel = new Provider();

        $applications = $providerModel->getPendingApplications();

        // Create a CSRF token for admin actions.
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('admin.providers.index', [
            'applications' => $applications,
            'csrfToken' => $_SESSION['csrf_token']
        ]);
    }


    // Show one application in detail.
    public function providerApplicationDetails()
    {
        $this->requireAdmin();

        $userId = (int) ($_GET['user_id'] ?? 0);

        if ($userId <= 0) {
            $this->redirect(APP_URL . '/admin/provider-applications');
        }

        $providerModel = new Provider();

        $application = $providerModel->findApplicationByUserId(
            $userId
        );

        if (!$application) {
            $this->redirect(APP_URL . '/admin/provider-applications');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('admin.providers.details', [
            'application' => $application,
            'csrfToken' => $_SESSION['csrf_token']
        ]);
    }


    // Approve a pending provider application.
    public function approveProviderApplication()
    {
        $this->requireAdmin();

        if (
            !Csrf::verify($_POST['csrf_token'] ?? '')
        ) {
            $this->redirect(
                APP_URL . '/admin/provider-applications'
            );
        }

        $userId = (int) ($_POST['user_id'] ?? 0);

        if ($userId <= 0) {
            $this->redirect(
                APP_URL . '/admin/provider-applications'
            );
        }

        $providerModel = new Provider();

        $approved = $providerModel->approveApplication($userId);

        $this->redirect(
            APP_URL . '/admin/provider-applications'
            . ($approved ? '?result=approved' : '?result=failed')
        );
    }


    // Reject a pending provider application.
    public function rejectProviderApplication()
    {
        $this->requireAdmin();

        if (
            !Csrf::verify($_POST['csrf_token'] ?? '')
        ) {
            $this->redirect(
                APP_URL . '/admin/provider-applications'
            );
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $reason = trim($_POST['rejection_reason'] ?? '');

        if ($userId <= 0 || $reason === '') {
            $this->redirect(
                APP_URL . '/admin/provider-applications'
                . '?result=missing'
            );
        }

        $providerModel = new Provider();

        $rejected = $providerModel->rejectApplication(
            $userId,
            $reason
        );

        $this->redirect(
            APP_URL . '/admin/provider-applications'
            . ($rejected ? '?result=rejected' : '?result=failed')
        );
    }
}
