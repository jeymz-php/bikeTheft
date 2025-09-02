<?php
session_start();
require_once 'db_helper.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if (isset($_POST['id'])) {
    $message_id = intval($_POST['id']);
    $admin_id = $_SESSION['user_id'];
    
    // Update the message as read and record who read it
    $query = "UPDATE ba_contact_messages SET is_read = 1, read_by = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $admin_id, $message_id);
    $result = mysqli_stmt_execute($stmt);
    
    if ($result) {
        // Get admin details from ba_users
        $query = "SELECT username, full_name FROM ba_users WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $admin_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($result);
        
        echo json_encode([
            'success' => true,
            'admin_username' => $admin['username'],
            'admin_full_name' => $admin['full_name']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>