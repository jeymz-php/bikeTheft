<?php
session_start();
include 'db_helper.php'; // Ensure database connection

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // ✅ Update `logged_status` to 0 (User Logged Out)
    $stmt = $conn->prepare("UPDATE ba_users SET logged_status = 0 WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
}

// Unset and destroy session
session_unset();
session_destroy();

// Redirect to homepage
header("Location: index.php");
exit();
?>
