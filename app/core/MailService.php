
<?php

class MailService
{
    private string $credentialsPath;
    private string $tokenPath;

    public function __construct()
    {
        $this->credentialsPath = APP_ROOT .
            '/app/config/client_secret_830741798645-i51mu4ct928me6rmh330o0tqopdjvsgj.apps.googleusercontent.com.json';

        $this->tokenPath = APP_ROOT .
            '/app/config/google-token.json';
    }

    /**
     * Read JSON from a Base64 environment variable,
     * or fall back to the local JSON file.
     */
    private function loadJsonConfig(
        string $environmentVariable,
        string $localFile
    ): array {
        $encoded = getenv($environmentVariable);

        if ($encoded !== false && trim($encoded) !== '') {
            $decoded = base64_decode(trim($encoded), true);

            if ($decoded === false) {
                throw new RuntimeException(
                    'Invalid Base64 value in ' . $environmentVariable
                );
            }

            $data = json_decode($decoded, true);

            if (!is_array($data)) {
                throw new RuntimeException(
                    'Invalid JSON in ' . $environmentVariable
                );
            }

            return $data;
        }

        if (!is_file($localFile) || !is_readable($localFile)) {
            throw new RuntimeException(
                'Configuration file not found and environment variable ' .
                $environmentVariable . ' is not configured.'
            );
        }

        $json = file_get_contents($localFile);
        $data = json_decode($json, true);

        if (!is_array($data)) {
            throw new RuntimeException(
                'Invalid JSON configuration file: ' . basename($localFile)
            );
        }

        return $data;
    }

    /**
     * Send an email using Gmail API.
     */
    public function send(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody,
        string $plainBody = ''
    ): bool {
        try {
            $credentials = $this->loadCredentials();

            $token = $this->getAccessToken($credentials);

            $fromAddress = getenv('MAIL_FROM_ADDRESS') ?: '';

            if ($fromAddress === '') {
                throw new RuntimeException(
                    'MAIL_FROM_ADDRESS is not configured.'
                );
            }

            $fromName = getenv('MAIL_FROM_NAME') ?: 'Servora';

            $boundary = '=_Servora_' . bin2hex(random_bytes(16));

            $headers = [
                'From: ' . $this->encodeHeader($fromName) .
                    ' <' . $fromAddress . '>',
                'To: ' . (
                    $toName !== ''
                        ? $this->encodeHeader($toName) .
                            ' <' . $toEmail . '>'
                        : $toEmail
                ),
                'Subject: ' . $this->encodeHeader($subject),
                'MIME-Version: 1.0',
                'Content-Type: multipart/alternative; boundary="' .
                    $boundary . '"'
            ];

            $plain = $plainBody !== ''
                ? $plainBody
                : trim(strip_tags($htmlBody));

            $message = implode("\r\n", $headers) . "\r\n\r\n";

            $message .= '--' . $boundary . "\r\n";
            $message .= "Content-Type: text/plain; charset=UTF-8\r\n";
            $message .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $message .= chunk_split(base64_encode($plain));

            $message .= '--' . $boundary . "\r\n";
            $message .= "Content-Type: text/html; charset=UTF-8\r\n";
            $message .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $message .= chunk_split(base64_encode($htmlBody));

            $message .= '--' . $boundary . "--\r\n";

            $rawMessage = rtrim(
                strtr(base64_encode($message), '+/', '-_'),
                '='
            );

            $payload = json_encode(['raw' => $rawMessage]);

            if ($payload === false) {
                throw new RuntimeException(
                    'Could not encode the email.'
                );
            }

            $response = $this->request(
                'https://gmail.googleapis.com/gmail/v1/users/me/messages/send',
                $token,
                $payload
            );

            if ($response['status'] !== 200) {
                throw new RuntimeException(
                    'Gmail API error: HTTP ' .
                    $response['status'] . ' - ' .
                    $response['body']
                );
            }

            return true;

        } catch (Throwable $e) {
            error_log(
                'Servora Gmail API error: ' . $e->getMessage()
            );

            return false;
        }
    }

    /**
     * Load Google OAuth credentials.
     */
    private function loadCredentials(): array
    {
        $data = $this->loadJsonConfig(
            'GOOGLE_OAUTH_CLIENT_JSON_BASE64',
            $this->credentialsPath
        );

        $credentials = $data['web'] ?? $data['installed'] ?? null;

        if (
            !$credentials ||
            empty($credentials['client_id']) ||
            empty($credentials['client_secret'])
        ) {
            throw new RuntimeException(
                'Invalid Google OAuth credentials JSON.'
            );
        }

        return $credentials;
    }

    /**
     * Obtain a fresh access token using the saved refresh token.
     */
    private function getAccessToken(array $credentials): string
    {
        $tokenData = $this->loadJsonConfig(
            'GOOGLE_OAUTH_TOKEN_JSON_BASE64',
            $this->tokenPath
        );

        $refreshToken = $tokenData['refresh_token'] ?? '';

        if ($refreshToken === '') {
            throw new RuntimeException(
                'Refresh token is missing. Google authorization is required.'
            );
        }

        $ch = curl_init('https://oauth2.googleapis.com/token');

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded'
            ],
            CURLOPT_POSTFIELDS => http_build_query([
                'client_id' => $credentials['client_id'],
                'client_secret' => $credentials['client_secret'],
                'refresh_token' => $refreshToken,
                'grant_type' => 'refresh_token'
            ]),
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        if ($response === false) {
            throw new RuntimeException(
                'Google token request failed: ' . $error
            );
        }

        $data = json_decode($response, true);

        if ($status !== 200 || empty($data['access_token'])) {
            throw new RuntimeException(
                'Could not refresh Google access token. HTTP ' .
                $status . ': ' . $response
            );
        }

        return $data['access_token'];
    }

    /**
     * Make an authenticated Gmail API request.
     */
    private function request(
        string $url,
        string $accessToken,
        string $payload
    ): array {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 30
        ]);

        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        if ($body === false) {
            throw new RuntimeException(
                'Gmail API connection failed: ' . $error
            );
        }

        return [
            'status' => $status,
            'body' => $body
        ];
    }

    /**
     * Encode email headers.
     */
    private function encodeHeader(string $value): string
    {
        if (function_exists('mb_encode_mimeheader')) {
            return mb_encode_mimeheader(
                $value,
                'UTF-8',
                'B',
                "\r\n"
            );
        }

        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }
}
