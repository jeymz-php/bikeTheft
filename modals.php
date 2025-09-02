<style>
/* Modal Container */
.modal-container {
    display: none;
    justify-content: center;
    align-items: center;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    z-index: 9999;
    transition: all 0.3s ease;
}

/* Modal Box (Perfect Square) */
.modal-box {
    background-color: white;
    width: 400px;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    animation: slide-in 0.5s ease;
    text-align: center;
}

/* Input Design */
.modal-box input {
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

/* Password Container */
.password-container {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 10px;
    top: 35%;
    cursor: pointer;
}

/* Password Strength Meter */
.password-strength {
    margin-top: 10px;
}

#strength-bar {
    height: 5px;
    width: 100%;
    background-color: #ddd;
    border-radius: 5px;
    transition: all 0.5s;
}

#strength-text {
    font-size: 12px;
    margin-top: 5px;
}

/* Improve Signup button */
#signup-form button {
    width: 100%;
    padding: 10px;
    background-color: #518B34;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

#signup-form button:hover {
    background-color: #17202a;
}

/* Terms Container */
.terms-container {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    margin-bottom: 15px;
}

.terms-container a {
    color: #518B34;
    text-decoration: none;
}

.terms-container a:hover {
    text-decoration: underline;
}

.terms-container input[type="checkbox"] {
    width: auto; /* Remove width styling */
    margin-right: 5px;
}

/* Dim effect when Terms/Privacy modal is open */
.dim-background {
    background-color: rgba(0, 0, 0, 0.3);
    filter: blur(2px);
    pointer-events: none;
}

/* Ensure Terms and Privacy modals appear on top */
#terms-modal, #privacy-modal {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 10000; /* Higher z-index to appear on top */
}

/* Dim the background of the Signup modal */
.dim-background {
    filter: brightness(0.5); /* Dim the signup modal */
    pointer-events: none; /* Prevent interaction with the dimmed modal */
}


/* Error Message */
.error {
    color: red;
    font-size: 14px;
    display: none;
}

/* Modal Scrollable Content */
.scrollable-content {
    max-height: 200px;
    overflow-y: auto;
}

/* Button Style */
button {
    padding: 10px;
    background-color: #518B34;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

/* Close Button */
button:hover {
    background-color: #17202a;
}

/* Smooth Slide-In Effect */
@keyframes slide-in {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Modal Content */
.modal-box h2 {
    margin-bottom: 20px;
}

.modal-box form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.modal-box form input {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    width: 100%;
}

.modal-box form button {
    padding: 10px;
    background-color: #518B34;
    color: white;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s;
}

.modal-box form button:hover {
    background-color: #17202a;
}

/* Link Styles */
.modal-box p {
    font-size: 14px;
    color: #555;
}

.modal-box a {
    text-decoration: none;
    color: #518B34;
    transition: color 0.3s;
}

.modal-box a:hover {
    color: #17202a;
}

/* Ensure Password Toggle Button is Styled Properly */
.login-password-container {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

/* Styling for Show/Hide Password Button */
#toggle-login-password {
    padding: 8px;
    background-color: #518B34;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.3s;
}

#toggle-login-password:hover {
    background-color: #17202a;
}

.hero {
    position: relative;
    height: 100vh;
    background-image: url('uploads/bg1.jpg');
    background-size: cover;
    background-position: center;
}

.hero .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
}

.hero-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: white;
}

.hero-content h1 {
    font-size: 60px;
}

.hero-content p {
    font-size: 32px;
    margin-bottom: 20px;
}

.hero-content button {
    padding: 10px 20px;
    background-color: #518B34;
    border: none;
    color: white;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s;
}

.hero-content button:hover {
    background-color: #17202a;
}
</style>
<!-- Modal Container -->
<div class="modal-container" id="modal-container">
    <!-- LOGIN MODAL -->
    <div class="modal-box" id="login-modal">
        <h2>Login</h2>
        <div id="login-message" class="alert" style="display: none;"></div>
        <form id="login-form" method="POST" action="process-in-login.php">
            <input type="text" name="username" placeholder="Enter Username or Email" required>
            
            <!-- Password Input with Show/Hide Button -->
            <div class="login-password-container">
                <input type="password" name="password" id="login-password" placeholder="Enter Password" required>
                <button type="button" id="toggle-login-password" onclick="togglePassword('login-password', 'toggle-login-password')">Show Password</button>
            </div>

            <button type="submit">Login</button>
        </form>
        <p><a href="javascript:void(0)" onclick="switchModal('forgot')">Forgot Password?</a></p>
        <p>Don't have an account? <a href="javascript:void(0)" onclick="switchModal('signup')">Sign up</a></p>
    </div>

    <!-- SIGNUP MODAL -->
    <div class="modal-box" id="signup-modal">
        <h2>Sign Up</h2>
        <div id="signup-message"></div>
        <form id="signup-form" action="process-in-signup.php" method="POST" onsubmit="return validateCaptcha()">
            <input type="text" placeholder="Full Name" name="fullname" required>
            <input type="text" placeholder="Username" name="username" required>
            <input type="email" placeholder="Email Address" name="email" required>
            <input type="tel" placeholder="Contact Number" name="contact" required>

            <div class="password-container">
                <input type="password" placeholder="Password" name="password" id="password" required>
            </div>

            <div class="password-container">
                <input type="password" placeholder="Confirm Password" name="confirm_password" id="confirm-password" required>
            </div>

            <!-- Password Strength Meter -->
            <div class="password-strength">
                <div id="strength-bar"></div>
            </div>

            <!-- Show/Hide Password Button -->
            <button type="button" id="toggle-password" onclick="togglePasswords()">Show Password</button>

            <!-- Checkbox for Terms (NOT inside form input fields) -->
            <div class="terms-container">
                <input type="checkbox" id="terms-checkbox" required>
                <label>I agree to the <a href="javascript:void(0)" onclick="openTermsModal()">Terms of Service</a> and
                <a href="javascript:void(0)" onclick="openPrivacyModal()">Privacy Policy</a></label>
            </div>

            <!-- reCAPTCHA -->
            <div class="g-recaptcha" data-sitekey="6LeEg_IqAAAAAFjhN9faPrHi0z6H4uOfAnQEtYYs"></div>

            <button type="submit">Sign Up</button>
        </form>
        <p>Already have an account? <a href="javascript:void(0)" onclick="switchModal('login')">Login</a></p>
    </div>

    <!-- TERMS OF SERVICE MODAL -->
    <div class="modal-box" id="terms-modal">
        <h2>Terms of Service</h2>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
        <button onclick="backToSignup('terms')">Back to Signup</button>
    </div>

    <!-- PRIVACY POLICY MODAL -->
    <div class="modal-box" id="privacy-modal">
        <h2>Privacy Policy</h2>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
        <button onclick="backToSignup('privacy')">Back to Signup</button>
    </div>

    <!-- FORGOT PASSWORD MODAL -->
    <div class="modal-box" id="forgot-modal">
        <h2>Forgot Password</h2>
        <form id="forgot-password-form" method="POST">
            <input type="email" name="email" id="email" placeholder="Enter your email" required>
            <button type="submit">Reset Password</button>
        </form>
        <p>Remembered your password? <a href="javascript:void(0)" onclick="switchModal('login')">Login</a></p>
    </div>
</div>

<script src="login.js"></script>