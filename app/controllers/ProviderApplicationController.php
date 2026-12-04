
<?php

class ProviderApplicationController extends Controller
{
    /**
     * Check whether the current user can access application pages.
     */
    private function requireApplicationUser()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
            exit;
        }

        if (($_SESSION['user_role'] ?? '') === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
            exit;
        }
    }


    /**
     * Display provider application status.
     */
    public function status()
    {
        $this->requireApplicationUser();

        $providerModel = new Provider();

        $provider = $providerModel->findByUserId(
            $_SESSION['user_id']
        );

        $message = '';

        if (!$provider) {
            $message = 'No provider application was found for your account.';
        }

        if (
            isset($_GET['result']) &&
            $_GET['result'] === 'resubmitted'
        ) {
            $message = 'Your updated application has been submitted successfully. Please wait for admin review.';
        }

        $this->view('provider.application.status', [
            'provider' => $provider,
            'message' => $message
        ]);
    }


    /**
     * Display the rejected application editing form.
     */
    public function edit()
    {
        $this->requireApplicationUser();

        $providerModel = new Provider();

        $provider = $providerModel->findByUserId(
            $_SESSION['user_id']
        );

        // Only rejected applications can be edited.
        if (
            !$provider ||
            ($provider['application_status'] ?? '') !== 'rejected'
        ) {
            $this->redirect(APP_URL . '/provider/application/status');
            exit;
        }

        $this->renderEditForm($provider);
    }


    /**
     * Update and resubmit a rejected provider application.
     */
    public function update()
    {
        $this->requireApplicationUser();

        // Only POST requests are allowed.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/application/status');
            exit;
        }

        $providerModel = new Provider();

        $provider = $providerModel->findByUserId(
            $_SESSION['user_id']
        );

        // Verify that the application exists and is rejected.
        if (
            !$provider ||
            ($provider['application_status'] ?? '') !== 'rejected'
        ) {
            $this->redirect(APP_URL . '/provider/application/status');
            exit;
        }

        // Verify CSRF token.
        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {

            $this->renderEditForm(
                $provider,
                $_POST,
                ['Your session security token is invalid. Please try again.']
            );

            return;
        }


        // Collect form data.
        // Only the MAIN CATEGORY is required.
        $mainCategoryId = (int) ($_POST['main_category_id'] ?? 0);

        $businessName = trim($_POST['business_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        $resubmissionNote = trim($_POST['resubmission_note'] ?? '');


        // Preserve submitted values if validation fails.
        $oldInput = [
            'main_category_id' => $mainCategoryId,
            'business_name' => $businessName,
            'description' => $description,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'pincode' => $pincode,
            'resubmission_note' => $resubmissionNote
        ];


        // Validation.
        $errors = [];

        $categoryModel = new Category();

        // Validate the selected MAIN CATEGORY.
        $mainCategory = $categoryModel->findMainCategoryById(
            $mainCategoryId
        );

        if (!$mainCategory) {
            $errors[] = 'Please select a valid main category.';
        }

        // Business name validation.
        if (
            $businessName === '' ||
            strlen($businessName) > 150
        ) {
            $errors[] = 'Business name is required and must not exceed 150 characters.';
        }

        // Description validation.
        if (
            strlen($description) < 30 ||
            strlen($description) > 2000
        ) {
            $errors[] = 'Description must contain between 30 and 2000 characters.';
        }

        // Address validation.
        if ($address === '') {
            $errors[] = 'Business address is required.';
        }

        // City validation.
        if ($city === '') {
            $errors[] = 'City is required.';
        }

        // State validation.
        if ($state === '') {
            $errors[] = 'State is required.';
        }

        // Pincode validation.
        if (!preg_match('/^[0-9]{6}$/', $pincode)) {
            $errors[] = 'Please enter a valid 6-digit PIN code.';
        }

        // Resubmission explanation validation.
        if (
            strlen($resubmissionNote) < 20 ||
            strlen($resubmissionNote) > 2000
        ) {
            $errors[] = 'Additional information must contain between 20 and 2000 characters.';
        }


        // Return to the form if validation fails.
        if (!empty($errors)) {

            $this->renderEditForm(
                $provider,
                $oldInput,
                $errors
            );

            return;
        }


        // Resubmit the application.
        // IMPORTANT: Pass mainCategoryId, NOT a subcategory ID.
        $resubmitted = $providerModel->resubmitApplication(
            $_SESSION['user_id'],
            $mainCategoryId,
            $businessName,
            $description,
            $address,
            $city,
            $state,
            $pincode,
            $resubmissionNote
        );


        // Handle database update failure.
        if (!$resubmitted) {

            $errors[] = 'Your application could not be resubmitted. Please try again.';

            $this->renderEditForm(
                $provider,
                $oldInput,
                $errors
            );

            return;
        }


        // Redirect after successful resubmission.
        $this->redirect(
            APP_URL . '/provider/application/status?result=resubmitted'
        );

        exit;
    }


    /**
     * Load the provider application edit form.
     */
    private function renderEditForm(
        $provider,
        $oldInput = [],
        $errors = []
    ) {
        $categoryModel = new Category();

        // Load only main categories.
        $categories = $categoryModel->getMainCategories();

        // The provider_profiles.category_id now stores a main category ID.
        $selectedMainCategoryId = (int) (
            $oldInput['main_category_id']
            ?? $provider['category_id']
            ?? 0
        );

        // Generate CSRF token.
        $csrfToken = Csrf::token();

        // Display the edit form.
        $this->view('provider.application.edit', [
            'provider' => $provider,
            'categories' => $categories,
            'selectedMainCategoryId' => $selectedMainCategoryId,
            'oldInput' => $oldInput,
            'errors' => $errors,
            'csrfToken' => $csrfToken
        ]);
    }
}
