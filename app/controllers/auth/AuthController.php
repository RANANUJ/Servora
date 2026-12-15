
<?php

class AuthController extends Controller
{
    /**
     * Load main categories and their subcategories.
     */
    private function loadMainCategories()
    {
        $categoryModel = new Category();

        $mainCategories = $categoryModel->getMainCategories();

        foreach ($mainCategories as &$category) {
            $category['subcategories'] = $categoryModel->getSubcategories(
                $category['id']
            );
        }

        unset($category);

        return $mainCategories;
    }

    /**
     * Display login screen.
     */
    public function login()
    {
        $mainCategories = $this->loadMainCategories();

        $this->view('auth.index', [
            'mainCategories' => $mainCategories,
            'activeTab' => 'login'
        ]);
    }

    /**
     * Display registration screen.
     */
    public function register()
    {
        $mainCategories = $this->loadMainCategories();

        $this->view('auth.index', [
            'mainCategories' => $mainCategories,
            'activeTab' => 'register'
        ]);
    }

    /**
     * Process login form submission.
     */
    public function loginSubmit()
    {
        // Verify CSRF token.
        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid security token. Please refresh the page.'
            ], 403);
        }

        // Read login fields.
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        // Validate email.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json([
                'success' => false,
                'message' => 'Please enter a valid email address.'
            ], 422);
        }

        // Validate password.
        if ($password === '') {
            return $this->json([
                'success' => false,
                'message' => 'Please enter your password.'
            ], 422);
        }

        // Find account.
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        // Verify email and password.
        if (
            !$user ||
            !password_verify($password, $user['password'])
        ) {
            return $this->json([
                'success' => false,
                'message' => 'Incorrect email or password.'
            ], 401);
        }

        // Check account status.
        if ($user['status'] !== 'active') {
            return $this->json([
                'success' => false,
                'message' => 'Your account is suspended. Please contact support.'
            ], 403);
        }

        // Require email verification for customers and providers.
        // Admin login behavior remains unchanged.
        if (
            in_array($user['role'], ['customer', 'provider'], true) &&
            empty($user['email_verified_at'])
        ) {
            return $this->json([
                'success' => false,
                'message' => 'Please verify your email address before logging in. Check your inbox for the verification link.'
            ], 403);
        }

        // Regenerate session ID.
        session_regenerate_id(true);

        // Store authenticated user details.
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        // Admin goes to admin dashboard.
        if ($user['role'] === 'admin') {
            return $this->json([
                'success' => true,
                'redirect' => APP_URL . '/admin/dashboard'
            ]);
        }

        // Check provider application.
        $providerModel = new Provider();

        $provider = $providerModel->findByUserId(
            $user['id']
        );

        // Provider account.
        if ($user['role'] === 'provider') {

            // Missing provider application.
            if (!$provider) {
                return $this->json([
                    'success' => true,
                    'redirect' => APP_URL . '/provider/application/status'
                ]);
            }

            // Pending application.
            if ($provider['application_status'] === 'pending') {
                return $this->json([
                    'success' => true,
                    'redirect' => APP_URL . '/provider/application/status'
                ]);
            }

            // Rejected application.
            if ($provider['application_status'] === 'rejected') {
                return $this->json([
                    'success' => true,
                    'redirect' => APP_URL . '/provider/application/status'
                ]);
            }

            // Approved and active provider.
            if (
                $provider['application_status'] === 'approved' &&
                $provider['status'] === 'active'
            ) {
                return $this->json([
                    'success' => true,
                    'redirect' => APP_URL . '/provider/dashboard'
                ]);
            }

            // Other provider states.
            return $this->json([
                'success' => true,
                'redirect' => APP_URL . '/provider/application/status'
            ]);
        }

        // Customer account.
        return $this->json([
            'success' => true,
            'redirect' => APP_URL . '/dashboard'
        ]);
    }
}
