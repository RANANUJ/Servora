
<?php

class ProviderApplicationController extends Controller
{
    /**
     * Ensure that the user can access provider application pages.
     */
    private function requireApplicationUser()
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
        }

        if (($_SESSION['user_role'] ?? '') === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
        }
    }


    /**
     * Display application status.
     */
    public function status()
    {
        $this->requireApplicationUser();

        $providerModel = new Provider();

        $provider = $providerModel->findByUserId(
            $_SESSION['user_id']
        );

        if (!$provider) {
            $this->view('provider.application.status', [
                'provider' => null,
                'message' => 'No provider application was found for your account.'
            ]);

            return;
        }

        $this->view('provider.application.status', [
            'provider' => $provider,
            'message' => ''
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
        }

        $this->renderEditForm($provider);
    }


    /**
     * Save and resubmit the rejected application.
     */
    public function update()
    {
        $this->requireApplicationUser();

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->redirect(
                APP_URL . '/provider/application/edit?error=csrf'
            );
        }

        $providerModel = new Provider();

        $provider = $providerModel->findByUserId(
            $_SESSION['user_id']
        );

        // Prevent editing an application that is no longer rejected.
        if (
            !$provider ||
            ($provider['application_status'] ?? '') !== 'rejected'
        ) {
            $this->redirect(APP_URL . '/provider/application/status');
        }

        $mainCategoryId = (int) ($_POST['main_category_id'] ?? 0);
        $subcategoryId = (int) ($_POST['subcategory_id'] ?? 0);

        $businessName = trim($_POST['business_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        $resubmissionNote = trim($_POST['resubmission_note'] ?? '');

        $oldInput = [
            'main_category_id' => $mainCategoryId,
            'subcategory_id' => $subcategoryId,
            'business_name' => $businessName,
            'description' => $description,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'pincode' => $pincode,
            'resubmission_note' => $resubmissionNote
        ];

        $errors = [];

        $categoryModel = new Category();

        // Validate the main category.
        $mainCategory = $categoryModel->findMainCategoryById(
            $mainCategoryId
        );

        if (!$mainCategory) {
            $errors[] = 'Please select a valid main category.';
        }

        // Validate that the subcategory belongs to the selected main category.
        if (
            $mainCategoryId <= 0 ||
            $subcategoryId <= 0 ||
            !$categoryModel->subcategoryBelongsToParent(
                $subcategoryId,
                $mainCategoryId
            )
        ) {
            $errors[] = 'Please select a valid service subcategory.';
        }

        if ($businessName === '' || strlen($businessName) > 150) {
            $errors[] = 'Business name is required and must not exceed 150 characters.';
        }

        if (strlen($description) < 30 || strlen($description) > 2000) {
            $errors[] = 'Description must contain between 30 and 2000 characters.';
        }

        if ($address === '') {
            $errors[] = 'Business address is required.';
        }

        if ($city === '') {
            $errors[] = 'City is required.';
        }

        if ($state === '') {
            $errors[] = 'State is required.';
        }

        if (!preg_match('/^[0-9]{6}$/', $pincode)) {
            $errors[] = 'Please enter a valid 6-digit PIN code.';
        }

        if (strlen($resubmissionNote) < 20 || strlen($resubmissionNote) > 2000) {
            $errors[] = 'Additional information must contain between 20 and 2000 characters.';
        }

        // Redisplay the form if validation fails.
        if (!empty($errors)) {
            $this->renderEditForm($provider, $oldInput, $errors);
            return;
        }

        // Save the changes and submit the application again.
        $resubmitted = $providerModel->resubmitApplication(
            $_SESSION['user_id'],
            $subcategoryId,
            $businessName,
            $description,
            $address,
            $city,
            $state,
            $pincode,
            $resubmissionNote
        );

        if (!$resubmitted) {
            $errors[] = 'Your application could not be resubmitted. Please try again.';

            $this->renderEditForm($provider, $oldInput, $errors);
            return;
        }

        $this->redirect(
            APP_URL . '/provider/application/status?result=resubmitted'
        );
    }


    /**
     * Load the edit form with categories and previous application details.
     */
    private function renderEditForm($provider, $oldInput = [], $errors = [])
    {
        $categoryModel = new Category();

        $categories = $categoryModel->getMainCategories();

        // Find the main category for the previously selected subcategory.
        $mainCategory = $categoryModel->findMainCategoryBySubcategoryId(
            $provider['category_id']
        );

        $selectedMainCategoryId = (int) (
            $oldInput['main_category_id']
            ?? ($mainCategory['id'] ?? 0)
        );

        $subcategories = $selectedMainCategoryId > 0
            ? $categoryModel->getSubcategories($selectedMainCategoryId)
            : [];

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('provider.application.edit', [
            'provider' => $provider,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'selectedMainCategoryId' => $selectedMainCategoryId,
            'oldInput' => $oldInput,
            'errors' => $errors,
            'csrfToken' => $_SESSION['csrf_token']
        ]);
    }
}
