<?php

use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/vendor/autoload.php';

function sendVerificationEmail($email, $verifyLink)
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'localhost';
    $mail->Port = 1025;
    $mail->SMTPAuth = false;

    $mail->setFrom('no-reply@newtonacademy.com', 'Newton Academy');
    $mail->addAddress($email);

    $mail->Subject = 'Verify Your Newton Academy Email';

    $mail->Body =
        "Welcome to Newton Academy!\n\n" .
        "Please verify your email by clicking the link below:\n\n" .
        $verifyLink . "\n\n" .
        "This link will expire in 30 minutes.";

    return $mail->send();
}

//FUNCTION FOR RESET PASSWORD FOR FORGET.PHP

function sendPasswordResetEmail($email, $resetLink)
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'localhost';
    $mail->Port = 1025;
    $mail->SMTPAuth = false;

    $mail->setFrom('no-reply@newtonacademy.com', 'Newton Academy');
    $mail->addAddress($email);

    $mail->Subject = 'Reset Your Newton Academy Password ';

    $mail->Body = 
             "Hello!\n\n" .
             "We received a request to reset your Newton Academy Password.\n\n" . 
             "Click the Link below to create a new Password :\n\n" .
             $resetLink . "\n\n" . 
             "This Link will Expire in 30 minutes.\n\n" . 
             "If you did not request for Password Reset , you can safely ignore this email.\n\n" . 
             "Newton Academy";

    return $mail->send();
}