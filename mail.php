<?php
require_once COREPATH.'/include/PHPMailer/src/Exception.php';
require_once COREPATH.'/include/PHPMailer/src/PHPMailer.php';
require_once COREPATH.'/include/PHPMailer/src/SMTP.php';
require_once COREPATH.'/include/PHPMailer/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sis_send_mail($to, $subject, $message) {
    try {
        // Create a new instance of PHPMailer
        $mail = new PHPMailer(true);

        // Configure the SMTP settings
        $mail->SMTPDebug = false;
        $mail->isSMTP();
        $mail->Host       = SMTPHOST;
        $mail->SMTPAuth   = SMTPAUTH;
        $mail->Username   = SMTPUSER;
        $mail->Password   = SMTPPASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = SMTPPORT;

        // Set the sender, recipient, and email content
        $mail->setFrom(SMTPUSER, SITENAME);
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        // Send the email
        $mail->send();

        // Return success message
        return 'success';
    } catch (Exception $e) {
        // Return error message
        return 'failed';
    }
}
