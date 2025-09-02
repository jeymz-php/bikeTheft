<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'db_helper.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';
require __DIR__ . '/PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $user = getUserByEmail($email);

    if ($user) {
        // Generate reset token
        $resetToken = bin2hex(random_bytes(16));
        $timestamp = date("Y-m-d H:i:s");
        storeResetToken($email, $resetToken, $timestamp);

        // Create the reset link
        $resetLink = "https://bsit-ucc.com/bikeTheft/reset_password.php?token=$resetToken";

        // Send email with PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'mail.bsit-ucc.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bikealert.2024@bsit-ucc.com';
            $mail->Password = 'gEx?eON^z.t.';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            $mail->setFrom('bikealert.2024@bsit-ucc.com', 'Bike Alert');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body = "Click the link below to reset your password:<br><a href='$resetLink'>$resetLink</a>";

            $mail->send();

            // Send success response for AJAX
            echo "An email with password reset instructions has been sent. Please check your inbox or spam folder.";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        // Send error response for AJAX if user not found
        echo "Email address not found.";
    }
}
?>
