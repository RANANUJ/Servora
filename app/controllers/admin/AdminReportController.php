
<?php

/**
 * Handles admin contact messages and reports.
 */
class AdminReportController extends AdminBaseController
{
    /**
     * Display contact messages.
     */
    public function messages()
    {
        $this->requireAdmin();

        $model = new Admin();

        $this->adminPage(
            'admin.messages.index',
            'Contact Messages',
            'messages',
            [
                'messages' => $model->getAdminMessages(
                    trim($_GET['search'] ?? ''),
                    trim($_GET['status'] ?? '')
                ),
                'search' => trim($_GET['search'] ?? ''),
                'statusFilter' => trim($_GET['status'] ?? '')
            ]
        );
    }

    /**
     * Update a contact message status.
     */
    public function updateMessageStatus()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/messages?result=failed');
        }

        $ok = (new Admin())->updateMessageStatus(
            (int) ($_POST['message_id'] ?? 0),
            trim($_POST['status'] ?? '')
        );

        $this->redirect(
            APP_URL . '/admin/messages?result=' .
            ($ok ? 'updated' : 'failed')
        );
    }

    /**
     * Display reports and analytics.
     */
    public function reports()
    {
        $this->requireAdmin();

        $this->adminPage(
            'admin.reports.index',
            'Reports & Analytics',
            'reports',
            [
                'reports' => (new Admin())->getAdminReports()
            ]
        );
    }
}
