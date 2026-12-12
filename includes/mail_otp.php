<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/../phpmailer/PHPMailer.php';
require_once __DIR__ . '/../phpmailer/SMTP.php';
require_once __DIR__ . '/../phpmailer/Exception.php';

function send_otp_email(string $toEmail, string $toName, string $otp): bool
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = app_setting('SMTP_HOST', '127.0.0.1');
        $mail->Port = (int) app_setting('SMTP_PORT', '1025');
        $mail->Username = app_setting('SMTP_USER');
        $mail->Password = app_setting('SMTP_PASSWORD');
        $mail->SMTPAuth = $mail->Username !== '';
        $mail->SMTPSecure = app_setting('SMTP_ENCRYPTION');
        $mail->SMTPAutoTLS = $mail->SMTPSecure !== '';
        $mail->CharSet = 'UTF-8';

        $mail->setFrom(app_setting('SMTP_FROM', 'portal@demo-campus.test'), 'Demo Campus Portal');
        $mail->addAddress($toEmail, $toName);

        $safeName = htmlspecialchars($toName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $mail->isHTML(true);
        $mail->Subject = 'Your Demo Campus Portal Login Code';
        $mail->Body = "<p>Hello <strong>{$safeName}</strong>,</p>"
            . "<p>Your one-time login code is <strong>{$otp}</strong>.</p>"
            . '<p>This code expires in five minutes.</p>';
        $mail->AltBody = "Your one-time login code is {$otp}. It expires in five minutes.";

        return $mail->send();
    } catch (Exception $error) {
        error_log('Could not send the admin verification email: ' . $error->getMessage());
        return false;
    }
}
