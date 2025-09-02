<?php
session_start();
require_once 'db_helper.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle form submission for updating admin
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $admin_id = $_POST['update_admin_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $phone_number = trim($_POST['phone_number']);

    if (!empty($full_name) && !empty($email) && !empty($username) && !empty($phone_number)) {
        $conn = connect();

        // Update the admin details
        $sql = "UPDATE ba_users SET full_name = ?, email = ?, username = ?, phone_number = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $full_name, $email, $username, $phone_number, $admin_id);

        if ($stmt->execute()) {
            $success_message = "Admin updated successfully!";
        } else {
            $error_message = "Failed to update admin.";
        }

        $stmt->close();
        $conn->close();
    } else {
        $error_message = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin</title>
</head>
<body>
    <div class="container">
        <?php if (isset($success_message)) echo "<p class='success'>$success_message</p>"; ?>
        <?php if (isset($error_message)) echo "<p class='error'>$error_message</p>"; ?>
    </div>
</body>
</html>
