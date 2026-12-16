
<?php

/**
 * Handles provider service status changes and deletion.
 */
class ProviderServiceManagementController extends ProviderBaseController
{
    /**
     * Activate or deactivate a provider service.
     */
    public function toggleServiceStatus()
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

            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $serviceId = filter_var(
            $_POST['service_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $status = $_POST['status'] ?? '';

        if (
            !$serviceId ||
            $serviceId < 1 ||
            !in_array($status, ['active', 'inactive'], true)
        ) {
            $_SESSION['service_error'] = 'Invalid service request.';
            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $serviceModel = new Service();

        $service = $serviceModel->findByIdForProvider(
            $serviceId,
            $provider['id']
        );

        if (!$service) {
            $_SESSION['service_error'] =
                'Service not found or you do not have permission to manage it.';

            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $updated = $serviceModel->updateStatusForProvider(
            $serviceId,
            $provider['id'],
            $status
        );

        if ($updated) {
            $_SESSION['service_message'] =
                $status === 'active'
                    ? 'Service activated successfully.'
                    : 'Service deactivated successfully.';
        } else {
            $_SESSION['service_error'] =
                'Unable to update service status. Please try again.';
        }

        $this->redirect(APP_URL . '/provider/services');
    }

    /**
     * Delete a provider service.
     */
    public function deleteService()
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

            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        $serviceId = filter_var(
            $_POST['service_id'] ?? null,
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
            $_SESSION['service_error'] =
                'Service not found or you do not have permission to delete it.';

            $this->redirect(APP_URL . '/provider/services');
            return;
        }

        try {
            $deleted = $serviceModel->deleteForProvider(
                $serviceId,
                $provider['id']
            );

            if (!$deleted) {
                $_SESSION['service_error'] =
                    'Unable to delete this service. It may have existing booking history.';

                $this->redirect(APP_URL . '/provider/services');
                return;
            }

            // Delete the image only after successful database deletion.
            $imagePath = $service['service_image'] ?? '';

            if (
                !empty($imagePath) &&
                strpos($imagePath, 'uploads/services/') === 0
            ) {
                $fullImagePath = APP_ROOT . '/public/' . $imagePath;

                if (is_file($fullImagePath)) {
                    unlink($fullImagePath);
                }
            }

            $_SESSION['service_message'] =
                'Service deleted successfully.';

        } catch (Throwable $exception) {
            error_log(
                'Servora service deletion error: ' .
                $exception->getMessage()
            );

            $_SESSION['service_error'] =
                'Unable to delete this service. Please try again.';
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
