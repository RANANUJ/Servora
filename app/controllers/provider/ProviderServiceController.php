
<?php

/**
 * Handles provider service listing and creation.
 *
 * Includes the AJAX endpoint used to load subcategories
 * when a provider selects a main category.
 */
class ProviderServiceController extends ProviderBaseController
{
    /**
     * Display all services belonging to the logged-in provider.
     */
    public function services()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        $serviceModel = new Service();
        $services = $serviceModel->getServicesByProvider($provider['id']);

        // Retrieve and clear service flash messages.
        $serviceMessage = $_SESSION['service_message'] ?? null;
        $serviceError = $_SESSION['service_error'] ?? null;

        unset(
            $_SESSION['service_message'],
            $_SESSION['service_error']
        );

        // Generate the service management CSRF token.
        if (empty($_SESSION['service_csrf_token'])) {
            $_SESSION['service_csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('provider.services.index', [
            'user' => $user,
            'provider' => $provider,
            'services' => $services,
            'serviceMessage' => $serviceMessage,
            'serviceError' => $serviceError,
            'csrfToken' => $_SESSION['service_csrf_token'],
            'pageTitle' => 'My Services'
        ]);
    }

    /**
     * Display the create service form.
     */
    public function createService()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        $categoryModel = new Category();
        $categories = $categoryModel->getMainCategories();

        if (empty($_SESSION['service_csrf_token'])) {
            $_SESSION['service_csrf_token'] = bin2hex(random_bytes(32));
        }

        $serviceError = $_SESSION['service_error'] ?? null;
        unset($_SESSION['service_error']);

        $this->view('provider.services.create', [
            'user' => $user,
            'provider' => $provider,
            'categories' => $categories,
            'csrfToken' => $_SESSION['service_csrf_token'],
            'serviceError' => $serviceError,
            'pageTitle' => 'Add New Service'
        ]);
    }

    /**
     * Return active subcategories for the selected main category.
     */
    public function providerSubcategories()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        header('Content-Type: application/json; charset=utf-8');

        $parentId = filter_input(
            INPUT_GET,
            'parent_id',
            FILTER_VALIDATE_INT
        );

        if (!$parentId || $parentId < 1) {
            echo json_encode([
                'success' => false,
                'subcategories' => []
            ]);
            return;
        }

        $categoryModel = new Category();
        $subcategories = $categoryModel->getSubcategories($parentId);

        echo json_encode([
            'success' => true,
            'subcategories' => $subcategories
        ]);
    }

    /**
     * Save a new service submitted by the provider.
     */
    public function storeService()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        if (!$this->verifyServiceCsrfToken()) {
            $_SESSION['service_error'] =
                'Your form session expired. Please try again.';

            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $mainCategoryId = filter_var(
            $_POST['main_category_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $categoryId = filter_var(
            $_POST['category_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $priceType = $_POST['price_type'] ?? '';
        $priceInput = trim($_POST['price'] ?? '');

        if (
            $title === '' ||
            $description === '' ||
            !$mainCategoryId ||
            !$categoryId
        ) {
            $_SESSION['service_error'] =
                'Please complete all required fields.';

            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        if (strlen($title) > 180) {
            $_SESSION['service_error'] =
                'Service title cannot exceed 180 characters.';

            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        $allowedPriceTypes = [
            'fixed',
            'starting_from',
            'hourly',
            'negotiable'
        ];

        if (!in_array($priceType, $allowedPriceTypes, true)) {
            $_SESSION['service_error'] =
                'Please select a valid price type.';

            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        if ($priceType === 'negotiable' && $priceInput === '') {
            $price = 0;
        } else {
            if (
                $priceInput === '' ||
                !is_numeric($priceInput) ||
                (float) $priceInput < 0 ||
                (float) $priceInput > 99999999.99
            ) {
                $_SESSION['service_error'] =
                    'Please enter a valid service price.';

                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $price = round((float) $priceInput, 2);
        }

        // Validate the selected main category and subcategory.
        $categoryModel = new Category();

        $mainCategory = $categoryModel->findMainCategoryById(
            $mainCategoryId
        );

        if (!$mainCategory) {
            $_SESSION['service_error'] =
                'Please select a valid main category.';

            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        if (
            !$categoryModel->subcategoryBelongsToParent(
                $categoryId,
                $mainCategoryId
            )
        ) {
            $_SESSION['service_error'] =
                'The selected subcategory is not valid.';

            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        // Process the optional service image.
        $imagePath = null;
        $uploadedFilePath = null;

        if (
            isset($_FILES['service_image']) &&
            $_FILES['service_image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES['service_image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['service_error'] =
                    'There was a problem uploading your image.';

                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            if ($file['size'] > 3 * 1024 * 1024) {
                $_SESSION['service_error'] =
                    'The service image must be smaller than 3 MB.';

                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            $allowedMimeTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (
                !isset($allowedMimeTypes[$mimeType]) ||
                getimagesize($file['tmp_name']) === false
            ) {
                $_SESSION['service_error'] =
                    'Only valid JPG, PNG and WEBP images are allowed.';

                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $uploadDirectory = APP_ROOT . '/public/uploads/services';

            if (
                !is_dir($uploadDirectory) &&
                !mkdir($uploadDirectory, 0755, true)
            ) {
                $_SESSION['service_error'] =
                    'Unable to prepare the image upload folder.';

                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $extension = $allowedMimeTypes[$mimeType];
            $filename = bin2hex(random_bytes(16)) . '.' . $extension;

            $uploadedFilePath = $uploadDirectory . '/' . $filename;

            if (!move_uploaded_file($file['tmp_name'], $uploadedFilePath)) {
                $_SESSION['service_error'] =
                    'Unable to save the service image.';

                $this->redirect(APP_URL . '/provider/services/create');
                return;
            }

            $imagePath = 'uploads/services/' . $filename;
        }

        // Generate a unique service slug.
        $slugTitle = strtolower($title);
        $slugTitle = preg_replace('/[^a-z0-9]+/', '-', $slugTitle);
        $slugTitle = trim($slugTitle, '-');

        if ($slugTitle === '') {
            $slugTitle = 'service';
        }

        $slug = $slugTitle . '-' . bin2hex(random_bytes(4));

        try {
            $serviceModel = new Service();

            $saved = $serviceModel->create(
                $provider['id'],
                $categoryId,
                $title,
                $slug,
                $description,
                $price,
                $priceType,
                $imagePath
            );

            if (!$saved) {
                throw new RuntimeException('Service could not be saved.');
            }

        } catch (Throwable $exception) {
            // Remove the uploaded image if database saving fails.
            if ($uploadedFilePath && is_file($uploadedFilePath)) {
                unlink($uploadedFilePath);
            }

            error_log(
                'Servora service creation error: ' .
                $exception->getMessage()
            );

            $_SESSION['service_error'] =
                'We could not save your service. Please try again.';

            $this->redirect(APP_URL . '/provider/services/create');
            return;
        }

        $_SESSION['service_message'] = 'Service created successfully.';

        $this->redirect(APP_URL . '/provider/services');
    }

    /**
     * Verify the service management CSRF token.
     */
    protected function verifyServiceCsrfToken()
    {
        $sessionToken = $_SESSION['service_csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';

        return (
            !empty($sessionToken) &&
            !empty($submittedToken) &&
            hash_equals($sessionToken, $submittedToken)
        );
    }
}
