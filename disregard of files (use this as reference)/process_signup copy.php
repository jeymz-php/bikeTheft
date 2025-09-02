<?php
session_start();
require_once 'db_helper.php'; // Ensure DB connection is available

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// reCAPTCHA Secret Key
$secretKey = "6LcSn-wqAAAAAIx20VZouFnXZJGTEVB3w-Z8ZJuh";
$recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

if (empty($recaptchaResponse)) {
    $_SESSION['error'] = "Please complete the CAPTCHA.";
    header("Location: signup.php");
    exit();
}

// Verify CAPTCHA with Google API
$verifyURL = "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse";
$response = file_get_contents($verifyURL);
$responseData = json_decode($response);

if (!$responseData->success) {
    $_SESSION['error'] = "CAPTCHA verification failed. Please try again.";
    header("Location: signup.php");
    exit();
}

$full_name = $_POST['full_name'];
$password = $_POST['password'];
$username = $_POST['username'];
$email = $_POST['email'];
$phone_number = $_POST['phone_number'];
$confirmpassword = $_POST['confirmpassword'];
$role = 'user'; // Default role

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' && isset($_POST['role']) && $_POST['role'] === 'admin') {
    $role = 'admin';
}

// Password Validation
if (strlen($password) < 8) {
    $_SESSION['error'] = 'Password must be at least 8 characters long.';
    header("Location: signup.php");
    exit();
}

if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    $_SESSION['error'] = 'Password must contain at least one uppercase letter, one lowercase letter, and one number.';
    header("Location: signup.php");
    exit();
}

if ($password !== $confirmpassword) {
    $_SESSION['error'] = 'Passwords do not match.';
    header("Location: signup.php");
    exit();
}

// Email Validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Invalid email format.';
    header("Location: signup.php");
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$conn = new mysqli('localhost', 'root', '', 'bikealert_db');

if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
} else {
    // Check if username already exists
    $check_username_stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $check_username_stmt->bind_param("s", $username);
    $check_username_stmt->execute();
    $check_username_result = $check_username_stmt->get_result();

    if ($check_username_result->num_rows > 0) {
        $_SESSION['error'] = 'This username is already in use. Please choose a different username.';
        header("Location: signup.php");
        exit();
    }
    $check_username_stmt->close();

    // Check if email already exists
    $check_email_stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check_email_stmt->bind_param("s", $email);
    $check_email_stmt->execute();
    $check_email_result = $check_email_stmt->get_result();

    if ($check_email_result->num_rows > 0) {
        $_SESSION['error'] = 'This email address is already registered. Please use a different email.';
        header("Location: signup.php");
        exit();
    }
    $check_email_stmt->close();

    $stmt = $conn->prepare("INSERT INTO users (full_name, password, username, email, phone_number, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $full_name, $hashed_password, $username, $email, $phone_number, $role);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . $stmt->error;
        header("Location: signup.php");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>
