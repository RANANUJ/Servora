
<?php

class RegistrationController extends Controller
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
        $role = $_POST['account_type'] ?? '';

        // Only customer and provider accounts can register publicly.
        if (!in_array($role, ['customer', 'provider'], true)) {
            return $this->json([
                'success' => false,
                'message' => 'Please select a valid account type.'
            ], 422);
        }

        // Validate name.
        if (!preg_match("/^[\p{L}][\p{L}\s.'-]{1,49}$/u", $name)) {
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

        // Initialize provider application fields.
        $mainCategoryId = null;
        $businessName = '';
        $description = '';
        $address = '';
        $city = '';
        $state = '';
        $pincode = '';

        // Validate provider-specific information.
        if ($role === 'provider') {
            $mainCategoryId = (int) ($_POST['main_category_id'] ?? 0);
            $businessName = trim($_POST['business_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $city = trim($_POST['city'] ?? '');
            $state = trim($_POST['state'] ?? '');
            $pincode = trim($_POST['pincode'] ?? '');

            // Confirm that the selected ID is a main category.
            $categoryModel = new Category();
            $mainCategories = $categoryModel->getMainCategories();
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
            if ($businessName === '' || mb_strlen($businessName) > 150) {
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
            if ($address === '' || mb_strlen($address) > 255) {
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

        $verificationToken = null;
        $userId = null;

        // Create user and provider application in one transaction.
        try {
            $pdo->beginTransaction();

            // Create user account.
            // New accounts remain unverified until the email link is used.
            $userId = $userModel->create(
                $name,
                $email,
                $phone,
                $password,
                $role
            );

            if (!$userId) {
                throw new Exception('User account could not be created.');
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

            // Generate and save the email verification token.
            $verificationToken = $userModel->createEmailVerificationToken(
                $userId
            );

            if (!$verificationToken) {
                throw new Exception(
                    'Email verification token could not be created.'
                );
            }

            // Preserve existing admin notifications.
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

            // Commit account, application and token.
            $pdo->commit();

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Registration error: ' . $e->getMessage());

            return $this->json([
                'success' => false,
                'message' => 'Registration could not be completed. Please try again.'
            ], 500);
        }

        // Send the verification email after the transaction commits.
        try {
            $verificationUrl = APP_URL
                . '/email/verify?token='
                . urlencode($verificationToken);

            $safeName = htmlspecialchars(
                $name,
                ENT_QUOTES,
                'UTF-8'
            );

            $safeVerificationUrl = htmlspecialchars(
                $verificationUrl,
                ENT_QUOTES,
                'UTF-8'
            );

            $htmlBody = '
                <div style="font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:30px;color:#0E1A30;">
                    <h2 style="color:#D21216;">Welcome to Servora!</h2>

                    <p>Hello ' . $safeName . ',</p>

                    <p>Thank you for registering with Servora.</p>

                    <p>Please verify your email address by clicking the button below:</p>

                    <p style="margin:30px 0;">
                        <a href="' . $safeVerificationUrl . '"
                           style="display:inline-block;padding:13px 24px;background:#D21216;color:#FFFFFF;text-decoration:none;border-radius:6px;font-weight:bold;">
                            Verify Email Address
                        </a>
                    </p>

                    <p>This verification link expires in 24 hours.</p>

                    <p>If you did not create this account, you can ignore this email.</p>

                    <hr style="border:none;border-top:1px solid #E3E6EA;margin:25px 0;">

                    <p style="font-size:12px;color:#77808D;">
                        Servora - Your Everyday Tasks, Handled by Experts.
                    </p>
                </div>
            ';

            $plainBody =
                "Hello {$name},\n\n"
                . "Thank you for registering with Servora.\n\n"
                . "Verify your email address using this link:\n"
                . $verificationUrl
                . "\n\nThis link expires in 24 hours.";

            $mailService = new MailService();

            $emailSent = $mailService->send(
                $email,
                $name,
                'Verify your Servora email address',
                $htmlBody,
                $plainBody
            );

        } catch (Throwable $e) {
            error_log('Verification email error: ' . $e->getMessage());
            $emailSent = false;
        }

        // The account exists even if the email provider temporarily fails.
        // The resend-verification feature will allow another email to be sent.
        if (!$emailSent) {
            return $this->json([
                'success' => true,
                'email_sent' => false,
                'message' => 'Your account was created, but the verification email could not be sent. Please try again later.'
            ]);
        }

        return $this->json([
            'success' => true,
            'email_sent' => true,
            'message' => 'Your account has been created. Please check your email and verify your email address before logging in.',
            'role' => $role
        ]);
    }
}
