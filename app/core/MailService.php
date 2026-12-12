
<?php

class MailService
{
    /**
     * Send an email through the Servora Google Apps Script endpoint.
     *
     * The public method signature remains unchanged so existing
     * registration and password-reset code can continue using it.
     */
    public function send(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody,
        string $plainBody = ''
    ): bool {
        try {
            // Read configuration from environment variables.
            $webAppUrl = trim(getenv('SERVORA_APPS_SCRIPT_URL') ?: '');
            $secret = trim(getenv('SERVORA_EMAIL_SECRET') ?: '');

            if ($webAppUrl === '') {
                throw new RuntimeException(
                    'SERVORA_APPS_SCRIPT_URL is not configured.'
                );
            }

            if ($secret === '') {
                throw new RuntimeException(
                    'SERVORA_EMAIL_SECRET is not configured.'
                );
            }

            if (
                !filter_var($webAppUrl, FILTER_VALIDATE_URL) ||
                !str_starts_with($webAppUrl, 'https://script.google.com/')
            ) {
                throw new RuntimeException(
                    'Invalid Google Apps Script web app URL.'
                );
            }

            if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException(
                    'Invalid recipient email address.'
                );
            }

            if (trim($subject) === '') {
                throw new RuntimeException(
                    'Email subject cannot be empty.'
                );
            }

            // Use plain text supplied by the caller.
            // Otherwise, create a basic plain-text version from HTML.
            if ($plainBody === '') {
                $plainBody = trim(
                    html_entity_decode(
                        strip_tags(
                            str_replace(
                                ['<br>', '<br/>', '<br />', '</p>'],
                                "\n",
                                $htmlBody
                            )
                        ),
                        ENT_QUOTES | ENT_HTML5,
                        'UTF-8'
                    )
                );
            }

            // Prepare the request for Google Apps Script.
            $payload = json_encode([
                'secret' => $secret,
                'to' => $toEmail,
                'toName' => $toName,
                'subject' => $subject,
                'htmlBody' => $htmlBody,
                'plainBody' => $plainBody
            ]);

            if ($payload === false) {
                throw new RuntimeException(
                    'Could not prepare the email request.'
                );
            }

            // Send the request.
            $ch = curl_init($webAppUrl);

            if ($ch === false) {
                throw new RuntimeException(
                    'Could not initialize the email connection.'
                );
            }

            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Accept: application/json'
                ],
                CURLOPT_POSTFIELDS => $payload,

                // Google Apps Script may redirect its response.
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS => 5,
                CURLOPT_POSTREDIR => CURL_REDIR_POST_ALL,

                CURLOPT_CONNECTTIMEOUT => 20,
                CURLOPT_TIMEOUT => 60,

                // Keep HTTPS certificate verification enabled.
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2
            ]);

            $responseBody = curl_exec($ch);
            $httpStatus = (int) curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );
            $curlError = curl_error($ch);

            curl_close($ch);

            if ($responseBody === false) {
                throw new RuntimeException(
                    'Email connection failed: ' . $curlError
                );
            }

            // Apps Script should return a JSON response.
            $responseData = json_decode($responseBody, true);

            if (
                !is_array($responseData) ||
                ($responseData['success'] ?? false) !== true
            ) {
                $errorMessage = is_array($responseData)
                    ? ($responseData['message'] ?? 'Unknown email service error.')
                    : 'Invalid response from Google Apps Script.';

                throw new RuntimeException(
                    'Email service rejected the request. HTTP ' .
                    $httpStatus . ': ' . $errorMessage
                );
            }

            // Gmail accepted the email for sending.
            return true;

        } catch (Throwable $e) {
            error_log(
                'Servora Apps Script email error: ' . $e->getMessage()
            );

            return false;
        }
    }
}
