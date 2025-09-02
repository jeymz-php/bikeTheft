<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

$debug_log = "debug_log.txt"; 
file_put_contents($debug_log, json_encode($_POST) . PHP_EOL, FILE_APPEND);

require 'db_helper.php'; // Ensure database helper is included

$fullname = $_POST['fullname'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$contact = $_POST['contact'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

if (!$fullname || !$username || !$email || !$contact || !$password || !$confirm_password) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

// Validate passwords match
if ($password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
    exit;
}

$recaptchaSecretKey = "6LeEg_IqAAAAAO9wuv9opTcefZsUWqxZOyCpx3Ac";

if (empty($recaptchaResponse)) {
    echo json_encode(['success' => false, 'message' => 'reCAPTCHA response is missing.']);
    exit;
}

$recaptchaVerify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecretKey&response=$recaptchaResponse");
$recaptchaData = json_decode($recaptchaVerify, true);

error_log(json_encode($recaptchaData));

if (!$recaptchaData["success"]) {
    echo json_encode(['success' => false, 'message' => 'reCAPTCHA verification failed.']);
    exit;
}

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$conn = connect();

// ✅ **Check if Username OR Email already exists**
$checkQuery = "SELECT user_id FROM users WHERE username = ? OR email = ?";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->bind_param("ss", $username, $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Username or Email is already taken.']);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// ✅ **Proceed with inserting new user if validation passes**
$sql = "INSERT INTO users (username, password, role, full_name, email, phone_number, token, verified) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

// Generate a random token for email verification
$token = bin2hex(random_bytes(16));
$verified = 0;
$role = "user";

$stmt->bind_param("sssssssi", $username, $hashedPassword, $role, $fullname, $email, $contact, $token, $verified);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Account registered successfully! Check your email for verification.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error registering account.']);
}

$stmt->close();
$conn->close();
?>
