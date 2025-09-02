<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Alert - Login</title>
    <link rel="stylesheet" href="style/logins.css">
    <link rel="stylesheet" href="style/darkmode.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .password-container {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo-container">
            <a href="index.php"><img src="uploads/logo.png" alt="Bike Theft Alert Logo" class="logo" style="width: 100px; height: auto;"></a>
            <span class="logo-text">Bike Theft Alert</span>
        </div>

        <div class="login-box-wrapper">
            <div class="login-box">
                <div class="login-header">
                    <header>Login</header>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="error-bubble"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <form action="process_login.php" method="post">
                    <div class="input-box">
                        <input type="text" class="input-field" name="login" placeholder="Username or Email" required>
                    </div>
                    <div class="input-box password-container">
                        <input type="password" class="input-field" name="password" id="password" placeholder="Password" required>
                        <span class="password-toggle" onclick="togglePasswordVisibility()">&#x1F441;</span>
                    </div>
                    <div class="forgot">
                        <section>
                            <input type="checkbox" name="remember" id="remember">
                            <label for="remember">Remember me</label>
                        </section>
                        <section>
                            <a href="forgot_password.php" class="forgot-password">Forgot Password?</a>
                        </section>
                    </div>
                    <div class="input-submit">
                        <button class="submit-btn" id="submit">Sign In</button>
                    </div>
                    <div class="sign-up-link">
                        <p>Don't have an account? <a href="signup.php" class="sign-up">Sign Up</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById("password");
            const toggleIcon = document.querySelector(".password-toggle");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                toggleIcon.innerHTML = "&#x1F440;"; // Eye open
            } else {
                passwordInput.type = "password";
                toggleIcon.innerHTML = "&#x1F441;"; // Eye closed
            }
        }
    </script>
</body>
</html>