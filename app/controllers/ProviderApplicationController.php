
<?php

class ProviderApplicationController extends Controller
{
    // Display the provider application status.
    public function status()
    {
        // Only logged-in users can view this page.
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/login');
        }

        // Admin accounts should use the admin dashboard.
        if (($_SESSION['user_role'] ?? '') === 'admin') {
            $this->redirect(APP_URL . '/admin/dashboard');
        }

        $providerModel = new Provider();

        // Find the provider application for this user.
        $provider = $providerModel->findByUserId(
            $_SESSION['user_id']
        );

        // If no application exists, show an error.
        if (!$provider) {
            $this->view('provider.application.status', [
                'provider' => null,
                'message' => 'No provider application was found for your account.'
            ]);

            return;
        }

        // Display the application status.
        $this->view('provider.application.status', [
            'provider' => $provider,
            'message' => ''
        ]);
    }
}
