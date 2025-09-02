<?php
session_start();
require 'db_helper.php';
require 'vendor/autoload.php'; // Load PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recaptchaSecret = "6LcSn-wqAAAAAIx20VZouFnXZJGTEVB3w-Z8ZJuh";
    $recaptchaResponse = $_POST['g-recaptcha-response'];

    $verifyResponse = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecret&response=$recaptchaResponse");
    $responseData = json_decode($verifyResponse);

    if (!$responseData->success) {
        $_SESSION['error'] = "<span class='error-message'>Please complete the CAPTCHA.</span>";
        header("Location: signup2.php");
        exit();
    }

    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $terms = isset($_POST['terms']);

    if (!$terms) {
        $_SESSION['error'] = "<span class='error-message'>You must agree to the terms and privacy policy.</span>";
        header("Location: signup2.php");
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "<span class='error-message'>Passwords do not match.</span>";
        header("Location: signup2.php");
        exit();
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(16));

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "<span class='error-message'>Username or email already exists.</span>";
        header("Location: signup2.php");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, phone_number, password, token, verified) VALUES (?, ?, ?, ?, ?, ?, 0)");
    $stmt->bind_param("ssssss", $fullname, $username, $email, $phone_number, $passwordHash, $token);

    if ($stmt->execute()) {
        // Send verification email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Use Gmail SMTP
            $mail->SMTPAuth = true;
            $mail->Username = 'bikealert.2024@gmail.com'; // Your Gmail
            $mail->Password = 'tnca agti krdm jrha'; // Your App Password (not your Gmail password)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('bikealert.2024@gmail.com', 'Bike Alert');
            $mail->addAddress($email, $fullname);

            $mail->isHTML(true);
            $mail->Subject = "Verify Your Email";
            $verify_link = "http://localhost/newbiketheft/bikeTheft/verify-email.php?token=$token";
            $mail->Body = "Click the link below to verify your email:<br><a href='$verify_link'>$verify_link</a>";

            $mail->send();
            
            echo "<script>
                    alert('Registration successful! Check your email for verification.');
                    setTimeout(() => { window.location.href = 'login2.php'; }, 2000);
                  </script>";
        } catch (Exception $e) {
            $_SESSION['error'] = "<span class='error-message'>Email could not be sent. Mailer Error: {$mail->ErrorInfo}</span>";
            header("Location: signup2.php");
        }
    } else {
        $_SESSION['error'] = "<span class='error-message'>Error during registration. Please try again.</span>";
        header("Location: signup2.php");
    }
    exit();
}
