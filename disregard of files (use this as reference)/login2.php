<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Alert - Login</title>
    <link rel="stylesheet" href="style/login2.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <a href="index.php"><img src="uploads/lolologo.png"></a>
            <header>Login</header>
        </div>

        <!-- Display error messages -->
        <?php if (isset($_SESSION['error'])): ?>
            <p class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
        <?php endif; ?>

        <form action="process_login.php" method="POST">
            <div class="input-box">
                <input type="text" class="input-field" name="username" placeholder="Username or Email" required>
            </div>
            <div class="input-box password-container">
                <input type="password" id="password" class="input-field" name="password" placeholder="Password" required>
                <button type="button" class="toggle-password" onclick="togglePassword()">👁️</button>
            </div>
            <div class="forgot">
                <section>
                    <input type="checkbox" id="check">
                    <label for="check">Remember me</label>
                </section>
                <a href="forgot_password.php">Forgot Password?</a>
            </div>
            <button type="submit" class="submit-btn">Login</button>
            <p class="sign-up-link">Don't have an account? <a href="signup2.php">Sign up</a></p>
        </form>
    </div>

    <script src="js/login.js"></script>
</body>
</html>
