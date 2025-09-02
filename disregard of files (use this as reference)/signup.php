<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bike Alert - Sign Up</title>
  <link rel="stylesheet" href="style/signups.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Add jQuery for AJAX -->
  <style>
    /* Modal styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
        padding-top: 60px;
    }
    .modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 600px;
        max-height: 80%;
        overflow-y: auto;
        color: black;
    }
    .scrollable-content {
        max-height: 300px;
        overflow-y: auto;
        color: black;
    }
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }
    .close:hover, .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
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
    .success-message {
        display: <?php echo isset($_SESSION['success']) ? 'block' : 'none'; ?>;
        background-color: #d4edda;
        color: #155724;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #c3e6cb;
        text-align: center;
    }
  </style>
</head>
<body>

<div class="container">
    <div class="logo">
        <a href="index.php"><img src="uploads/logo.png" alt="Logo"></a>
    </div>

    <div class="form-container">
        <h2>Sign Up</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-message">Signup successful! Redirecting to login page...</div>
            <?php unset($_SESSION['success']); ?>
            <script>
                setTimeout(() => { window.location.href = 'login.php'; }, 3000);
            </script>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-bubble"><?= $_SESSION['error']; ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form id="signupForm" action="process_signup.php" method="post">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" id="emailInput" placeholder="Email" required>
            <input type="tel" id="phone_number" name="phone_number" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirmpassword" placeholder="Re-enter Password" required>

            <div class="checkbox">
                <input type="checkbox" name="agree" id="agree" required>
                <label for="agree">
                    I've read and agree with the
                    <a href="javascript:void(0);" id="termsLink">Terms of Service</a> and our
                    <a href="javascript:void(0);" id="privacyLink">Privacy Policy</a>
                </label>
            </div>
            <!-- Google reCAPTCHA -->
            <div class="g-recaptcha" data-sitekey="6LcSn-wqAAAAAFxEjRXu7EwjF3W_-d22PcZYEw8W"></div>

            <button type="submit" id="createAccountBtn">Create Account</button>
            <div class="login-link">Already have an account? <a href="login.php">Login</a></div>
        </form>
    </div>
</div>

<!-- Terms and Privacy Modals -->
<div id="termsModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeTerms">&times;</span>
        <div class="scrollable-content">
            <h2>Terms and Conditions</h2>
            <p>- Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam varius mollis urna, et vestibulum orci rhoncus nec. Donec facilisis eleifend</p>
            <p>- tempor. Vestibulum feugiat ex sit amet vehicula posuere. Maecenas consectetur sapien nisi, vitae aliquet justo malesuada ac. Mauris est.</p>
            <p>- mauris, semper eget interdum ac, lobortis sit amet leo. Sed luctus enim sit amet purus lobortis.</p>
            <p>- gravida viverra. Sed sit amet leo eu ante auctor fringilla.</p>
        </div>
    </div>
</div>

<div id="privacyModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closePrivacy">&times;</span>
        <div class="scrollable-content">
            <h2>Privacy Policy</h2>
            <p>Vivamus in elit at odio commodo aliquam a eget tortor. Suspendisse potenti. Integer vulputate risus nec arcu interdum, in mattis felis consectetur. </p>
            <p>Morbi sollicitudin placerat facilisis. Pellentesque scelerisque, sapien.</p>
        </div>
    </div>
</div>

<script>
    // Phone number validation with intl-tel-input
    const phoneInput = document.querySelector("#phone_number");
    const iti = window.intlTelInput(phoneInput, {
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        initialCountry: "PH",
        separateDialCode: true
    });

    document.querySelector("form").addEventListener("submit", function(e) {
        if (!iti.isValidNumber()) {
            e.preventDefault();
            alert("Please enter a valid phone number.");
        }
    });

    // Modal controls
    function setupModal(linkId, modalId, closeId) {
        const link = document.getElementById(linkId);
        const modal = document.getElementById(modalId);
        const close = document.getElementById(closeId);

        link.onclick = () => modal.style.display = "block";
        close.onclick = () => modal.style.display = "none";

        window.onclick = event => {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        };
    }

    setupModal("termsLink", "termsModal", "closeTerms");
    setupModal("privacyLink", "privacyModal", "closePrivacy");

    // Username validation (AJAX)
    document.querySelector('input[name="username"]').addEventListener('blur', function() {
        const usernameInput = this.value;
        if (usernameInput.length >= 8) {
            fetch('check_username.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username: usernameInput })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('usernameError').style.display = data.exists ? 'block' : 'none';
            })
            .catch(error => console.error('Error:', error));
        }
    });

    // Show/Hide Password
    function togglePasswordVisibility(inputId) {
        const passwordInput = document.getElementById(inputId);
        const toggleIcon = document.getElementById(inputId === 'password' ? 'togglePassword' : 'toggleConfirmPassword');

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
