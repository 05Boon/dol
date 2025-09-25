<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../vendor/autoload.php';

$email = isset($_POST['email']) ? trim($_POST['email']) : '';

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid or missing email address.");
}

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->SMTPDebug = SMTP::DEBUG_OFF;        // Change to DEBUG_SERVER if you want verbose logs
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'derrick.chebulobi@strathmore.edu';      // Your Gmail address
    $mail->Password   = 'okce orqd aqhs jxyq';     // Your Gmail app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    // Recipients
    $mail->setFrom('derrick.chebulobi@strathmore.edu', 'Derrick Barasa');
    $mail->addAddress('barasaderrick44@gmail.com' ); // Dynamic recipient from form

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Welcome to postgres';
    $mail->Body    = 'Let us get started!</b>';

    $mail->send();
    echo "Welcome email sent successfully to $email";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
