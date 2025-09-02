<?php
$server = 'localhost';
$user = 'oubomnof_bikeTheft';
$pass = 'F.zsydd]wvl9';
$dbname = 'oubomnof_bikeTheft';

// Create connection
$conn = new mysqli($server, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to establish a new database connection
function connect() {
    $server = 'localhost';
    $user = 'oubomnof_bikeTheft';  // Ensure this is a string
    $pass = 'F.zsydd]wvl9';  // Ensure this is a string
    $dbname = 'oubomnof_bikeTheft';

    // Debugging check
    if (!is_string($server) || !is_string($user) || !is_string($pass) || !is_string($dbname)) {
        die("Database connection error: Invalid parameters.");
    }

    $conn = new mysqli($server, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    }

    return $conn;
}

// Get user by email
function getUserByEmail($email) {
    $conn = connect();
    $stmt = $conn->prepare("SELECT * FROM ba_users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user ? $user : false;
}

function getUser($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT user_id, username, full_name, email, phone_number, status, profile_picture FROM ba_users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function getProfilePicturePath($filename) {
    if (empty($filename)) {
        return 'uploads/default.png';
    }

    // Check if the file exists
    $filepath = 'uploads/' . $filename;
    if (file_exists($filepath)) {
        return $filepath;
    }

    return 'uploads/default.png';
}

// Store the reset token in the database
function storeResetToken($email, $token) {
    $conn = connect();
    $stmt = $conn->prepare("INSERT INTO ba_password_resets (email, token, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $email, $token);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}

// Get the user by the reset token
function getUserByResetToken($token) {
    $conn = connect();
    $stmt = $conn->prepare("SELECT * FROM ba_password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user;
}

// Update the user's password
function updatePassword($email, $newPassword) {
    $conn = connect();
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE ba_users SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $hashedPassword, $email);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

// Delete the reset token after successful password reset
function deleteResetToken($email) {
    $conn = connect();
    $stmt = $conn->prepare("DELETE FROM ba_password_resets WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

// Check if the token has expired
function isTokenExpired($timestamp) {
    $expiryTime = 3600; // 1 hour
    return (time() - strtotime($timestamp)) > $expiryTime;
}
?>
