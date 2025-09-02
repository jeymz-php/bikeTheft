<?php
session_start();
require_once 'db_helper.php'; // Ensure this file has a function to add users

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Hash password

    if (!empty($full_name) && !empty($email) && !empty($username) && !empty($password)) {
        $conn = connect();
        $sql = "INSERT INTO ba_users (full_name, email, username, password, role) VALUES (?, ?, ?, ?, 'admin')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $full_name, $email, $username, $hashed_password);

        if ($stmt->execute()) {
            $success_message = "Admin added successfully!";
        } else {
            $error_message = "Failed to add admin. Username or email might be taken.";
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
    <title>Add Admin</title>
    <link rel="stylesheet" href="style/add_admin.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Add New Admin</h2>
            <?php if (isset($success_message)) echo "<p class='success'>$success_message</p>"; ?>
            <?php if (isset($error_message)) echo "<p class='error'>$error_message</p>"; ?>
            <form method="POST" action="">
                <label for="full_name">Full Name:</label>
                <input type="text" name="full_name" required>

                <label for="email">Email:</label>
                <input type="email" name="email" required>

                <label for="username">Username:</label>
                <input type="text" name="username" required>

                <label for="password">Password:</label>
                <input type="password" name="password" required>

                <button type="submit">Add Admin</button>
            </form>
            <button onclick="history.back()" class="back-button">Back to Dashboard</button> </div>
        <div class="illustration">
            <img src="uploads/BB Alert Logo.png" alt="Admin Illustration">
        </div>
    </div>
</body>
</html>