<?php
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Gmail's SMTP server
    $mail->SMTPAuth = true;
    $mail->Username = 'CecErmsystem@gmail.com'; // Your Gmail address
    $mail->Password = 'lkbm iccn qgxo vdly'; // Your Gmail password or app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipients
    $mail->setFrom('CecErmsystem@gmail.com', '=CecErmsAdmin!');
    $mail->addAddress('donatillo121@gmail.com', 'Don Atillo'); // First recipient
    $mail->addAddress('cristinejeancolina@gmail.com', 'cristine Jean'); // First recipient
    $mail->addAddress('tnecnivbayadog@gmail.com', ' vincent Bayadog'); // First recipient
    $mail->addAddress('marloujerezon.anhs@gmail.com', ' vincent Bayadog'); // First recipient

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Test Email';
    $mail->Body    = 'Your request has been noticed check your Erms';
    $mail->AltBody = 'This is a test email sent using PHPMailer and Composer! (Plain Text)';

    $mail->send();
    echo 'Email has been sent successfully';
} catch (Exception $e) {
    echo "Email could not be sent. Error: {$mail->ErrorInfo}";
}
?>
