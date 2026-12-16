
<?php

/**
 * Handles administrator user and provider management.
 */
class AdminUserController extends AdminBaseController
{
    /**
     * Display User Management.
     */
    public function users()
    {
        $this->requireAdmin();

        $search = trim($_GET['search'] ?? '');
        $role = trim($_GET['role'] ?? '');
        $status = trim($_GET['status'] ?? '');

        // Ignore unsupported filter values.
        if (!in_array($role, ['', 'customer', 'provider', 'admin'], true)) {
            $role = '';
        }

        if (!in_array($status, ['', 'active', 'suspended'], true)) {
            $status = '';
        }

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 20;

        $adminModel = new Admin();

        $totalUsers = $adminModel->countUsers(
            $search,
            $role,
            $status
        );

        $totalPages = max(1, (int) ceil($totalUsers / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $users = $adminModel->getUsers(
            $search,
            $role,
            $status,
            $perPage,
            ($page - 1) * $perPage
        );

        $this->view('admin.users.index', [
            'pageTitle' => 'User Management',
            'activePage' => 'users',
            'users' => $users,
            'search' => $search,
            'roleFilter' => $role,
            'statusFilter' => $status,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalUsers' => $totalUsers,
            'csrfToken' => Csrf::token()
        ]);
    }

    /**
     * Activate or suspend a user account.
     */
    public function updateUserStatus()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/users?result=failed');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $status = trim($_POST['status'] ?? '');

        if (
            $userId <= 0 ||
            !in_array($status, ['active', 'suspended'], true)
        ) {
            $this->redirect(APP_URL . '/admin/users?result=failed');
        }

        $updated = (new Admin())->updateUserStatus(
            $userId,
            $status,
            (int) $_SESSION['user_id']
        );

        $result = $updated ? 'updated' : 'failed';

        $this->redirect(APP_URL . '/admin/users?result=' . $result);
    }

    /**
     * Display provider management.
     */
    public function providers()
    {
        $this->requireAdmin();

        $model = new Admin();

        $this->adminPage(
            'admin.providers.manage',
            'Provider Management',
            'providers',
            [
                'providers' => $model->getManagedProviders(
                    trim($_GET['search'] ?? ''),
                    trim($_GET['status'] ?? '')
                ),
                'search' => trim($_GET['search'] ?? ''),
                'statusFilter' => trim($_GET['status'] ?? '')
            ]
        );
    }

    /**
     * Activate or suspend a provider account.
     */
    public function updateProviderStatus()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/providers?result=failed');
        }

        $ok = (new Admin())->updateProviderStatus(
            (int) ($_POST['provider_id'] ?? 0),
            trim($_POST['status'] ?? '')
        );

        $this->redirect(
            APP_URL . '/admin/providers?result=' .
            ($ok ? 'updated' : 'failed')
        );
    }
}
