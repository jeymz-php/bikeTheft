<?php
session_start();
require_once 'db_helper.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get user data
$user = getUser($_SESSION['user_id']);
if (!$user) {
    die("User not found");
}

// Set profile picture path
$profile_picture = !empty($user['profile_picture']) ? "uploads/" . $user['profile_picture'] : "uploads/default.png";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile Account</title>
    <link rel="stylesheet" href="style/user_profile.css">
    <link rel="stylesheet" href="style/darkmode.css">
    <style>
        .alert {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            text-align: center;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .edit-mode {
            display: none;
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .profile-left {
            position: relative;
        }
        #uploadStatus {
            margin-top: 5px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <button class="hamburger" id="hamburger">☰</button>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3><a href="index.php">Bike Alert</a></h3>
        <!-- Dark Mode Toggle -->
        <div class="dark-mode-toggle">
            <label class="switch">
                <input type="checkbox" id="darkModeToggle">
                <span class="slider round"></span>
            </label>
            <span>Dark Mode</span>
        </div>
        <a href="user_dashboard.php">📊 Dashboard</a>
        <a href="user_profile.php">👤 My Account</a>
        <a href="plans.php">📋 Plans</a>
        <a href="controls.php">⚙️ Controls</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="header">
            <header>
                <h3>My Profile Account</h3>
            </header>
        </div>

        <!-- Display messages -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert success"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="alert error"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <!-- Profile Container -->
        <div class="profile-container">
            <!-- Profile Picture Form (Separate from main form) -->
            <div class="profile-left">
                <img src="<?= htmlspecialchars($profile_picture) ?>" alt="Profile Picture" class="profile-img" id="profileImage">
                <form action="update_pfp.php" method="POST" enctype="multipart/form-data" id="pictureForm">
                    <input type="file" name="profile_picture" id="profileInput" accept="image/jpeg, image/png, image/gif" style="display:none;">
                    <button type="button" onclick="document.getElementById('profileInput').click()" class="upload-btn">
                        Change Profile Picture
                    </button>
                    <div id="uploadStatus"></div>
                </form>
            </div>

            <!-- Main Profile Form -->
            <form action="update_user.php" method="POST" class="profile-right">
                <input type="hidden" name="user_id" value="<?= htmlspecialchars($user['user_id']) ?>">

                <div class="user-details">
                    <div class="form-group">
                        <label><strong>Fullname:</strong></label>
                        <span id="fullnameText"><?= htmlspecialchars($user['full_name']) ?></span>
                        <input type="text" name="full_name" class="edit-mode" id="fullnameInput"
                               value="<?= htmlspecialchars($user['full_name']) ?>">
                    </div>

                    <div class="form-group">
                        <label><strong>Username:</strong></label>
                        <span><?= htmlspecialchars($user['username']) ?></span>
                    </div>

                    <div class="form-group">
                        <label><strong>Email:</strong></label>
                        <span id="emailText"><?= htmlspecialchars($user['email']) ?></span>
                        <input type="email" name="email" class="edit-mode" id="emailInput"
                               value="<?= htmlspecialchars($user['email']) ?>">
                    </div>

                    <div class="form-group">
                        <label><strong>Contact Number:</strong></label>
                        <span id="contactText"><?= htmlspecialchars($user['phone_number']) ?></span>
                        <input type="text" name="phone_number" class="edit-mode" id="contactInput"
                               value="<?= htmlspecialchars($user['phone_number']) ?>">
                    </div>

                    <div class="form-group">
                        <label><strong>Status:</strong></label>
                        <span class="text-mode <?= ($user['status'] == 'active') ? 'active-status' : 'inactive-status' ?>">
                            <?= ucfirst(htmlspecialchars($user['status'])) ?>
                        </span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="edit-btn" id="editBtn" onclick="toggleEditMode()">Edit Profile</button>
                    <button type="submit" class="save-btn" id="saveBtn" style="display:none;">Save Changes</button>
                </div>
            </form>
        </div>

        <script>
        // Profile picture handling
        document.getElementById('profileInput').addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImage').src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);

                // Show upload status
                const statusElement = document.getElementById('uploadStatus');
                statusElement.textContent = "Uploading...";
                statusElement.style.color = "blue";

                // Submit form
                document.getElementById('pictureForm').submit();
            }
        });

        // Toggle between view and edit modes
        function toggleEditMode() {
            const isEditing = document.getElementById('editBtn').textContent === 'Edit Profile';

            // Toggle all input fields
            document.querySelectorAll('.edit-mode').forEach(input => {
                input.style.display = isEditing ? 'block' : 'none';
            });

            // Toggle all text spans
            document.querySelectorAll('#fullnameText, #emailText, #contactText').forEach(span => {
                span.style.display = isEditing ? 'none' : 'block';
            });

            // Toggle buttons
            document.getElementById('editBtn').style.display = isEditing ? 'none' : 'block';
            document.getElementById('saveBtn').style.display = isEditing ? 'block' : 'none';

            // Update button text
            document.getElementById('editBtn').textContent = isEditing ? 'Cancel' : 'Edit Profile';
        }

        // Dark Mode Toggle
        const toggleSwitch = document.getElementById('darkModeToggle');
        const body = document.body;

        if (localStorage.getItem('darkMode') === 'enabled') {
            body.classList.add('dark-mode');
            toggleSwitch.checked = true;
        }

        toggleSwitch.addEventListener('change', () => {
            if (toggleSwitch.checked) {
                body.classList.add('dark-mode');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                body.classList.remove('dark-mode');
                localStorage.setItem('darkMode', 'disabled');
            }
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.getElementById('hamburger');
            const sidebar = document.querySelector('.sidebar');
            
            hamburger.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
            
            // Close sidebar when clicking on a link
            const sidebarLinks = document.querySelectorAll('.sidebar a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    sidebar.classList.remove('active');
                });
            });
        });
        </script>
    </div>
</body>
</html>
