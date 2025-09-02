<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'db_helper.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit();
}

$conn = connect();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check if all required fields exist in POST data
    if (!isset($_POST['full_name']) || !isset($_POST['email']) || !isset($_POST['username']) || !isset($_POST['password'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
        exit();
    }

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(16)); // Generates a 32-char hex token

    if (!empty($full_name) && !empty($email) && !empty($username) && !empty($password)) {
        $conn = connect();
        $sql = "INSERT INTO ba_users (full_name, email, username, password, role, token)
        VALUES (?, ?, ?, ?, 'admin', ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $full_name, $email, $username, $hashed_password, $token);

        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
            $conn->close();
            exit();
        }

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Admin added successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add admin. Username or email might be taken.']);
        }

        $stmt->close();
        $conn->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>