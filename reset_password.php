<?php
session_start();
require_once 'db_helper.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $user = getUserByResetToken($token);

    if ($user) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $newPassword = $_POST['password'];
            $confirmPassword = $_POST['confirmpassword'];

            if (strlen($newPassword) < 8) {
                $_SESSION['error'] = "Password must be at least 8 characters long!";
            } elseif (!preg_match('/[A-Z]/', $newPassword)) {
                $_SESSION['error'] = "Password must contain at least one uppercase letter!";
            } elseif (!preg_match('/[a-z]/', $newPassword)) {
                $_SESSION['error'] = "Password must contain at least one lowercase letter!";
            } elseif (!preg_match('/[0-9]/', $newPassword)) {
                $_SESSION['error'] = "Password must contain at least one number!";
            } elseif (!preg_match('/[\W]/', $newPassword)) {
                $_SESSION['error'] = "Password must contain at least one special character!";
            } elseif ($newPassword !== $confirmPassword) {
                $_SESSION['error'] = "Passwords do not match!";
            } else {
                updatePassword($user['email'], $newPassword);
                deleteResetToken($user['email'], $token);

                $_SESSION['success'] = "Your password has been reset successfully!";
                header('Location: index.php');
                exit();
            }
        }
    } else {
        $_SESSION['error'] = "This token has expired. Please <a href='forgot_password.php'>request a new password reset</a>.";
    }
} else {
    $_SESSION['error'] = "No token provided.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="style/reset_password.css">
</head>
<body>
    <div class="reset-container">
        <div class="reset-box">
            <div class="reset-left">
                <img src="uploads/lolologo.png" alt="B.B Alert Logo">
            </div>
            <div class="reset-right">
                <h2>Create your New Password</h2>
                <form action="reset_password.php?token=<?php echo htmlspecialchars($_GET['token'] ?? ''); ?>" method="POST">
                    <div class="input-container">
                        <input type="password" name="password" id="password" placeholder="Password" required>
                        <span class="toggle-password" onclick="togglePassword('password')">👁️</span>
                    </div>
                    <div class="input-container">
                        <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password" required>
                        <span class="toggle-password" onclick="togglePassword('confirmpassword')">👁️</span>
                    </div>
                    <div id="password-strength" class="strength-meter"></div>

                    <button type="submit">Proceed</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            field.type = field.type === "password" ? "text" : "password";
        }

        document.addEventListener("DOMContentLoaded", function () {
            const passwordField = document.getElementById("password");
            const confirmPasswordField = document.getElementById("confirmpassword");
            const strengthMeter = document.getElementById("password-strength");

            passwordField.addEventListener("input", function () {
                const password = passwordField.value;
                let strength = "";
                
                if (password.length >= 8 && /[A-Z]/.test(password) && /[a-z]/.test(password) && /[0-9]/.test(password) && /[\W]/.test(password)) {
                    strength = "Strong";
                    strengthMeter.style.color = "green";
                } else if (password.length >= 6) {
                    strength = "Medium";
                    strengthMeter.style.color = "orange";
                } else {
                    strength = "Weak";
                    strengthMeter.style.color = "red";
                }

                strengthMeter.textContent = `Password Strength: ${strength}`;
            });

            confirmPasswordField.addEventListener("input", function () {
                if (confirmPasswordField.value !== passwordField.value) {
                    confirmPasswordField.setCustomValidity("Passwords do not match!");
                } else {
                    confirmPasswordField.setCustomValidity("");
                }
            });
        });
    </script>
</body>
</html>
