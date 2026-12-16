
<?php

/**
 * Handles provider business profile image uploads and deletion.
 */
class ProviderProfileImageController extends ProviderBaseController
{
    /**
     * Remove only business profile images created by this application.
     */
    private function deleteStoredBusinessImage($imagePath)
    {
        if (
            !is_string($imagePath) ||
            !preg_match(
                '#^uploads/business-profiles/[a-f0-9]{32}\.(jpg|png|webp)$#i',
                $imagePath
            )
        ) {
            return;
        }

        $uploadDirectory = realpath(
            APP_ROOT . '/public/uploads/business-profiles'
        );

        $filePath = APP_ROOT . '/public/' . $imagePath;
        $realFilePath = realpath($filePath);

        if (
            $uploadDirectory &&
            $realFilePath &&
            is_file($realFilePath) &&
            dirname($realFilePath) === $uploadDirectory
        ) {
            unlink($realFilePath);
        }
    }

    /**
     * Upload or replace the provider's business profile photo.
     */
    public function uploadBusinessImage()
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
            $sessionToken === '' ||
            $submittedToken === '' ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            $_SESSION['provider_profile_error'] =
                'Your session expired. Please refresh the page and try again.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        if (
            !isset($_FILES['business_image']) ||
            $_FILES['business_image']['error'] !== UPLOAD_ERR_OK
        ) {
            $_SESSION['provider_profile_error'] =
                'Please choose a valid business profile photo.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $image = $_FILES['business_image'];

        if ($image['size'] > 2 * 1024 * 1024) {
            $_SESSION['provider_profile_error'] =
                'Business profile photo must not exceed 2 MB.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($image['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => [
                'extension' => 'jpg',
                'type' => IMAGETYPE_JPEG
            ],
            'image/png' => [
                'extension' => 'png',
                'type' => IMAGETYPE_PNG
            ],
            'image/webp' => [
                'extension' => 'webp',
                'type' => IMAGETYPE_WEBP
            ]
        ];

        $imageInfo = @getimagesize($image['tmp_name']);

        if (
            !isset($allowedTypes[$mimeType]) ||
            $imageInfo === false ||
            $imageInfo[2] !== $allowedTypes[$mimeType]['type']
        ) {
            $_SESSION['provider_profile_error'] =
                'Only valid JPG, PNG and WebP images are allowed.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $uploadDirectory = APP_ROOT . '/public/uploads/business-profiles';

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0755, true) &&
            !is_dir($uploadDirectory)
        ) {
            $_SESSION['provider_profile_error'] =
                'The business photo upload folder is unavailable.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        $fileName = bin2hex(random_bytes(16)) . '.' .
            $allowedTypes[$mimeType]['extension'];

        $destination = $uploadDirectory . '/' . $fileName;

        $imagePath = 'uploads/business-profiles/' . $fileName;

        if (!move_uploaded_file($image['tmp_name'], $destination)) {
            $_SESSION['provider_profile_error'] =
                'Unable to upload the business photo. Please try again.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        try {
            $providerModel = new Provider();

            $saved = $providerModel->updateBusinessImage(
                $provider['id'],
                $imagePath
            );

            if (!$saved) {
                throw new RuntimeException(
                    'Business photo could not be saved.'
                );
            }

            // Delete the previous photo only after the new path is saved.
            if (!empty($provider['business_image'])) {
                $this->deleteStoredBusinessImage(
                    $provider['business_image']
                );
            }

            $_SESSION['provider_profile_message'] =
                'Business profile photo updated successfully.';

        } catch (Throwable $exception) {
            if (is_file($destination)) {
                unlink($destination);
            }

            error_log(
                'Servora business photo upload error: ' .
                $exception->getMessage()
            );

            $_SESSION['provider_profile_error'] =
                'Unable to save the business photo. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/profile/edit');
    }

    /**
     * Delete the provider's business profile photo.
     */
    public function deleteBusinessImage()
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
            $sessionToken === '' ||
            $submittedToken === '' ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            $_SESSION['provider_profile_error'] =
                'Your session expired. Please refresh the page and try again.';

            $this->redirect(APP_URL . '/provider/profile/edit');
            return;
        }

        try {
            $providerModel = new Provider();

            $saved = $providerModel->updateBusinessImage(
                $provider['id'],
                null
            );

            if (!$saved) {
                throw new RuntimeException(
                    'Business photo could not be removed.'
                );
            }

            if (!empty($provider['business_image'])) {
                $this->deleteStoredBusinessImage(
                    $provider['business_image']
                );
            }

            $_SESSION['provider_profile_message'] =
                'Business profile photo deleted successfully.';

        } catch (Throwable $exception) {
            error_log(
                'Servora business photo deletion error: ' .
                $exception->getMessage()
            );

            $_SESSION['provider_profile_error'] =
                'Unable to delete the business photo. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/profile/edit');
    }
}
