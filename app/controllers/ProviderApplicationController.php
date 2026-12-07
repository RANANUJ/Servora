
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

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/application/status');
            exit;
        }

        $providerModel = new Provider();

        $provider = $providerModel->findByUserId(
            $_SESSION['user_id']
        );

        if (
            !$provider ||
            ($provider['application_status'] ?? '') !== 'rejected'
        ) {
            $this->redirect(APP_URL . '/provider/application/status');
            exit;
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            $this->renderEditForm(
                $provider,
                $_POST,
                ['Your session security token is invalid. Please try again.']
            );
            return;
        }

        // Collect form data.
        $mainCategoryId = (int) ($_POST['main_category_id'] ?? 0);

        $businessName = trim($_POST['business_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $address = trim($_POST['address'] ?? '');

        $stateId = (int) ($_POST['state_id'] ?? 0);
        $districtId = (int) ($_POST['district_id'] ?? 0);
        $postOfficeId = (int) ($_POST['post_office_id'] ?? 0);

        $locationModel = new Location();

        $selectedLocation = $locationModel->resolveSelection(
            $stateId,
            $districtId,
            $postOfficeId
        );

        $city = $selectedLocation
            ? trim($selectedLocation['office_name'])
            : '';

        $state = $selectedLocation
            ? trim($selectedLocation['state_name'])
            : '';

        $pincode = $selectedLocation
            ? trim($selectedLocation['pincode'])
            : '';

        $resubmissionNote = trim(
            $_POST['resubmission_note'] ?? ''
        );

        // Preserve submitted values if validation fails.
        $oldInput = [
            'main_category_id' => $mainCategoryId,
            'business_name' => $businessName,
            'description' => $description,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'pincode' => $pincode,
            'state_id' => $stateId,
            'district_id' => $districtId,
            'post_office_id' => $postOfficeId,
            'resubmission_note' => $resubmissionNote
        ];

        // Validate form data.
        $errors = [];

        $categoryModel = new Category();

        $mainCategory = $categoryModel->findMainCategoryById(
            $mainCategoryId
        );

        if (!$mainCategory) {
            $errors[] = 'Please select a valid main category.';
        }

        if (
            $businessName === '' ||
            strlen($businessName) > 150
        ) {
            $errors[] = 'Business name is required and must not exceed 150 characters.';
        }

        if (
            strlen($description) < 30 ||
            strlen($description) > 2000
        ) {
            $errors[] = 'Description must contain between 30 and 2000 characters.';
        }

        if ($address === '') {
            $errors[] = 'Business address is required.';
        }

        if (!$selectedLocation) {
            $errors[] = 'Please select a valid state, district and city/area from the location lists.';
        } elseif (
            $city === '' || strlen($city) > 100 ||
            $state === '' || strlen($state) > 100 ||
            !preg_match('/^[0-9]{6}$/', $pincode)
        ) {
            $errors[] = 'The selected location does not contain valid address details. Please choose it again.';
        }

        if (
            strlen($resubmissionNote) < 20 ||
            strlen($resubmissionNote) > 2000
        ) {
            $errors[] = 'Additional information must contain between 20 and 2000 characters.';
        }

        if (!empty($errors)) {
            $this->renderEditForm(
                $provider,
                $oldInput,
                $errors
            );
            return;
        }

        // Resubmit using the selected MAIN CATEGORY.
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

        if (!$resubmitted) {
            $errors[] = 'Your application could not be resubmitted. Please try again.';

            $this->renderEditForm(
                $provider,
                $oldInput,
                $errors
            );
            return;
        }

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

        $categories = $categoryModel->getMainCategories();

        $selectedMainCategoryId = (int) (
            $oldInput['main_category_id']
            ?? $provider['category_id']
            ?? 0
        );

        // Restore previous location selection when possible.
        $locationSelection = [
            'state_id' => (int) ($oldInput['state_id'] ?? 0),
            'district_id' => (int) ($oldInput['district_id'] ?? 0),
            'post_office_id' => (int) ($oldInput['post_office_id'] ?? 0)
        ];

        if (
            !$locationSelection['state_id'] ||
            !$locationSelection['district_id'] ||
            !$locationSelection['post_office_id']
        ) {
            $existingSelection = (new Location())->findSelectionByNames(
                $provider['state'] ?? '',
                $provider['city'] ?? '',
                $provider['pincode'] ?? ''
            );

            if ($existingSelection) {
                $locationSelection = $existingSelection;
            }
        }

        $csrfToken = Csrf::token();

        $this->view('provider.application.edit', [
            'provider' => $provider,
            'categories' => $categories,
            'selectedMainCategoryId' => $selectedMainCategoryId,
            'oldInput' => $oldInput,
            'errors' => $errors,
            'csrfToken' => $csrfToken,
            'locationSelection' => $locationSelection
        ]);
    }
}
