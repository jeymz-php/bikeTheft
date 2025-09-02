<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Alert - Home</title>
    <link rel="stylesheet" href="style/homepage.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">
            <img src="uploads/logo.png" alt="Bike Alert Logo">Bike Alert</div>
    <nav>
        <a href="#home">HOME</a>
        <a href="#about">ABOUT</a>
        <a href="#feedbacks">FEEDBACKS</a>
        <a href="#contact">CONTACT</a>

        <!-- Dark Mode Toggle -->
        <div class="dark-mode">
            <label for="darkModeToggle">Dark Mode</label>
            <label class="switch">
                <input type="checkbox" id="darkModeToggle">
                <span class="slider round"></span>
            </label>
        </div>
    </nav>
        <div class="auth-links">
        <?php if (isset($_SESSION['username'])): ?>
            <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="logout.php" class="logout-button">LOGOUT</a>
        <?php else: ?>
            <a href="javascript:void(0)" onclick="openModal('login')">LOGIN</a>
            <a href="javascript:void(0)" onclick="openModal('signup')">SIGN UP</a>
        <?php endif; ?>
    </div>
    </header>

    <section class="hero">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1>Welcome to Bike Alert</h1>
            <p>Your go-to platform for real-time bike loitering alerts.</p>
            <button>Learn More</button>
        </div>
    </section>

    <!-- Subscription Plans Section -->
    <section class="subscription-plans" id="plans">
        <h2>Choose Your Plan</h2>
        <p>Pick a subscription that fits your needs and enjoy premium security features.</p>

        <div class="plans-container">
            <!-- Basic Plan -->
            <div class="plan">
                <h3>Basic</h3>
                <p>Ideal for individual riders.</p>
                <h4>$9.99/month</h4>
                <ul>
                    <li>✔ Real-time bike movement alerts</li>
                    <li>✔ Email notifications</li>
                    <li>❌ GPS Tracking</li>
                    <li>❌ Priority Support</li>
                </ul>
                <button>Select Plan</button>
            </div>

            <!-- Standard Plan -->
            <div class="plan">
                <h3>Standard</h3>
                <p>Perfect for daily commuters.</p>
                <h4>$19.99/month</h4>
                <ul>
                    <li>✔ Real-time bike movement alerts</li>
                    <li>✔ Email & SMS notifications</li>
                    <li>✔ GPS Tracking</li>
                    <li>❌ Priority Support</li>
                </ul>
                <button>Select Plan</button>
            </div>

            <!-- Premium Plan -->
            <div class="plan">
                <h3>Premium</h3>
                <p>Best for fleet owners.</p>
                <h4>$29.99/month</h4>
                <ul>
                    <li>✔ Real-time bike movement alerts</li>
                    <li>✔ Email & SMS notifications</li>
                    <li>✔ GPS Tracking</li>
                    <li>✔ 24/7 Priority Support</li>
                </ul>
                <button>Select Plan</button>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="about-us" id="about">
        <div class="container">
            <h2>About Us</h2>
            <p>This device alerts big bike owners when someone sits on or moves their bike. It uses motion sensors, GPS tracking, and instant notifications for quick response, enhancing security and peace of mind.</p>

            <div class="how-it-works">
                <div class="text-content">
                    <h3><strong>How it works?</strong></h3>
                    <p>
                        The Smart Big Bike Loitering Detection and Alert System with GPS is designed to
                        enhance motorcycle security, especially in urban areas. The device is equipped
                        with motion and pressure sensors that detect unauthorized activity, such as
                        someone sitting on or attempting to move the bike. When triggered, the system
                        immediately sends a notification to the owner's mobile phone, allowing for a
                        quick response. If the situation escalates and the bike is stolen, the built-in
                        GPS tracking feature enables the owner to monitor its real-time location. This
                        system provides an added layer of protection, reducing the risk of theft and
                        unauthorized access to the motorcycle.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Container -->
    <div class="modal-container" id="modal-container">
        <!-- LOGIN MODAL -->
        <div class="modal-box" id="login-modal">
            <h2>Login</h2>
            <div id="login-message"></div> <!-- Error/Success message will be displayed here -->
            <form id="login-form" method="POST" action="process-in-login.php">
                <input type="text" name="username" placeholder="Enter Username or Email" required>
                <!-- Password Input with Show/Hide Toggle -->
                <div class="login-password-container">
                    <input type="password" name="password" id="login-password" placeholder="Enter Password" required>
                    <span class="toggle-password" onclick="togglePassword('login-password')">
                        👁️
                    </span>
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

    <!-- User Testimonials Section -->
    <section class="testimonials" id="feedbacks">
        <h2>What Our User Say</h2>
        <p>"Clients share their positive experiences and highlight our commitment to excellence."</p>

        <div class="reviews">
            <div class="card">
                <h4><img src="uploads/john doe.webp" alt="User Icon"> John Doe</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque facilisis nunc vel risus efficitur.</p>
                <div class="stars">⭐⭐⭐⭐⭐</div>
            </div>
            <div class="card">
                <h4><img src="uploads/jane smith.webp" alt="User Icon"> Jane Smith</h4>
                <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.</p>
                <div class="stars">⭐⭐⭐⭐⭐</div>
            </div>
        </div>
    </section>

    <!-- Contact Us Section -->
    <section class="contact-us" id="contact">
        <h2>Contact Us</h2>
        <p>Get in touch with us for bookings, inquiries, or more information about our security services.</p>

        <div class="contact-info">
            <p>🏠 123 Ipsum Street, Caloocan City, Philippines</p>
            <p>📞 +123 456 7890 (10AM TO 10PM)</p>
            <p>📧 lorem@ipsum.com</p>
        </div>

        <form action="#">
            <input type="text" placeholder="Enter your name" required>
            <input type="email" placeholder="Enter your email address" required>
            <textarea placeholder="Message" rows="5"></textarea>
            <button type="submit">Send Message</button>
        </form>
    </section>

    <!-- Our Location Section -->
    <section class="our-location" id="location">
        <h2>Our Location</h2>
        <p>Find us at the University of Caloocan City - South Campus.</p>

        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3860.04404969583!2d120.9947266!3d14.653441!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b686dd24e859%3A0xe442b57504cbf05f!2sUniversity%20of%20Caloocan%20City%20-%20South%20Campus!5e0!3m2!1sen!2sph!4v1741189300910!5m2!1sen!2sph"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>

    <footer class="footer text-light">
        <div class="footer-container">
            <!-- Logo Section -->
            <div class="footer-logo">
                <img src="uploads/logo.png" alt="Bike Alert Logo">
                <h4>Bike Alert <span>🏍️</span></h4>
                <p>Your go-to platform for real-time bike loitering alerts.</p>
            </div>

            <!-- About Us Section -->
            <div class="footer-about">
                <h4>ABOUT US</h4>
                <p><strong>Bike Alert</strong> This device alerts big bike owners when someone sits on or moves their bike.
                It uses motion sensors, GPS tracking, and instant notifications for quick response,
                enhancing security and peace of mind.</p>
            </div>

            <!-- Location Section -->
            <div class="footer-location">
                <h4>OUR LOCATION</h4>
                <p>2434 Sawata Areal Maypajo Caloocan City.</p>
            </div>

            <!-- Contact + Account Section in One Row -->
            <div class="footer-contact-account">
                <!-- Contact Section -->
                <div class="footer-contact">
                    <h4>CONTACT NUMBER</h4>
                    <p>+63 903 698 5690</p><a>(SMART subscribers)</a>
                    <p>+63 976 433 4228</p><a>(DITO subscribers)</a>
                </div>

                <!-- Dynamic Account Section -->
                <div class="footer-account">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- If user is logged in -->
                        <h4>MY ACCOUNT</h4>
                        <p>➤ 
                            <a href="<?php echo ($_SESSION['role'] === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>">
                                My Account
                            </a>
                        </p>
                        <p>✔ <a href="#">Controls</a></p>
                        <p>❌ <a href="logout.php">Logout</a></p>
                    <?php else: ?>
                        <!-- If user is logged out -->
                        <h4>YOUR ACCOUNT & MORE</h4>
                        <p>➤ <a href="javascript:void(0)" onclick="openModal('signup')">Create an account</a></p>
                        <p>✔ <a href="javascript:void(0)" onclick="openModal('login')">Login to your account</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="footer-bottom">
            <p>&copy; 2025 Bike Alert — @BikeAlert</p>
            <div class="footer-socials">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button onclick="scrollToTop()" class="back-to-top" id="back-to-top">
        ⬆ Back to Top
    </button>

    <script src="js/homepage.js"></script>
    <script src="js/login.js"></script>
    <script src="js/signup.js"></script>
    <script src="js/forgot_password.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>
