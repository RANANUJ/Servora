
<?php

class GoogleOAuthController
{
    private string $credentialsPath;
    private string $tokenPath;
    private string $redirectUri;

    public function __construct()
    {
        $this->credentialsPath = APP_ROOT .
            '/app/config/client_secret_830741798645-i51mu4ct928me6rmh330o0tqopdjvsgj.apps.googleusercontent.com.json';

        $this->tokenPath = APP_ROOT .
            '/app/config/google-token.json';

        $this->redirectUri = rtrim(APP_URL, '/') .
            '/google/oauth/callback';
    }

    /**
     * Load Google OAuth credentials.
     */
    private function getCredentials(): array
    {
        if (!is_file($this->credentialsPath)) {
            throw new RuntimeException(
                'Google OAuth credentials file was not found.'
            );
        }

        $data = json_decode(
            file_get_contents($this->credentialsPath),
            true
        );

        $credentials = $data['web'] ?? null;

        if (
            !$credentials ||
            empty($credentials['client_id']) ||
            empty($credentials['client_secret'])
        ) {
            throw new RuntimeException(
                'Invalid Google Web application credentials.'
            );
        }

        return $credentials;
    }

    /**
     * Start Google authorization.
     */
    public function connect(): void
    {
        try {
            $credentials = $this->getCredentials();

            $state = bin2hex(random_bytes(32));

            $_SESSION['google_oauth_state'] = $state;

            $parameters = [
                'client_id' => $credentials['client_id'],
                'redirect_uri' => $this->redirectUri,
                'response_type' => 'code',
                'scope' => 'https://www.googleapis.com/auth/gmail.send',
                'access_type' => 'offline',
                'prompt' => 'consent',
                'state' => $state
            ];

            $url = 'https://accounts.google.com/o/oauth2/v2/auth?' .
                http_build_query($parameters);

            header('Location: ' . $url);
            exit;

        } catch (Throwable $e) {
            error_log('Google OAuth error: ' . $e->getMessage());

            http_response_code(500);
            echo 'Could not start Google authorization. Check the application error log.';
        }
    }

    /**
     * Handle Google's authorization callback.
     */
    public function callback(): void
    {
        try {
            $receivedState = $_GET['state'] ?? '';
            $savedState = $_SESSION['google_oauth_state'] ?? '';

            unset($_SESSION['google_oauth_state']);

            if (
                $savedState === '' ||
                $receivedState === '' ||
                !hash_equals($savedState, $receivedState)
            ) {
                throw new RuntimeException(
                    'Invalid OAuth state. Please try connecting again.'
                );
            }

            if (!empty($_GET['error'])) {
                throw new RuntimeException(
                    'Google authorization was denied or cancelled.'
                );
            }

            $code = $_GET['code'] ?? '';

            if ($code === '') {
                throw new RuntimeException(
                    'Google did not return an authorization code.'
                );
            }

            $credentials = $this->getCredentials();

            $ch = curl_init(
                'https://oauth2.googleapis.com/token'
            );

            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/x-www-form-urlencoded'
                ],
                CURLOPT_POSTFIELDS => http_build_query([
                    'code' => $code,
                    'client_id' => $credentials['client_id'],
                    'client_secret' => $credentials['client_secret'],
                    'redirect_uri' => $this->redirectUri,
                    'grant_type' => 'authorization_code'
                ]),
                CURLOPT_CONNECTTIMEOUT => 15,
                CURLOPT_TIMEOUT => 30
            ]);

            $response = curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);

            curl_close($ch);

            if ($response === false) {
                throw new RuntimeException(
                    'Google token request failed: ' . $curlError
                );
            }

            $data = json_decode($response, true);

            if (
                $status !== 200 ||
                empty($data['refresh_token'])
            ) {
                throw new RuntimeException(
                    'Google did not return a refresh token. ' .
                    'HTTP ' . $status . '. Try authorization again.'
                );
            }

            $tokenData = [
                'refresh_token' => $data['refresh_token'],
                'created_at' => date('c')
            ];

            $saved = file_put_contents(
                $this->tokenPath,
                json_encode($tokenData, JSON_PRETTY_PRINT),
                LOCK_EX
            );

            if ($saved === false) {
                throw new RuntimeException(
                    'Could not save the Google refresh token.'
                );
            }

            @chmod($this->tokenPath, 0600);

            header(
                'Location: ' . rtrim(APP_URL, '/') .
                '/google/oauth/success'
            );
            exit;

        } catch (Throwable $e) {
            error_log(
                'Google OAuth callback error: ' . $e->getMessage()
            );

            http_response_code(500);

            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );
        }
    }

    /**
     * Display successful connection.
     */
    public function success(): void
    {
        echo '<h2>Servora Gmail connected successfully!</h2>';
        echo '<p>Your Google refresh token has been saved.</p>';
        echo '<p>You can now send emails through the Gmail API.</p>';
    }
}
