<?php
session_start();
include 'modals.php';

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Alert - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style/indexs.css">
    <link rel="stylesheet" href="style/darkmode.css"> <!-- Reference to external CSS file -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <body>
    <section class="header" style="background-image: linear-gradient(rgba(4, 9, 30, 0.7), rgba(4, 9, 30, 0.7)), url('uploads/bg1.jpg'); background-position: center; background-size: cover; min-height: 100vh; width: 100%;">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="uploads/logo.png" alt="Logo" width="60"> Bike Alert
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                              <li class="nav-item"><a class="nav-link" href="#">HOME</a></li>
                              <li class="nav-item"><a class="nav-link" href="#plans">PLAN</a></li>
                              <li class="nav-item"><a class="nav-link" href="#about-us">ABOUT</a></li>
                              <li class="nav-item"><a class="nav-link" href="#feedbacks">FEEDBACKS</a></li>
                              <li class="nav-item"><a class="nav-link" href="#contact-us">CONTACT</a></li>
                              <li class="nav-item">
                                  <?php if ($isLoggedIn): ?>
                                      <span class="nav-link"><?php echo $welcomeMessage; ?></span>
                                  <?php else: ?>
                                      <div class="d-flex gap-4"> <!-- Increased spacing for LOGIN & SIGN UP -->
                                          <a class="nav-link" href="javascript:void(0)" onclick="openModal('login')">LOGIN</a>
                                          <a class="nav-link" href="javascript:void(0)" onclick="openModal('signup')">SIGN UP</a>
                                      </div>
                                  <?php endif; ?>
                              </li>
                              <li class="nav-item d-flex align-items-center">
                                <label class="switch">
                                    <input type="checkbox" id="darkModeToggle">
                                    <span class="slider round"></span>
                                </label>
                                <span id="darkModeText" class="ms-2" style="color: white; font-weight: bold;">Dark Mode</span>
                            </li>
                          </ul>
                      </div>

              </div>
          </nav>
              <section class="home-section" id="home">
                  <div class="container">
                      <div class="content">
                        <h1 class="welcome-title">Welcome to Bike Alert</h1>
                        <p class="welcome-subtitle">Your go-to platform for real-time bike loitering alerts.</p>
                          <a href="#about-us" class="btn learn-more-btn">Learn More</a>
                      </div>
                  </div>
              </section>
      </section>

      <section class="plans py-5" id="plans">
          <div class="container text-center">
              <h1 class="display-4">Our Subscription Plans</h1>
              <p>Choose the perfect plan for your needs</p>

              <div class="row">
                  <!-- Basic Plan -->
                  <div class="col-md-4 mb-4">
                      <div class="card h-100">
                          <div class="card-header">
                              <h3 class="card-title">Basic Plan</h3>
                              <p class="h4">₱1000<span class="text-muted">/month</span></p>
                          </div>
                          <div class="card-body">
                              <img src="uploads/PB3.jpg" class="img-fluid mb-3" alt="Basic Plan">
                              <ul class="list-unstyled">
                                  <li>✔ lorem ipsum</li>
                                  <li>✔ lorem ipsum</li>
                                  <li>✔ lorem ipsum</li>
                                  <li>✖ lorem ipsum</li>
                                  <li>✖ lorem ipsum</li>
                              </ul>
                          </div>
                      </div>
                  </div>

                  <!-- Standard Plan -->
                  <div class="col-md-4 mb-4">
                      <div class="card h-100">
                          <div class="card-header">
                              <h3 class="card-title">Standard Plan</h3>
                              <p class="h4">$1500<span class="text-muted">/month</span></p>
                          </div>
                          <div class="card-body">
                              <img src="uploads/packageB2.jpg" class="img-fluid mb-3" alt="Standard Plan">
                              <ul class="list-unstyled">
                                <li>✔ lorem ipsum</li>
                                <li>✔ lorem ipsum</li>
                                <li>✔ lorem ipsum</li>
                                <li>✖ lorem ipsum</li>
                                <li>✖ lorem ipsum</li>
                              </ul>
                          </div>
                      </div>
                  </div>

                  <!-- Premium Plan -->
                  <div class="col-md-4 mb-4">
                      <div class="card h-100">
                          <div class="card-header">
                              <h3 class="card-title">Premium Plan</h3>
                              <p class="h4">$2000<span class="text-muted">/month</span></p>
                          </div>
                          <div class="card-body">
                              <img src="uploads/packageC1.jpg" class="img-fluid mb-3" alt="Premium Plan">
                              <ul class="list-unstyled">
                                <li>✔ lorem ipsum</li>
                                <li>✔ lorem ipsum</li>
                                <li>✔ lorem ipsum</li>
                                <li>✖ lorem ipsum</li>
                                <li>✖ lorem ipsum</li>
                              </ul>
                          </div>
                      </div>
                  </div>
              </div>

              <!-- Single "View More" button -->
              <a href="plans.php" class="btn btn-outline-dark btn-lg mt-3">View More</a>
          </div>
      </section>

    <section class="about py-5" id="about-us">
  <div class="container">
      <h1 class="display-4">About Us</h1>
      <p>This device alerts big bike owners when someone sits on or moves their bike. It uses motion sensors, GPS tracking, and instant notifications for quick response, enhancing security and peace of mind.</p>

      <div class="row">
          <div class="col-md-6 mb-4 about-col">
              <h2>How it works?</h2>
              <p>The Smart Big Bike Loitering Detection and Alert System with GPS is designed to enhance motorcycle security, especially in urban areas. The device is equipped with motion and pressure sensors that detect unauthorized activity, such as someone sitting on or attempting to move the bike. When triggered, the system immediately sends a notification to the owner's mobile phone, allowing for a quick response. If the situation escalates and the bike is stolen, the built-in GPS tracking feature enables the owner to monitor its real-time location. This system provides an added layer of protection, reducing the risk of theft and unauthorized access to the motorcycle.</p>
          </div>

          <div class="col-md-6 mb-4">
              <img src="uploads\icons8-about-us-100.png" class="img-fluid" alt="About Us Image">
          </div>
      </div>
  </div>
</section>


<!-- Testimonials -->
<section class="testimonials py-5" id="feedbacks">
  <div class="container">
      <h1 class="text-center mb-4">What Our User Say</h1>
      <p style="text-align: center;">"Clients share their positive experiences and highlight our commitment to excellence."</p>

      <div class="row">
          <!-- Testimonial 1 -->
          <div class="col-lg-6 mb-4">
              <div class="card shadow border-0">
                  <div class="card-body">
                      <div class="d-flex align-items-center mb-3">
                          <img src="uploads/John Smith.png" alt="John Doe" class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                          <h5 class="mb-0">John Doe</h5>
                      </div>
                      <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque facilisis nunc vel risus efficitur, eget gravida tortor dignissim.</p>
                      <div>
                          <i class="fa fa-star text-warning"></i>
                          <i class="fa fa-star text-warning"></i>
                          <i class="fa fa-star text-warning"></i>
                          <i class="fa fa-star text-warning"></i>
                          <i class="fa fa-star text-warning"></i>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Testimonial 2 -->
          <div class="col-lg-6 mb-4">
              <div class="card shadow border-0">
                  <div class="card-body">
                      <div class="d-flex align-items-center mb-3">
                          <img src="uploads/Jane Smith.png" alt="Jane Smith" class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                          <h5 class="mb-0">Jane Smith</h5>
                      </div>
                      <p class="card-text">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium. Nemo enim ipsam voluptatem quia voluptas.</p>
                      <div>
                          <i class="fa fa-star text-warning"></i>
                          <i class="fa fa-star text-warning"></i>
                          <i class="fa fa-star text-warning"></i>
                          <i class="fa fa-star text-warning"></i>
                          <i class="fa fa-star-half-alt text-warning"></i>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</section>


<!--contact us-->
        <section class="contact py-5" id="contact-us">
            <div class="container text-center">
                <h1 class="display-4">Contact Us</h1>
                <p>Get in touch with us for bookings, inquiries, or more information about our lighting and sound services.</p>
            </div>
        </section>

                <div class="container">
                <div class="row">

                    <div class="col-md-6 contact-col">
                        <div><i class="fa fa-home"></i><span><h5>123 Ipsum Street</h5><p>Caloocan City, Philippines</p></span></div>
                        <div><i class="fa fa-phone"></i><span><h5>+123 456 7890</h5><p>Monday to Saturday, 10AM TO 10PM</p></span></div>
                        <div><i class="fa fa-envelope"></i><span><h5>lorem@ipsum.com</h5><p>Send us a message</p></span></div>
                    </div>

                    <div class="col-md-6">
                        <form action="submit_form.php" method="POST">
                            <input type="text" name="name" class="form-control mb-3" placeholder="Enter your name" required>
                            <input type="email" name="email" class="form-control mb-3" placeholder="Enter your email address" required>
                            <textarea rows="8" name="message" class="form-control mb-3" placeholder="Message" required></textarea>
                            <button type="submit" class="btn btn-send">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <section class="location py-5" id="location">
            <div class="container">
                <h2 class="text-center">Our Location</h2>
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3860.04404969583!2d120.9947266!3d14.653441!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b686dd24e859%3A0xe442b57504cbf05f!2sUniversity%20of%20Caloocan%20City%20-%20South%20Campus!5e0!3m2!1sen!2sph!4v1741189300910!5m2!1sen!2sph" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>


        <footer class="footer mt-5 text-light" style="background: rgb(23, 32, 42); padding: 40px 0;">
            <div class="container">
                <div class="row text-center text-md-start">
                    <!-- Logo and About -->
                    <div class="col-md-3 mb-4">
                        <img src="uploads/logo.png" alt="Logo" style="width: 50px;">
                        <h5 class="d-inline ms-2" style="font-family: 'Poppins', sans-serif; color: white;">Bike Alert<span>🏍️</span></h5>
                        <p class="mt-2" style="font-size: 14px; color: white;">Your go-to platform for real-time bike loitering alerts.</p>
                    </div>

                    <!-- About Us -->
                    <div class="col-md-3 mb-4">
                        <h6 style="color: #518B34;">ABOUT US</h6>
                        <p style="font-size: 14px; color: white;">
                            <strong>Bike Alert</strong> This device alerts big bike owners when someone sits on or moves their bike. It uses motion sensors, GPS tracking, and instant notifications for quick response, enhancing security and peace of mind.
                        </p>
                    </div>

                    <!-- Location -->
                    <div class="col-md-3 mb-4">
                    <h6 style="color: #518B34;">OUR LOCATION</h6>
                        <p style="font-size: 14px; color: white;">2434 Sawata Area1 Maypajo Caloocan City.</p>
                    </div>

                    <!-- Contact Info / Account Options -->
                    <div class="col-md-3 mb-4">
                        <h6 style="color: #518B34;">CONTACT NUMBER</h6>
                        <p style="font-size: 14px; color: white;">+63 603 698 569</p>
                            <div class="footer-account">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <!-- If user is logged in -->
                                <h6>MY ACCOUNT</h6>
                                <p>➤ 
                                    <a href="<?php echo ($_SESSION['role'] === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>">
                                        My Account
                                    </a>
                                </p>
                                <p>✔ <a href="#">Controls</a></p>
                                <p>❌ <a href="logout.php">Logout</a></p>
                            <?php else: ?>
                                <!-- If user is logged out -->
                                <h6>YOUR ACCOUNT & MORE</h6>
                                <p>➤ <a href="javascript:void(0)" onclick="openModal('signup')">Create an account</a></p>
                                <p>✔ <a href="javascript:void(0)" onclick="openModal('login')">Login to your account</a></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Yellow Bar -->
            <div class="text-center py-3" style="background-color: #518B34; color: black;">
                <p class="mb-0">&copy; 2025 Bike Alert — <span style="color: black;">@BikeAlert</span></p>
                <!-- Social Icons -->
                <div class="mt-2">
                    <a href="#" class="mx-2" style="color: #1877F2;"><i class="fab fa-facebook fa-lg"></i></a> <!-- Facebook Blue -->
                    <a href="#" class="mx-2" style="color: #1DA1F2;"><i class="fab fa-twitter fa-lg"></i></a> <!-- Twitter Sky Blue -->
                    <a href="#" class="mx-2" style="color: #E4405F;"><i class="fab fa-instagram fa-lg"></i></a> <!-- Instagram Reddish-Pink -->
                </div>

            </div>
        </footer>
        <script>
        document.addEventListener("DOMContentLoaded", function () {
            const darkModeToggle = document.getElementById("darkModeToggle");
            const darkModeStylesheet = document.querySelector('link[href="style/darkmode.css"]');
            const darkModeText = document.getElementById("darkModeText");
            const body = document.body;

            // Function to enable dark mode
            function enableDarkMode() {
                body.classList.add("dark-mode");
                localStorage.setItem("darkMode", "enabled");
                if (darkModeStylesheet) darkModeStylesheet.disabled = false;
                if (darkModeText) darkModeText.textContent = "Light Mode";
            }

            // Function to disable dark mode
            function disableDarkMode() {
                body.classList.remove("dark-mode");
                localStorage.setItem("darkMode", "disabled");
                if (darkModeStylesheet) darkModeStylesheet.disabled = true;
                if (darkModeText) darkModeText.textContent = "Dark Mode";
            }

            // Check local storage for dark mode preference
            if (localStorage.getItem("darkMode") === "enabled") {
                enableDarkMode();
                if (darkModeToggle) darkModeToggle.checked = true;
            } else {
                disableDarkMode();
            }

            // Add event listener for dark mode toggle
            if (darkModeToggle) {
                darkModeToggle.addEventListener("change", function () {
                    if (this.checked) {
                        enableDarkMode();
                    } else {
                        disableDarkMode();
                    }
                });
            }
        });

        // Load external scripts dynamically after DOM loads
        function loadScript(src) {
            return new Promise((resolve, reject) => {
                const script = document.createElement("script");
                script.src = src;
                script.onload = resolve;
                script.onerror = reject;
                document.body.appendChild(script);
            });
        }

        // Load all scripts properly
        Promise.all([
            loadScript("js/homepage.js"),
            loadScript("js/login.js"),
            loadScript("js/signup.js"),
            loadScript("js/forgot_password.js")
        ])
        .then(() => console.log("All scripts loaded successfully"))
        .catch((error) => console.error("Error loading scripts:", error));
    </script>

    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</body>
</html>
