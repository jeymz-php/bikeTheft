<?php
session_start();
ini_set('display_errors', 0); // Avoid displaying raw errors to client
ini_set('log_errors', 1);
ini_set('error_log', 'login_errors.log');
error_reporting(E_ALL);

include 'db_helper.php'; // Ensure this file handles DB connection

header("Content-Type: application/json"); // Set JSON response header

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = $_POST['username']; // Can be either username or email
    $password = $_POST['password'];

    // Fetch user data (check if input is a username OR an email)
    $sql = "SELECT user_id, username, email, password, role, verified FROM ba_users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Check if the account is verified
        if ($row['verified'] == 0) {
            echo json_encode([
                "success" => false,
                "message" => "❌ Your email is not verified. Please check your email or spam folder."
            ]);
            exit();
        }

        // Verify password
        if (password_verify($password, $row['password'])) {
            // Store session variables
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];

            // ✅ Update `logged_status` to 1 (User Logged In)
            $update_sql = "UPDATE ba_users SET logged_status = 1 WHERE user_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("i", $row['user_id']);
            $update_stmt->execute();
            $update_stmt->close();

            // Send JSON response instead of redirecting
            echo json_encode([
                "success" => true,
                "message" => "✅ Login successful!",
                "role" => $row['role']
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "❌ Invalid password!"
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "message" => "❌ User not found!"
        ]);
    }

    $stmt->close();
    $conn->close();
    exit();
}
?>
