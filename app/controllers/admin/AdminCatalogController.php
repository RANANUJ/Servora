
<?php

/**
 * Handles admin category and service management.
 */
class AdminCatalogController extends AdminBaseController
{
    /**
     * Display category management.
     */
    public function categories()
    {
        $this->requireAdmin();

        $model = new Admin();

        $this->adminPage(
            'admin.categories.index',
            'Category Management',
            'categories',
            [
                'categories' => $model->getAdminCategories(
                    trim($_GET['search'] ?? '')
                ),
                'parentCategories' => $model->getCategoryOptions(),
                'search' => trim($_GET['search'] ?? '')
            ]
        );
    }

    /**
     * Save a new or existing category.
     */
    public function saveCategory()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/categories?result=failed');
        }

        $ok = (new Admin())->saveCategory(
            (int) ($_POST['category_id'] ?? 0),
            (int) ($_POST['parent_id'] ?? 0),
            trim($_POST['name'] ?? ''),
            trim($_POST['description'] ?? ''),
            (int) ($_POST['sort_order'] ?? 0),
            trim($_POST['status'] ?? 'active')
        );

        $this->redirect(
            APP_URL . '/admin/categories?result=' .
            ($ok ? 'saved' : 'failed')
        );
    }

    /**
     * Activate or deactivate a category.
     */
    public function updateCategoryStatus()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/categories?result=failed');
        }

        $ok = (new Admin())->toggleCategoryStatus(
            (int) ($_POST['category_id'] ?? 0),
            trim($_POST['status'] ?? '')
        );

        $this->redirect(
            APP_URL . '/admin/categories?result=' .
            ($ok ? 'updated' : 'failed')
        );
    }

    /**
     * Display service management.
     */
    public function services()
    {
        $this->requireAdmin();

        $model = new Admin();

        $this->adminPage(
            'admin.services.index',
            'Service Management',
            'services',
            [
                'services' => $model->getAdminServices(
                    trim($_GET['search'] ?? ''),
                    trim($_GET['status'] ?? '')
                ),
                'search' => trim($_GET['search'] ?? ''),
                'statusFilter' => trim($_GET['status'] ?? '')
            ]
        );
    }

    /**
     * Activate or deactivate a service.
     */
    public function updateServiceStatus()
    {
        $this->requireAdmin();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(APP_URL . '/admin/services?result=failed');
        }

        $ok = (new Admin())->updateServiceStatus(
            (int) ($_POST['service_id'] ?? 0),
            trim($_POST['status'] ?? '')
        );

        $this->redirect(
            APP_URL . '/admin/services?result=' .
            ($ok ? 'updated' : 'failed')
        );
    }
}
