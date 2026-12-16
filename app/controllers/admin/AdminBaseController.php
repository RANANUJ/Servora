
<?php

/**
 * Shared base controller for all admin sections.
 *
 * Provides common admin authentication and page-rendering
 * functionality to the individual admin controllers.
 */
class AdminBaseController extends Controller
{
    /**
     * Check whether the logged-in user is an administrator.
     */
    protected function requireAdmin()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
        }

        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            $this->redirect(APP_URL . '/dashboard');
        }
    }

    /**
     * Render an admin page with common layout data.
     *
     * @param string $view   View name using dot notation.
     * @param string $title  Page title.
     * @param string $active Active sidebar menu item.
     * @param array  $data   Additional data for the view.
     */
    protected function adminPage($view, $title, $active, $data = [])
    {
        $this->requireAdmin();

        $data['pageTitle'] = $title;
        $data['activePage'] = $active;
        $data['csrfToken'] = Csrf::token();

        $this->view($view, $data);
    }
}
