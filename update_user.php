<?php
session_start();
require_once 'db_helper.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_profile.php?error=Unauthorized access!");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = connect();

// Get and sanitize user data from POST
$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$phone_number = trim($_POST['phone_number']);

// Basic validation
if (empty($full_name) || empty($email) || empty($phone_number)) {
    header("Location: user_profile.php?error=All fields are required!");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: user_profile.php?error=Invalid email format!");
    exit();
}

// Prepare and execute SQL query
$sql = "UPDATE ba_users SET full_name = ?, email = ?, phone_number = ? WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $full_name, $email, $phone_number, $user_id);

if ($stmt->execute()) {
    header("Location: user_profile.php?success=Profile updated successfully!");
} else {
    header("Location: user_profile.php?error=Database error updating profile");
}

$stmt->close();
$conn->close();
?>
