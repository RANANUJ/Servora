
<?php

// Load application configuration.
require_once __DIR__ . '/../config/app.php';

// Start output buffering so incomplete page output can be cleared
// if an unexpected error occurs.
if (ob_get_level() === 0) {
    ob_start();
}

/**
 * Determine whether the current request expects JSON.
 */
function servoraExpectsJson(): bool
{
    $requestedWith = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    return (
        strtolower($requestedWith) === 'xmlhttprequest'
        || stripos($accept, 'application/json') !== false
        || stripos($contentType, 'application/json') !== false
    );
}

/**
 * Send a safe error response to the visitor.
 */
function servoraSendErrorResponse(): void
{
    // Remove incomplete output before sending the error response.
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    http_response_code(500);

    $message = 'Something went wrong. We could not complete your request. Please try again later.';

    if (servoraExpectsJson()) {
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'success' => false,
            'message' => $message
        ]);

        exit;
    }

    header('Content-Type: text/html; charset=utf-8');

    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Something went wrong - Servora</title>
        <style>
            body {
                margin: 0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #F4F2EE;
                font-family: Arial, sans-serif;
                color: #0E1A30;
                text-align: center;
            }

            .error-container {
                width: 90%;
                max-width: 500px;
                padding: 40px 25px;
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 5px 25px rgba(0,0,0,0.06);
            }

            h1 {
                margin-bottom: 12px;
                font-size: 25px;
            }

            p {
                color: #555;
                line-height: 1.6;
            }

            a {
                display: inline-block;
                margin-top: 15px;
                padding: 12px 22px;
                background: #D21216;
                color: #fff;
                text-decoration: none;
                border-radius: 6px;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <h1>Something went wrong</h1>
            <p>We could not complete your request. Please try again later.</p>
            <a href="' . htmlspecialchars(APP_URL, ENT_QUOTES, 'UTF-8') . '">Go to Homepage</a>
        </div>
    </body>
    </html>';

    exit;
}

/**
 * Handle uncaught exceptions.
 */
set_exception_handler(function (Throwable $exception): void {

    error_log(
        'Servora application exception: '
        . $exception->getMessage()
        . ' in '
        . $exception->getFile()
        . ' on line '
        . $exception->getLine()
        . PHP_EOL
        . $exception->getTraceAsString()
    );

    servoraSendErrorResponse();
});

/**
 * Convert PHP warnings and notices into exceptions in production.
 */
set_error_handler(function (
    int $severity,
    string $message,
    string $file,
    int $line
): bool {

    // Respect the current error_reporting configuration.
    if (!(error_reporting() & $severity)) {
        return false;
    }

    if (APP_ENV !== 'production') {
        return false;
    }

    throw new ErrorException(
        $message,
        0,
        $severity,
        $file,
        $line
    );
});

/**
 * Catch fatal errors that cannot be handled by the exception handler.
 */
register_shutdown_function(function (): void {

    $error = error_get_last();

    if ($error === null) {
        return;
    }

    $fatalErrors = [
        E_ERROR,
        E_PARSE,
        E_CORE_ERROR,
        E_COMPILE_ERROR,
        E_USER_ERROR
    ];

    if (!in_array($error['type'], $fatalErrors, true)) {
        return;
    }

    error_log(
        'Servora fatal PHP error: '
        . $error['message']
        . ' in '
        . $error['file']
        . ' on line '
        . $error['line']
    );

    if (APP_ENV === 'production') {
        servoraSendErrorResponse();
    }
});

// Load Composer dependencies.
require_once __DIR__ . '/../../vendor/autoload.php';

// Automatically load application classes.

// Automatically load application classes.
spl_autoload_register(function ($className) {

    $directories = [
        APP_ROOT . '/app/core/',

        // Search newly organized controller folders first.
        APP_ROOT . '/app/controllers/auth/',
        APP_ROOT . '/app/controllers/customer/',
        APP_ROOT . '/app/controllers/admin/',
        APP_ROOT . '/app/controllers/provider/',

        // Keep support for controllers not yet reorganized.
        APP_ROOT . '/app/controllers/',

        APP_ROOT . '/app/models/',
        APP_ROOT . '/app/middleware/'
    ];

    foreach ($directories as $directory) {

        $file = $directory . $className . '.php';

        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

// Load database connection.
require_once __DIR__ . '/../config/database.php';

// Configure secure session cookies.
if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);

    session_start();
}
