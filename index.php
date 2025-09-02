<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'db_helper.php'; // Ensure this file connects to your database

$isLoggedIn = isset($_SESSION['username']);
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if ($isLoggedIn) {
    $welcomeMessage = "Welcome, ";
    if ($isAdmin) {
        $welcomeMessage .= '<a href="admin_dashboard.php" style="color: white;">' . htmlspecialchars($_SESSION['username']) . '</a>';
    } else {
        $welcomeMessage .= '<a href="user_dashboard.php" style="color: white;">' . htmlspecialchars($_SESSION['username']) . '</a>';
    }
} else {
    $welcomeMessage = "";
}

$query = "SELECT * FROM ba_plans";
$result = $conn->query($query);

// Function to convert satisfaction to stars
function satisfactionToStars($satisfaction) {
    return match ($satisfaction) {
        'Very Satisfied' => '⭐⭐⭐⭐⭐',
        'Satisfied' => '⭐⭐⭐⭐',
        'Neutral' => '⭐⭐⭐',
        'Dissatisfied' => '⭐⭐',
        'Very Dissatisfied' => '⭐',
        default => '',
    };
}
$feedbacks = [];

// Only fetch visible feedbacks for non-admin users
if ($isAdmin) {
    $sql = "SELECT id, first_name, last_name, satisfaction, comments, is_visible
            FROM feedbacks
            ORDER BY created_at DESC
            LIMIT 6";
} else {
    $sql = "SELECT id, first_name, last_name, satisfaction, comments
            FROM feedbacks
            WHERE is_visible = 1
            ORDER BY created_at DESC
            LIMIT 6";
}

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $feedbacks[] = $row;
    }
}

$updates_sql = "SELECT title, description, update_date, is_important FROM ba_updates ORDER BY update_date DESC";
$updates_result = $conn->query($updates_sql);

// Fetch subscription plans from the database
$sql = "SELECT name, info, amount, features FROM ba_plans";
$result = $conn->query($sql);

// Fetch subscription plans data for the modal
$plans_query = "SELECT name, amount, info FROM ba_plans";
$plans_result = $conn->query($plans_query);
$plans_data = [];
while ($plan = $plans_result->fetch_assoc()) {
    $plans_data[$plan['name']] = [
        'price' => $plan['amount'],
        'features' => str_replace("\n", "<br>", htmlspecialchars($plan['info']))
    ];
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Alert - Home</title>
    <link rel="stylesheet" href="style/homepage.css">
    <link rel="stylesheet" href="style/dark-mode.css">
</head>
<body>
  <section class="header" style="background-image: linear-gradient(rgba(4, 9, 30, 0.7), rgba(4, 9, 30, 0.7)), background-position: center; background-size: cover; min-height: 100vh; width: 100%;">
    <header class="navbar">
        <div class="logo">
            <img src="uploads/logo.png" alt="Bike Alert Logo">Bike Alert
        </div>

        <!-- Hamburger Menu Button -->
        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <nav id="nav-menu">
            <a href="#home">HOME</a>
            <a href="#plan">PLANS</a>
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
    </div>

        <div class="auth-links">
            <?php if (isset($_SESSION['username'])): ?>
                <div class="dropdown">
                    <span class="dropdown-toggle">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                    <div class="dropdown-menu">
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="admin_dashboard.php">Dashboard</a>
                            <a href="admin_accounts.php">List of Accounts</a>
                            <a href="admin_payment_lists.php">Payments</a>
                            <a href="admin_messages.php">Contact Us</a>
                            <a href="admin_summary_of_reports.php">Reports</a>
                            <a href="admin_settings.php">Settings</a>
                        <?php else: ?>
                            <a href="user_profile.php">Profile</a>
                        <?php endif; ?>
                        <a href="plans.php">Plans</a>

                        <!-- Show "Controls" only for "user" role -->
                        <?php if ($_SESSION['role'] === 'user'): ?>
                            <a href="controls.php">Controls</a>
                        <?php endif; ?>
                    </div>
                </div>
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
            <button onclick="openModal('updates')">Updates</button>
            <button onclick="scrollToAbout()">Learn More</button>
        </div>
    </section>

    <!-- Subscription Plan Section -->
    <section class="subscription-plans" id="plan">
        <h2>Choose Your Subscription Plan</h2>
        <div class="plans-container">

            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="plan">';
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<p><strong>₱' . number_format(htmlspecialchars($row['amount']), 2) . ' / month</strong></p>';
                    echo '<ul>';

                    // Convert features into an array and display each with an SVG checkmark
                    $info = explode(',', $row['info']);
                    foreach ($info as $info) {
                        echo '<li> ' . nl2br(htmlspecialchars(trim($info))) . '</li>'; // Ensuring each feature is on a new line
                    }

                    echo '</ul>';
                    echo '<button class="subscribe-btn" onclick="openSubscribeModal(\'' . htmlspecialchars($row['name']) . '\')">Subscribe</button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No subscription plans available.</p>';
            }
            ?>

        </div>
    </section>

    <!-- About Us Section -->
    <section class="about-us" id="about">
        <div class="container">
            <h2>About Us</h2>
            
            <div class="about-content">
                <!-- Slideshow on the left -->
                <div class="slideshow-container">
                    <div class="slideshow">
                        <div class="slide fade">
                            <img src="uploads/Device 1.png" alt="Bike Alert Device Front View">
                        </div>
                        <div class="slide fade">
                            <img src="uploads/Device 2.png" alt="Bike Alert Device Side View">
                        </div>
                        <div class="slide fade">
                            <img src="uploads/Device 3.png" alt="Bike Alert Device Installed">
                        </div>
                    </div>
                    
                    <!-- The dots/circles -->
                    <div class="dots-container">
                        <span class="dot" onclick="currentSlide(1)"></span>
                        <span class="dot" onclick="currentSlide(2)"></span>
                        <span class="dot" onclick="currentSlide(3)"></span>
                    </div>
                </div>
                
                <!-- Text content on the right -->
                <div class="text-content">
                    <div class="about-text">
                        <p>This device alerts big bike owners when someone sits on or moves their bike. It uses motion sensors, GPS tracking, and instant notifications for quick response, enhancing security and peace of mind.</p>
                    </div>

                    <div class="how-it-works">
                        <h2><strong>How it works?</strong></h2>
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
              <br><p><a href="javascript:void(0)" onclick="switchModal('forgot')">Forgot Password?</a></p></br>
            <p>Don't have an account? <a href="javascript:void(0)" onclick="switchModal('signup')">Sign up</a></p>
        </div>

        <!-- SIGNUP MODAL -->
        <div class="modal-box" id="signup-modal">
            <h2>Sign Up</h2>
            <form id="signup-form" action="process-in-signup.php" method="POST" onsubmit="return validateCaptcha()">
                <input type="text" placeholder="Full Name" name="fullname" required>
                <input type="text" placeholder="Username" name="username" required>
                <input type="email" placeholder="Email Address" name="email" required>
                <input type="tel" placeholder="Contact Number" name="contact" required>

                <div class="password-container">
                    <input type="password" placeholder="Password" name="password" id="password" required>
                    <input type="password" placeholder="Confirm Password" name="confirm_password" id="confirm-password" required>
                    <div class="password-strength">
                        <div id="strength-bar"></div>
                        <div id="strength-label" class="strength-label"></div>
                    </div>
                </div>

                <!-- Show/Hide Password Button -->
                <button type="button" id="toggle-password" onclick="togglePasswords()">Show Password</button>

                <div class="terms-container">
                    <input type="checkbox" id="terms-checkbox" required>
                    <label>I agree to the <a href="javascript:void(0)" onclick="openTermsModal()">Terms of Service</a> and
                    <a href="javascript:void(0)" onclick="openPrivacyModal()">Privacy Policy</a></label>
                </div>

                <!-- reCAPTCHA -->
                <div class="recaptcha-container">
                    <div class="g-recaptcha" data-sitekey="6LeEg_IqAAAAAFjhN9faPrHi0z6H4uOfAnQEtYYs"></div>
                </div>

                <button type="submit">Sign Up</button>
            </form>
            <p>Already have an account? <a href="javascript:void(0)" onclick="switchModal('login')">Login</a></p>
        </div>

        <!-- TERMS OF SERVICE MODAL -->
        <div class="modal-box" id="terms-modal">
            <h2>Terms of Service</h2>
            <div class="modal-content">
                <p><strong>Last Updated: April 25, 2025</strong></p>
                <br>
                <h3>1. Acceptance of Terms</h3>
                <p>By accessing or using the <strong>Bike Alert</strong> website and services (the "Service"), you agree to comply with and be bound by these Terms of Service. If you do not agree, please do not use the Service.</p>
                <br>
                <h3>2. Description of Service</h3>
                <p>Bike Alert provides a bike tracking and theft alert system, including but not limited to:</p>
                <ul>
                    <li>GPS-based bike tracking</li>
                    <li>Theft alerts and notifications</li>
                    <li>User dashboard for managing bike security</li>
                </ul>
                <br>
                <h3>3. User Responsibilities</h3>
                <ul>
                    <li>You must provide accurate registration information.</li>
                    <li>You are responsible for securing your account credentials.</li>
                    <li>Misuse of the Service (e.g., false theft reports) may result in account termination.</li>
                </ul>
                <br>
                <h3>4. Subscription & Payments</h3>
                <ul>
                    <li>Some features may require a paid subscription.</li>
                    <li>Fees are non-refundable unless otherwise stated.</li>
                    <li>We reserve the right to modify pricing with prior notice.</li>
                </ul>
                <br>
                <h3>5. Limitation of Liability</h3>
                <p>Bike Alert is not liable for:</p>
                <ul>
                    <li>Theft or damage to your bike.</li>
                    <li>Service interruptions or inaccuracies in tracking.</li>
                    <li>Unauthorized access due to user negligence.</li>
                </ul>
                <br>
                <h3>6. Termination</h3>
                <p>We may suspend or terminate your account for violations of these terms.</p>
                <br>
                <h3>7. Governing Law</h3>
                <p>These terms shall be governed by the laws of <strong>the Republic of the Philippines</strong>.</p>
                <br>
                <p>For questions, contact: <strong>nicolaskenzbruno.bsit@gmail.com</strong></p>
            </div>
            <button onclick="backToSignup('terms')">Back to Signup</button>
        </div>

        <!-- PRIVACY POLICY MODAL -->
        <div class="modal-box" id="privacy-modal">
            <h2>Privacy Policy</h2>
            <div class="modal-content">
                <p><strong>Last Updated: April 25, 2025</strong></p>
                <br>
                <h3>1. Information We Collect</h3>
                <ul>
                    <li><strong>Personal Data:</strong> Name, email, phone number, payment details.</li>
                    <li><strong>Bike Information:</strong> GPS location, bike details (make, model, serial number).</li>
                    <li><strong>Usage Data:</strong> IP address, browser type, access times.</li>
                </ul>
                <br>
                <h3>2. How We Use Your Data</h3>
                <ul>
                    <li>To provide and improve the Service.</li>
                    <li>To send theft alerts and security notifications.</li>
                    <li>For customer support and legal compliance.</li>
                </ul>
                <br>
                <h3>3. Data Sharing & Disclosure</h3>
                <ul>
                    <li>We <strong>do not sell</strong> your data to third parties.</li>
                    <li>Data may be shared with law enforcement in case of theft investigations.</li>
                    <li>Service providers (e.g., payment processors) may access data as needed.</li>
                </ul>
                <br>
                <h3>4. Data Security</h3>
                <p>We implement encryption, secure logins, and other measures to protect your data.</p>
                <br>
                <h3>5. Your Rights</h3>
                <p>Depending on your location, you may:</p>
                <ul>
                    <li>Access, correct, or delete your data.</li>
                    <li>Opt out of marketing communications.</li>
                    <li>Request data portability (under GDPR).</li>
                </ul>
                <br>
                <h3>6. Cookies & Tracking</h3>
                <p>We use cookies for functionality and analytics. You can disable them in browser settings.</p>
                <br>
                <h3>7. Changes to This Policy</h3>
                <p>We may update this policy and will notify users of significant changes.</p>
                <br>
                <h3>8. Contact Us</h3>
                <p>For privacy-related inquiries, contact: <strong>nicolaskenzbruno.bsit@gmail.com</strong></p>
            </div>
            <button onclick="backToSignup('privacy')">Back to Signup</button>
        </div>

        <!-- Subscription Modal -->
        <div class="modal-box" id="subscribe-modal">
            <h2>Complete Your Subscription</h2>
            <div id="subscribe-message"></div>
            
            <div class="plan-details-container">
                <div class="plan-header">
                    <div class="plan-name" id="selected-plan-name">Plan: Not Selected</div>
                    <div class="plan-price" id="selected-plan-price">₱0.00/month</div>
                </div>
                <ul class="plan-features" id="selected-plan-features">
                    <li>No features selected</li>
                </ul>
            </div>
            
            <form id="subscription-form" method="POST" action="process_subscription.php">
                <input type="hidden" id="plan-name" name="plan_name">
                
                <div class="form-group">
                    <label for="sub-fullname">Full Name</label>
                    <input type="text" id="sub-fullname" name="fullname" 
                        value="<?php echo isset($_SESSION['fullname']) ? htmlspecialchars($_SESSION['fullname']) : ''; ?>" 
                        required <?php echo isset($_SESSION['fullname']) ? 'readonly' : ''; ?>>
                </div>
                
                <div class="form-group">
                    <label for="sub-contact">Contact Number</label>
                    <div class="phone-input">
                        <span class="country-code">+63</span>
                        <input type="tel" id="sub-contact" name="contact" pattern="[0-9]{10}" 
                            placeholder="9123456789" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="sub-address">Address</label>
                    <input type="text" id="sub-address" name="address" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="sub-city">City</label>
                        <input type="text" id="sub-city" name="city" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="sub-postal">Postal Code</label>
                        <input type="text" id="sub-postal" name="postal_code" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="sub-amount">Subscription Amount (₱)</label>
                    <input type="number" id="sub-amount" name="amount" step="0.01" min="0" required>
                </div>
                
                <div class="button-group">
                    <button type="button" onclick="closeModal('subscribe')" class="btn-cancel">Cancel</button>
                    <button type="submit" class="btn-submit">Complete Subscription</button>
                </div>
            </form>
        </div>

        <!-- UPDATES MODAL -->
        <div class="modal-box" id="updates-modal">
            <h2>Latest Updates & Improvements</h2>
            <div class="updates-container">
                <?php
                if ($updates_result->num_rows > 0) {
                    while ($update = $updates_result->fetch_assoc()) {
                        $important_class = $update['is_important'] ? 'important-update' : '';
                        echo '<div class="update-item ' . $important_class . '">';
                        echo '<h3>' . htmlspecialchars($update['title']) . '</h3>';
                        echo '<p class="update-date">' . date('F j, Y', strtotime($update['update_date'])) . '</p>';
                        echo '<div class="update-description">' . nl2br(htmlspecialchars($update['description'])) . '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No updates available at this time. Check back later!</p>';
                }
                ?>
            </div>
            <button onclick="closeModal('updates')">Close</button>
        </div>

        <!-- FEEDBACK MODAL -->
        <div class="modal-box" id="feedback-modal">
            <h2>BikeAlert Feedback</h2>
            <div id="feedback-message"></div>
            
            <form id="feedback-form" method="POST" action="process_feedback.php">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" required>
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>How satisfied were you with our service?</label>
                    <select class="form-control" name="satisfaction" required>
                        <option value="" disabled selected>Select an option</option>
                        <option value="Very Satisfied">Very Satisfied</option>
                        <option value="Satisfied">Satisfied</option>
                        <option value="Neutral">Neutral</option>
                        <option value="Dissatisfied">Dissatisfied</option>
                        <option value="Very Dissatisfied">Very Dissatisfied</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="feedback">Your Feedback:</label>
                    <textarea class="form-control" id="feedback" name="feedback" rows="4"></textarea>
                </div>

                <button type="submit" class="btn-submit">Submit Feedback</button>
                <button type="button" onclick="closeModal('feedback')" class="btn-cancel">Cancel</button>
            </form>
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
        <h2>What Our Users Say</h2>
        <p>"Clients share their positive experiences and highlight our commitment to excellence."</p>

        <div class="reviews">
            <?php foreach ($feedbacks as $fb): ?>
                <div class="card">
                    <h4><?= htmlspecialchars($fb['first_name'] . ' ' . $fb['last_name']) ?></h4>
                    <p><?= htmlspecialchars($fb['comments']) ?></p>
                    <div class="stars"><?= satisfactionToStars($fb['satisfaction']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Add this button to open the feedback modal -->
        <button onclick="openModal('feedback')" class="feedback-btn" style="margin: 20px auto; display: block;">Give Us Your Feedback</button>
    </section>

    <div id="notification" class="notification-hidden"></div>

    <!-- Contact Us Section -->
    <section class="contact-us" id="contact">
        <h2>Contact Us</h2>
        <p>Get in touch with us for bookings, inquiries, or more information about our security services.</p>

        <div class="contact-info">
            <p>🏠 155 Gen. San Miguel I. Rod St., Sangandaan, Caloocan City</p>
            <p>📞 +63 916 9253 995 (10AM TO 10PM)</p>
            <p>📧 nicolaskenzbruno.bsit@gmail.com</p>
        </div>

        <form id="contactForm" action="contact_handler.php" method="POST">
            <div class="form-row">
                <input type="text" name="name" placeholder="Enter your name" required>
                <input type="email" name="email" placeholder="Enter your email address" required>
            </div>
            <textarea name="message" placeholder="Message" rows="5" required></textarea>
            <button type="submit">Send Message</button>
        </form>
</section>

    <!-- Our Location Section -->
    <section class="our-location" id="location">
        <h2>Our Location</h2>
        <p>Find us at 155 Gen. San Miguel I. Rod St., Sangandaan, Caloocan City.</p>

        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3859.955329029857!2d120.96592317590508!3d14.658476575655532!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b4342fdbd273%3A0x7d7cc0af2cc94f0a!2s155%20General%20San%20Miguel%20St%2C%20Sangandaan%2C%20Caloocan%2C%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1745521472326!5m2!1sen!2sph"
                width="600"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>

    <footer class="footer">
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
                <p>155 Gen. San Miguel I. Rod St., Sangandaan, Caloocan City</p>
            </div>

            <!-- Contact + Account Section in One Row -->
            <div class="footer-contact-account">
                <!-- Contact Section -->
                <div class="footer-contact">
                    <h4>CONTACT NUMBER</h4>
                    <p>+63 916 9253 995</p>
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
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        const navMenu = document.getElementById('nav-menu');

        mobileMenu.addEventListener('click', function() {
            this.classList.toggle('active');
            navMenu.classList.toggle('active');
            
            // Toggle body scroll when menu is open
            if (navMenu.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });

        // Close menu when clicking on a link
        const navLinks = document.querySelectorAll('#nav-menu a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    });

    // Add this to your existing JavaScript
    function openModal(modalType) {
        // Close any open modals first
        const modals = document.querySelectorAll('.modal-box');
        modals.forEach(modal => {
            modal.style.display = 'none';
        });
        
        // Open the requested modal
        const modal = document.getElementById(modalType + '-modal');
        if (modal) {
            modal.style.display = 'block';
            document.getElementById('modal-container').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(modalType) {
        const modal = document.getElementById(modalType + '-modal');
        if (modal) {
            modal.style.display = 'none';
            document.getElementById('modal-container').style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    // Handle feedback form submission
    document.getElementById('feedback-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('process_feedback.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            // Close the modal
            closeModal('feedback');
            
            // Show success message (you can customize this)
            alert('Thank you for your feedback!');
            
            // Optionally refresh the testimonials section
            location.reload();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('There was an error submitting your feedback. Please try again.');
        });
    });

// Store plan data from PHP
const plansData = <?php echo json_encode($plans_data); ?>;

function openSubscribeModal(planName) {
    // Set the plan name in the hidden field
    document.getElementById('plan-name').value = planName;
    
    // Update the plan details display
    const planDetails = plansData[planName];
    if (planDetails) {
        document.getElementById('selected-plan-name').textContent = planName;
        document.getElementById('selected-plan-price').textContent = `₱${parseFloat(planDetails.price).toLocaleString('en-PH', {minimumFractionDigits: 2})}/month`;
        
        // Convert features to list items
        const featuresList = planDetails.features.split('<br>')
            .filter(feature => feature.trim() !== '')
            .map(feature => `<li>${feature.trim()}</li>`)
            .join('');
        
        document.getElementById('selected-plan-features').innerHTML = featuresList || '<li>No features specified</li>';
        
        // Auto-fill the amount field with the plan price and make it readonly
        const amountInput = document.getElementById('sub-amount');
        amountInput.value = planDetails.price;
        amountInput.readOnly = true;
    }
    
    // Open the modal
    openModal('subscribe');
}

// Handle subscription form submission
document.getElementById('subscription-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('process_subscription.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('subscribe-message').innerHTML = 
                '<div class="success-message">' + data.message + '</div>';
            
            setTimeout(() => {
                closeModal('subscribe');
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            }, 2000);
        } else {
            document.getElementById('subscribe-message').innerHTML = 
                '<div class="error-message">' + data.message + '</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('subscribe-message').innerHTML = 
            '<div class="error-message">There was an error processing your subscription. Please try again.</div>';
    });
});

// Slideshow functionality
let slideIndex = 1;
showSlides(slideIndex);

// Next/previous controls
function plusSlides(n) {
    showSlides(slideIndex += n);
}

// Thumbnail image controls
function currentSlide(n) {
    showSlides(slideIndex = n);
}

function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName("slide");
    let dots = document.getElementsByClassName("dot");
    
    if (n > slides.length) { slideIndex = 1; }
    if (n < 1) { slideIndex = slides.length; }
    
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }
    
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }
    
    slides[slideIndex-1].style.display = "block";
    dots[slideIndex-1].className += " active";
}

// Auto-advance slides (optional)
let slideInterval = setInterval(() => {
    plusSlides(1);
}, 5000);

// Pause on hover
document.querySelector('.slideshow').addEventListener('mouseenter', () => {
    clearInterval(slideInterval);
});

document.querySelector('.slideshow').addEventListener('mouseleave', () => {
    slideInterval = setInterval(() => {
        plusSlides(1);
    }, 5000);
});
    </script>
</body>
</html>
