<?php
session_start();
require_once 'db_helper.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: homepage.php");
    exit();
}

$conn = $conn;

// Fetch user details
$sql = "SELECT user_id, full_name, email, role FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Alert Dashboard</title>
    <link rel="stylesheet" href="style/udash.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo-container">
            <img src="uploads/lolologo.png" alt="Bike Alert Logo">
        </div>
        <h2><a href="homepage.php">Bike Alert</a></h2>
        <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="my_account.php">My Account</a></li>
            <li><a href="controls.php">Controls</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="content">
        <h1>Welcome to Bike Alert Dashboard</h1>
        <p>Manage your settings and controls from here.</p>
    </div>
</body>
</html>
