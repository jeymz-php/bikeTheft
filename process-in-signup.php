<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'db_helper.php';
require 'vendor/autoload.php'; // Load PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json'); // Ensure JSON response

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

    // Validate required fields
    if (!$fullname || !$username || !$email || !$contact || !$password || !$confirm_password) {
        echo json_encode(["success" => false, "message" => "❌ All fields are required."]);
        exit;
    }

    // Validate password format
    $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&.])[A-Za-z\d@$!%*?&.]{8,}$/';
    if (!preg_match($passwordPattern, $password)) {
        echo json_encode(["success" => false, "message" => "❌ Password must be at least 8 characters long and include an uppercase, lowercase, number, and special character (@$!%*?&.)."]);
        exit;
    }

    // Validate password match
    if ($password !== $confirm_password) {
        echo json_encode(["success" => false, "message" => "❌ Passwords do not match."]);
        exit;
    }

    // Validate Google reCAPTCHA
    $recaptchaSecretKey = "6LeEg_IqAAAAAO9wuv9opTcefZsUWqxZOyCpx3Ac"; // Replace with your actual reCAPTCHA secret key
    if (empty($recaptchaResponse)) {
        echo json_encode(["success" => false, "message" => "❌ Please complete the reCAPTCHA."]);
        exit;
    }

    $recaptchaVerify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptchaSecretKey}&response={$recaptchaResponse}");
    $recaptchaData = json_decode($recaptchaVerify, true);

    if (!$recaptchaData['success']) {
        echo json_encode(["success" => false, "message" => "❌ reCAPTCHA verification failed. Please try again."]);
        exit;
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $conn = connect();

    // Check if username or email already exists
    $checkQuery = "SELECT user_id FROM ba_users WHERE username = ? OR email = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("ss", $username, $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "❌ Username or Email is already taken."]);
        $checkStmt->close();
        $conn->close();
        exit;
    }
    $checkStmt->close();

    // Generate a random token for email verification
    $token = bin2hex(random_bytes(16));
    $verified = 0; // Default to not verified
    $role = "user"; // Default role for new users
    $defaultProfilePicture = "profile-icon.jpg"; // Set default profile picture

    // Insert user into database
    $sql = "INSERT INTO ba_users (username, password, role, full_name, email, phone_number, token, verified, profile_picture) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssis", $username, $hashedPassword, $role, $fullname, $email, $contact, $token, $verified, $defaultProfilePicture);

    if ($stmt->execute()) {
        // ✅ Send verification email using PHPMailer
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
            $mail->addAddress($email, $fullname); // Ensure email is valid before sending
            $mail->isHTML(true);
            $mail->Subject = "Verify Your Email";
            $verify_link = "https://bsit-ucc.com/bikeTheft/verify-email.php?token=$token";
            $mail->Body = "Click the link below to verify your email:<br><a href='$verify_link'>$verify_link</a>";

            if (!$mail->send()) {
                echo json_encode(["success" => false, "message" => "❌ Email sending failed: " . $mail->ErrorInfo]);
                exit();
            }

            echo json_encode(["success" => true, "message" => "✅ Account registered successfully! Check your email for verification."]);
            exit();
        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "❌ Email could not be sent. Error: " . $e->getMessage()]);
            exit();
        }
    } else {
        echo json_encode(["success" => false, "message" => "❌ An error occurred during registration."]);
        exit();
    }
}
?>
