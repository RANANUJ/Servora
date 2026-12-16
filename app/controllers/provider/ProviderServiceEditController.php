
<?php

/**
 * Handles editing and updating provider services.
 */
class ProviderServiceEditController extends ProviderBaseController
{
    /**
     * Display the edit service form.
     */
    public function editService()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $serviceId = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$serviceId || $serviceId < 1) {
            $_SESSION['service_error'] = 'Invalid service selected.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $serviceModel = new Service();

        $service = $serviceModel->findByIdForProvider(
            $serviceId,
            $provider['id']
        );

        if (!$service) {
            $_SESSION['service_error'] = 'Service not found.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        if (empty($_SESSION['service_csrf_token'])) {
            $_SESSION['service_csrf_token'] = bin2hex(random_bytes(32));
        }

        $serviceError = $_SESSION['service_error'] ?? null;
        unset($_SESSION['service_error']);

        $this->view('provider.services.edit', [
            'provider' => $provider,
            'service' => $service,
            'csrfToken' => $_SESSION['service_csrf_token'],
            'serviceError' => $serviceError,
            'pageTitle' => 'Edit Service'
        ]);
    }

    /**
     * Save edited service details.
     */
    public function updateService()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $serviceId = filter_var(
            $_POST['service_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            !$serviceId ||
            $serviceId < 1 ||
            !$this->verifyServiceCsrfToken()
        ) {
            $_SESSION['service_error'] = 'Invalid request. Please try again.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $serviceModel = new Service();

        $service = $serviceModel->findByIdForProvider(
            $serviceId,
            $provider['id']
        );

        if (!$service) {
            $_SESSION['service_error'] = 'Service not found.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $editUrl = APP_URL . '/provider/services/edit?id=' . $serviceId;

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priceType = $_POST['price_type'] ?? '';
        $priceInput = trim($_POST['price'] ?? '');

        if ($title === '' || $description === '') {
            $_SESSION['service_error'] = 'Please complete all required fields.';
            $this->redirect($editUrl);
            return;
        }

        if (strlen($title) > 180 || strlen($description) > 10000) {
            $_SESSION['service_error'] = 'The service details are too long.';
            $this->redirect($editUrl);
            return;
        }

        $allowedPriceTypes = [
            'fixed',
            'starting_from',
            'hourly',
            'negotiable'
        ];

        if (!in_array($priceType, $allowedPriceTypes, true)) {
            $_SESSION['service_error'] = 'Please select a valid price type.';
            $this->redirect($editUrl);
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
                $_SESSION['service_error'] = 'Please enter a valid service price.';
                $this->redirect($editUrl);
                return;
            }

            $price = round((float) $priceInput, 2);
        }

        // Preserve the existing image unless a replacement is uploaded.
        $imagePath = $service['service_image'];
        $uploadedFilePath = null;

        if (
            isset($_FILES['service_image']) &&
            $_FILES['service_image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES['service_image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['service_error'] =
                    'There was a problem uploading your image.';
                $this->redirect($editUrl);
                return;
            }

            if ($file['size'] > 3 * 1024 * 1024) {
                $_SESSION['service_error'] =
                    'The service image must be smaller than 3 MB.';
                $this->redirect($editUrl);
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
                $this->redirect($editUrl);
                return;
            }

            $uploadDirectory = APP_ROOT . '/public/uploads/services';

            if (
                !is_dir($uploadDirectory) &&
                !mkdir($uploadDirectory, 0755, true)
            ) {
                $_SESSION['service_error'] =
                    'Unable to prepare the image upload folder.';
                $this->redirect($editUrl);
                return;
            }

            $extension = $allowedMimeTypes[$mimeType];
            $filename = bin2hex(random_bytes(16)) . '.' . $extension;

            $uploadedFilePath = $uploadDirectory . '/' . $filename;

            if (!move_uploaded_file($file['tmp_name'], $uploadedFilePath)) {
                $_SESSION['service_error'] =
                    'Unable to save the service image.';
                $this->redirect($editUrl);
                return;
            }

            $imagePath = 'uploads/services/' . $filename;
        }

        // Generate a new unique slug.
        $slugTitle = strtolower($title);
        $slugTitle = preg_replace('/[^a-z0-9]+/', '-', $slugTitle);
        $slugTitle = trim($slugTitle, '-');

        if ($slugTitle === '') {
            $slugTitle = 'service';
        }

        $slug = $slugTitle . '-' . bin2hex(random_bytes(4));

        try {
            $updated = $serviceModel->updateForProvider(
                $serviceId,
                $provider['id'],
                [
                    'category_id' => $service['category_id'],
                    'title' => $title,
                    'slug' => $slug,
                    'description' => $description,
                    'price' => $price,
                    'price_type' => $priceType,
                    'service_image' => $imagePath
                ]
            );

            if (!$updated) {
                throw new RuntimeException('Service update failed.');
            }

            // Remove old image only after a successful database update.
            if (
                $uploadedFilePath &&
                !empty($service['service_image']) &&
                strpos($service['service_image'], 'uploads/services/') === 0
            ) {
                $oldImagePath = APP_ROOT . '/public/' . $service['service_image'];

                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $_SESSION['service_message'] = 'Service updated successfully.';

        } catch (Throwable $exception) {
            // Remove the new image if the database update fails.
            if ($uploadedFilePath && is_file($uploadedFilePath)) {
                unlink($uploadedFilePath);
            }

            error_log('Servora service update error: ' . $exception->getMessage());

            $_SESSION['service_error'] =
                'We could not update your service. Please try again.';
        }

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
