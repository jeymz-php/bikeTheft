<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Alert - Signup</title>
    <link rel="stylesheet" href="style/signup2.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <div class="signup-form">
        <a href="index.php"><img src="uploads/lolologo.png"></a>
        <h1>Sign Up</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <p class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
        <?php endif; ?>
        
        <form id="signup-form" action="process-signup.php" method="POST" onsubmit="return validateCaptcha()">
            <input type="text" class="input-box" name="fullname" placeholder="Fullname" required>
            <input type="text" class="input-box" name="username" placeholder="Username" required>
            <input type="email" class="input-box" name="email" placeholder="Email Address" required>
            <input type="number" class="input-box" name="phone_number" placeholder="Contact Number" required>
            
            <div class="password-container">
                <input type="password" id="password" name="password" class="input-box" placeholder="Password" required>
                <button type="button" id="toggle-password">Show Password</button>
            </div>
            <div id="password-strength">
                <small id="password-strength-text"></small>
                <div id="password-strength-bar"></div>
            </div>
            <input type="password" id="confirm-password" name="confirm_password" class="input-box" placeholder="Confirm Password" required>
            <small id="password-error" class="error-message"></small>
            
            <div class="g-recaptcha" data-sitekey="6LcSn-wqAAAAAFxEjRXu7EwjF3W_-d22PcZYEw8W"></div>
            <p id="captcha-error" class="error-message" style="display: none;">Please complete the CAPTCHA.</p>
            
            <p class="terms-privacy">
                <span><input type="checkbox" name="terms" required></span>
                I've read and agree with the <b>Terms of Service</b> and <b>Privacy Policy</b>
            </p>
            <button type="submit" class="sign-button">Sign up</button>
            <hr>
            <p class="login-link">Already have an account? <a href="login2.php">Login</a></p>
        </form>
    </div>

    <script src="js/signup.js"></script>
    <script>
        function validateCaptcha() {
            var response = grecaptcha.getResponse();
            if (response.length === 0) {
                document.getElementById("captcha-error").style.display = "block";
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
