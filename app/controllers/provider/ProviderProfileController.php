
<?php

/**
 * Handles provider business profile viewing and updates.
 */
class ProviderProfileController extends ProviderBaseController
{
    /**
     * Display the provider business profile form.
     */
    public function editProfile()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getMainCategories();

        if (empty($_SESSION['provider_profile_csrf_token'])) {
            $_SESSION['provider_profile_csrf_token'] =
                bin2hex(random_bytes(32));
        }

        $profileMessage = $_SESSION['provider_profile_message'] ?? null;
        $profileError = $_SESSION['provider_profile_error'] ?? null;

        unset(
            $_SESSION['provider_profile_message'],
            $_SESSION['provider_profile_error']
        );

        $this->view('provider.profile.edit', [
            'provider' => $provider,
            'categories' => $categories,
            'csrfToken' => $_SESSION['provider_profile_csrf_token'],
            'profileMessage' => $profileMessage,
            'profileError' => $profileError,
            'activePage' => 'profile',
            'pageTitle' => 'Business Profile'
        ]);
    }

    /**
     * Save updated provider business profile.
     */
    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $sessionToken = $_SESSION['provider_profile_csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';

        if (
            empty($sessionToken) ||
            empty($submittedToken) ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            $_SESSION['provider_profile_error'] =
                'Your session expired. Please try again.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $businessName = trim($_POST['business_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');

        $mainCategoryId = filter_var(
            $_POST['main_category_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $businessName === '' ||
            $description === '' ||
            $address === '' ||
            $city === '' ||
            $state === '' ||
            $pincode === '' ||
            !$mainCategoryId
        ) {
            $_SESSION['provider_profile_error'] =
                'Please complete all required fields.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (strlen($businessName) > 150) {
            $_SESSION['provider_profile_error'] =
                'Business name cannot exceed 150 characters.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (strlen($description) < 30 || strlen($description) > 2000) {
            $_SESSION['provider_profile_error'] =
                'Description must be between 30 and 2000 characters.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (
            strlen($address) > 255 ||
            strlen($city) > 100 ||
            strlen($state) > 100
        ) {
            $_SESSION['provider_profile_error'] =
                'Please check the length of your address details.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (!preg_match('/^[0-9]{6}$/', $pincode)) {
            $_SESSION['provider_profile_error'] =
                'Please enter a valid 6-digit pincode.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $categoryModel = new Category();

        $mainCategory = $categoryModel->findMainCategoryById(
            $mainCategoryId
        );

        if (!$mainCategory) {
            $_SESSION['provider_profile_error'] =
                'Please select a valid main category.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        try {
            $providerModel = new Provider();

            $updated = $providerModel->updateProfile(
                $provider['id'],
                $mainCategoryId,
                $businessName,
                $description,
                $address,
                $city,
                $state,
                $pincode
            );

            if (!$updated) {
                throw new RuntimeException(
                    'Provider profile update failed.'
                );
            }

            $_SESSION['provider_profile_message'] =
                'Business profile updated successfully.';

        } catch (Throwable $exception) {
            error_log(
                'Servora provider profile update error: ' .
                $exception->getMessage()
            );

            $_SESSION['provider_profile_error'] =
                'Unable to update your business profile. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/profile/edit');
    }
}
