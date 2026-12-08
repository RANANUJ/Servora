
<?php

class AuthController extends Controller
{
    /**
     * Load main categories and their subcategories.
     *
     * Subcategories are only used to display examples in the
     * registration form. Providers select a main category only.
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
     * Display the login and registration page.
     */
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

public function register()
{
    $mainCategories = $this->loadMainCategories();

    $this->view('auth.index', [
        'mainCategories' => $mainCategories,
        'activeTab' => 'register'
    ]);
}
    /**
     * Process customer or provider registration.
     */
    public function registerSubmit()
    {
        // Verify CSRF security token.
        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            return $this->json([
                'success' => false,
                'message' => 'Your session expired. Please refresh the page and try again.'
            ], 419);
        }

        // Read common registration fields.
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Read selected account type.
        $role = $_POST['account_type'] ?? '';

        // Only customer and provider accounts can register publicly.
        if (!in_array($role, ['customer', 'provider'], true)) {
            return $this->json([
                'success' => false,
                'message' => 'Please select a valid account type.'
            ], 422);
        }

        // Validate name.
        if (
            !preg_match(
                "/^[\p{L}][\p{L}\s.'-]{1,49}$/u",
                $name
            )
        ) {
            return $this->json([
                'success' => false,
                'message' => 'Name must contain 2 to 50 characters and use valid letters.'
            ], 422);
        }

        // Validate email.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json([
                'success' => false,
                'message' => 'Please enter a valid email address.'
            ], 422);
        }

        // Validate Indian mobile number.
        if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
            return $this->json([
                'success' => false,
                'message' => 'Please enter a valid 10-digit Indian mobile number.'
            ], 422);
        }

        // Validate password strength.
        $passwordIsStrong =
            strlen($password) >= 8 &&
            strlen($password) <= 64 &&
            preg_match('/[a-z]/', $password) &&
            preg_match('/[A-Z]/', $password) &&
            preg_match('/[0-9]/', $password) &&
            preg_match('/[^a-zA-Z0-9]/', $password);

        if (!$passwordIsStrong) {
            return $this->json([
                'success' => false,
                'message' => 'Password must be 8–64 characters and contain uppercase, lowercase, a number, and a special character.'
            ], 422);
        }

        // Confirm password.
        if ($password !== $confirmPassword) {
            return $this->json([
                'success' => false,
                'message' => 'Passwords do not match.'
            ], 422);
        }

        // Get database connection.
        global $pdo;

        // Check whether email is already registered.
        $userModel = new User();

        if ($userModel->findByEmail($email)) {
            return $this->json([
                'success' => false,
                'message' => 'This email address is already registered.'
            ], 422);
        }

        // Check whether phone number is already registered.
        $phoneStatement = $pdo->prepare(
            "SELECT id FROM users WHERE phone = :phone LIMIT 1"
        );

        $phoneStatement->execute([
            'phone' => $phone
        ]);

        if ($phoneStatement->fetch()) {
            return $this->json([
                'success' => false,
                'message' => 'This mobile number is already registered.'
            ], 422);
        }

        // Provider application fields.
        $mainCategoryId = null;
        $businessName = '';
        $description = '';
        $address = '';
        $city = '';
        $state = '';
        $pincode = '';

        // Validate provider-specific information.
        if ($role === 'provider') {

            // IMPORTANT:
            // The form must use name="main_category_id".
            $mainCategoryId = (int) (
                $_POST['main_category_id'] ?? 0
            );

            $businessName = trim(
                $_POST['business_name'] ?? ''
            );

            $description = trim(
                $_POST['description'] ?? ''
            );

            $address = trim(
                $_POST['address'] ?? ''
            );

            $city = trim(
                $_POST['city'] ?? ''
            );

            $state = trim(
                $_POST['state'] ?? ''
            );

            $pincode = trim(
                $_POST['pincode'] ?? ''
            );

            // Load main categories from database.
            $categoryModel = new Category();

            $mainCategories = $categoryModel->getMainCategories();

            // Confirm that the selected ID is a main category.
            $validMainCategory = false;

            foreach ($mainCategories as $category) {
                if ((int) $category['id'] === $mainCategoryId) {
                    $validMainCategory = true;
                    break;
                }
            }

            if (!$validMainCategory) {
                return $this->json([
                    'success' => false,
                    'message' => 'Please select a valid main service category.'
                ], 422);
            }

            // Validate business name.
            if (
                $businessName === '' ||
                mb_strlen($businessName) > 150
            ) {
                return $this->json([
                    'success' => false,
                    'message' => 'Please enter a business name with a maximum of 150 characters.'
                ], 422);
            }

            // Validate business description.
            if (
                mb_strlen($description) < 30 ||
                mb_strlen($description) > 2000
            ) {
                return $this->json([
                    'success' => false,
                    'message' => 'Business description must contain 30 to 2000 characters.'
                ], 422);
            }

            // Validate address.
            if (
                $address === '' ||
                mb_strlen($address) > 255
            ) {
                return $this->json([
                    'success' => false,
                    'message' => 'Please enter a valid business address.'
                ], 422);
            }

            // Validate city and state.
            if (
                $city === '' ||
                mb_strlen($city) > 100 ||
                $state === '' ||
                mb_strlen($state) > 100
            ) {
                return $this->json([
                    'success' => false,
                    'message' => 'Please enter a valid city and state.'
                ], 422);
            }

            // Validate Indian pincode.
            if (!preg_match('/^[0-9]{6}$/', $pincode)) {
                return $this->json([
                    'success' => false,
                    'message' => 'Pincode must contain exactly 6 digits.'
                ], 422);
            }
        }

        // Create user and provider application in one transaction.
        try {
            $pdo->beginTransaction();

            // Create user account.
            $userId = $userModel->create(
                $name,
                $email,
                $phone,
                $password,
                $role
            );

            if (!$userId) {
                throw new Exception(
                    'User account could not be created.'
                );
            }

            // Create provider application if this is a provider.
            if ($role === 'provider') {

                $providerModel = new Provider();

                $applicationCreated = $providerModel->createApplication(
                    $userId,
                    $mainCategoryId,
                    $businessName,
                    $description,
                    $address,
                    $city,
                    $state,
                    $pincode
                );

                if (!$applicationCreated) {
                    throw new Exception(
                        'Provider application could not be created.'
                    );
                }
            }



// Notify admins about new platform registrations.
$notificationModel = new Notification();

if ($role === 'customer') {

    $notificationModel->notifyAdmins(
        'New Customer Registered',
        $name . ' registered as a new customer.'
    );

} elseif ($role === 'provider') {

    $notificationModel->notifyAdmins(
        'New Provider Application',
        $businessName . ' submitted a provider application for admin approval.'
    );
}

            // Save changes.
            $pdo->commit();

            // Return success response.
            return $this->json([
                'success' => true,
                'message' => $role === 'provider'
                    ? 'Your provider application has been submitted. Please log in to check its status.'
                    : 'Your customer account has been created successfully.',
                'redirect' => APP_URL . '/login'
            ]);

        } catch (Throwable $e) {

            // Undo database changes if registration fails.
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                'Registration error: ' . $e->getMessage()
            );

            return $this->json([
                'success' => false,
                'message' => 'Registration could not be completed. Please try again.'
            ], 500);
        }
    }


    /**
     * Process login.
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
