<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Correct path (CASE-SENSITIVE)
require __DIR__ . '/Mailer/src/PHPMailer.php';
require __DIR__ . '/Mailer/src/SMTP.php';
require __DIR__ . '/Mailer/src/Exception.php';

$config = require __DIR__ . '/email-config.php';

function sendMail($to, $subject, $body)
{
    global $config;

    $mail = new PHPMailer(true);

    try {
        // 🔍 ENABLE DEBUG (remove after testing)
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = 'error_log';

        $mail->isSMTP();
        $mail->Host       = $config['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['username'];
        $mail->Password   = $config['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $config['port'];

        // Sender
        $mail->setFrom($config['from_email'], $config['from_name']);

        // Receiver
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        return $mail->send();

    } catch (Exception $e) {
        error_log("MAIL ERROR: " . $mail->ErrorInfo);
        return false;
    }
}
