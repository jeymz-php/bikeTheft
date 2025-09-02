<?php
session_start();
require_once 'db_helper.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepare a secure SQL statement to check user existence
    $stmt = $conn->prepare("SELECT user_id, username, password, role, verified FROM ba_users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id, $username, $hashed_password, $role, $verified);
        $stmt->fetch();

        // Check if the user is verified
        if ($verified == 0) {
            $_SESSION['error'] = "Your email is not verified. Please check your inbox.";
            header("Location: login2.php");
            exit();
        }

        // Ensure password field is not empty before verifying
        if (!empty($hashed_password) && password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            if ($role === 'admin') {
                header("Location: admin_dashboard.php");
                exit();
            } else {
                header("Location: user_dashboard.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "Invalid password. Please try again.";
        }
    } else {
        $_SESSION['error'] = "User not found. Please check your credentials.";
    }

    $stmt->close();
    $conn->close();

    header("Location: login2.php");
    exit();
}
?>
