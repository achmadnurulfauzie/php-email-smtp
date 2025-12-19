<?php

// =========================
// LOAD PHPMAILER MANUALLY (NO COMPOSER)
// =========================
require __DIR__ . '/phpmailer/PHPMailer.php';
require __DIR__ . '/phpmailer/SMTP.php';
require __DIR__ . '/phpmailer/Exception.php';
require __DIR__ . '/config/env-loader.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// =========================
// LOAD ENVIRONMENT CONFIGURATION
// =========================
EnvLoader::load(__DIR__ . '/.env');

// =========================
// INITIALIZE MAIL INSTANCE
// =========================
$mail = new PHPMailer(true);

try {
    // =========================
    // CONFIGURE SMTP FROM ENVIRONMENT
    // =========================
    $mail->isSMTP();
    $mail->Host       = EnvLoader::get('SMTP_HOST');
    $mail->SMTPAuth   = EnvLoader::get('SMTP_AUTH') === 'true';
    $mail->Username   = EnvLoader::get('SMTP_USERNAME');
    $mail->Password   = EnvLoader::get('SMTP_PASSWORD');
    $mail->Port       = (int)EnvLoader::get('SMTP_PORT');
    
    // Determine SMTPSecure based on configured port
    $port = (int)EnvLoader::get('SMTP_PORT');
    $mail->SMTPSecure = $port === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;

    // Configure debug level from environment
    $mail->SMTPDebug = (int)EnvLoader::get('SMTP_DEBUG', 0);

    // =========================
    // SET MAIL HEADERS FROM ENVIRONMENT
    // =========================
    $mail->setFrom(
        EnvLoader::get('MAIL_FROM_EMAIL'),
        EnvLoader::get('MAIL_FROM_NAME')
    );

    $mail->addAddress(
        EnvLoader::get('MAIL_TO_EMAIL'),
        EnvLoader::get('MAIL_TO_NAME')
    );

    // =========================
    // CONFIGURE EMAIL CONTENT
    // =========================
    $mail->isHTML(true);
    $mail->Subject = '[TEST] SMTP Configuration Test - PHP Native (No Composer)';

    $encryption = $port === 465 ? 'SMTPS (SSL)' : 'STARTTLS';
    
    $mail->Body = '
        <h3>SMTP Configuration Test Email</h3>
        <p>This email was sent using <b>PHP Native + PHPMailer without Composer</b>.</p>
        <p><b>Server:</b> ' . htmlspecialchars(EnvLoader::get('SMTP_HOST')) . '</p>
        <p><b>Port:</b> ' . htmlspecialchars(EnvLoader::get('SMTP_PORT')) . '</p>
        <p><b>Encryption:</b> ' . $encryption . '</p>
        <p><b>From:</b> ' . htmlspecialchars(EnvLoader::get('MAIL_FROM_EMAIL')) . '</p>
        <p><b>To:</b> ' . htmlspecialchars(EnvLoader::get('MAIL_TO_EMAIL')) . '</p>
        <p>Status: <span style="color:green">SUCCESS</span></p>
        <hr>
        <small>Automated test email - No Composer Required</small>
    ';

    $mail->AltBody = 'SMTP Configuration Test Email - SUCCESS';

    // =========================
    // SEND EMAIL
    // =========================
    $mail->send();
    echo "✓ Email sent successfully\n";

} catch (Exception $e) {
    echo "✗ Failed to send email\n";
    echo "Error: " . $mail->ErrorInfo . "\n";
}

