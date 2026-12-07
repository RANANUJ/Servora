
<?php

class ContactController extends Controller
{
    public function store()
    {
        $isAjax = (
            isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        );

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->sendResponse(
                false,
                'Invalid request method.',
                405,
                $isAjax
            );

            return;
        }

        // Verify CSRF token.
        $submittedToken = trim(
            (string) ($_POST['csrf_token'] ?? '')
        );

        if (!Csrf::verify($submittedToken)) {

            $this->sendResponse(
                false,
                'Invalid request. Please refresh and try again.',
                403,
                $isAjax
            );

            return;
        }

        // Get submitted values.
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        // Required field validation.
        if (
            $name === '' ||
            $email === '' ||
            $subject === '' ||
            $message === ''
        ) {

            $this->sendResponse(
                false,
                'Please fill in all contact form fields.',
                422,
                $isAjax
            );

            return;
        }

        // Length validation.
        if (
            strlen($name) > 120 ||
            strlen($email) > 190 ||
            strlen($subject) > 180 ||
            strlen($message) > 10000
        ) {

            $this->sendResponse(
                false,
                'One or more fields exceed the allowed length.',
                422,
                $isAjax
            );

            return;
        }

        // Email validation.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $this->sendResponse(
                false,
                'Please enter a valid email address.',
                422,
                $isAjax
            );

            return;
        }

        try {

            $contactModel = new ContactMessage();

            $saved = $contactModel->create([
                'name'    => $name,
                'email'   => $email,
                'subject' => $subject,
                'message' => $message
            ]);

            if ($saved) {

                $this->sendResponse(
                    true,
                    'Thank you! Your message has been sent successfully.',
                    200,
                    $isAjax
                );

                return;
            }

            $this->sendResponse(
                false,
                'Unable to send your message. Please try again.',
                500,
                $isAjax
            );

        } catch (Exception $e) {

            error_log('Contact form error: ' . $e->getMessage());

            $this->sendResponse(
                false,
                'Something went wrong. Please try again.',
                500,
                $isAjax
            );

        }
    }


    /**
     * Send JSON for AJAX or redirect for normal requests.
     */
    private function sendResponse(
        $success,
        $message,
        $statusCode = 200,
        $isAjax = false
    ) {

        if ($isAjax) {

            http_response_code($statusCode);

            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'success' => $success,
                'message' => $message
            ]);

            exit;
        }

        if ($success) {

            $_SESSION['success'] = $message;

        } else {

            $_SESSION['error'] = $message;

        }

        $this->redirect(APP_URL . '/contact');
    }
}
