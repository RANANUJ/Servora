
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService
{
    /**
     * Send an email using Gmail SMTP.
     *
     * @param string $toEmail Recipient email address
     * @param string $toName Recipient name
     * @param string $subject Email subject
     * @param string $htmlBody HTML email content
     * @param string $plainBody Optional plain-text content
     *
     * @return bool
     */
    public function send(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody,
        string $plainBody = ''
    ): bool {

        $mail = new PHPMailer(true);

        try {

            // Read SMTP settings from environment variables.

            $host = getenv('MAIL_HOST') ?: 'smtp.gmail.com';
            $port = (int) (getenv('MAIL_PORT') ?: 587);
            $username = getenv('MAIL_USERNAME') ?: '';
            $password = getenv('MAIL_PASSWORD') ?: '';
            $fromAddress = getenv('MAIL_FROM_ADDRESS') ?: $username;
            $fromName = getenv('MAIL_FROM_NAME') ?: 'Servora';

            // Check required configuration.

            if (
                empty($username) ||
                empty($password) ||
                empty($fromAddress)
            ) {
                throw new \RuntimeException(
                    'Mail SMTP configuration is incomplete.'
                );
            }

            // Configure SMTP connection.

            $mail->isSMTP();
            $mail->Host = $host;
            $mail->SMTPAuth = true;
            $mail->Username = $username;
            $mail->Password = $password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $port;

            // Email settings.

            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);

            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($toEmail, $toName);

            $mail->Subject = $subject;
            $mail->Body = $htmlBody;

            $mail->AltBody = $plainBody !== ''
                ? $plainBody
                : trim(strip_tags($htmlBody));

            // Send email.

            return $mail->send();

        } catch (\Throwable $e) {

            // Log errors without exposing SMTP credentials.

            error_log(
                'Servora email delivery failed: ' . $e->getMessage()
            );

            return false;

        }
    }
}
