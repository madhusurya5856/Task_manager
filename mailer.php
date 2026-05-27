<?php
// Centralized mail helper using PHPMailer
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Sends an email using Gmail SMTP and Google App Password.
 *
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $htmlContent HTML body content
 * @param string $altText Optional plain text alternative
 * @return bool|string True on success, or error message on failure
 */
function sendEmail($to, $subject, $htmlContent, $altText = '') {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'madhusurya5856@gmail.com';
        $mail->Password   = 'Ttwe xrab yhoo ebnk'; // Google App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('madhusurya5856@gmail.com', 'TaskFlow Pro');
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlContent;
        $mail->AltBody = $altText ?: strip_tags($htmlContent);

        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Mailer Error: {$mail->ErrorInfo}";
    }
}
