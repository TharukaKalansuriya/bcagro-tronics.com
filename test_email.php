<?php
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'bcagro@gmail.com';
    $mail->Password = 'wusw bokr qyui ulbd'; // From Step 1.2
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    
    $mail->setFrom('bcagro@gmail.com', 'Test');
    $mail->addAddress('bcagro@gmail.com');
    
    $mail->Subject = 'Test Email';
    $mail->Body = 'If you receive this, setup is working!';
    
    $mail->send();
    echo 'SUCCESS! Test email sent.';
} catch (Exception $e) {
    echo 'ERROR: ' . $mail->ErrorInfo;
}
?>