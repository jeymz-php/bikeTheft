<?php
session_start();
require_once 'db_helper.php';

// Verify admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Invalid request method.";
    header("Location: admin_accounts.php");
    exit();
}

// Get form data
$user_id = filter_input(INPUT_POST, 'user_id', FILTER_SANITIZE_NUMBER_INT);
$role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING);
$status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);

// Validate inputs
if (empty($user_id) || !in_array($role, ['user', 'admin']) || !in_array($status, ['active', 'inactive', 'suspended'])) {
    $_SESSION['error'] = "Invalid input data.";
    header("Location: admin_accounts.php");
    exit();
}

// Update user in database
try {
    $stmt = $conn->prepare("UPDATE ba_users SET role = ?, status = ? WHERE user_id = ?");
    $stmt->bind_param("ssi", $role, $status, $user_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "User updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating user: " . $stmt->error;
    }

    $stmt->close();
} catch (Exception $e) {
    $_SESSION['error'] = "Database error: " . $e->getMessage();
}

$conn->close();
header("Location: admin_accounts.php");
exit();
?>
