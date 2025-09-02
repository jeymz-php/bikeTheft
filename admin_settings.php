<?php
session_start();
require 'db_helper.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings</title>
    <link rel="stylesheet" href="style/admin_settings.css">
    <link rel="stylesheet" href="style/darkmode.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .settings-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .settings-option {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .settings-option:hover {
            transform: translateY(-5px);
        }
        .settings-option a {
            text-decoration: none;
            color: var(--text-color);
            font-size: 18px;
            font-weight: bold;
            display: block;
            height: 100%;
        }
        .settings-option i {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4><a href="index.php">Bike Alert</a></h4>
        <div class="dark-mode-toggle">
            <label class="switch">
                <input type="checkbox" id="darkModeToggle">
                <span class="slider round"></span>
            </label>
            <span>Dark Mode</span>
        </div>
        <a href="admin_dashboard.php">📊 Dashboard</a>
        <a href="admin_accounts.php">👥 Accounts</a>
        <a href="admin_payment_lists.php">📃 Payments</a>
        <a href="admin_messages.php">📧 Contact Us</a>
        <a href="admin_summary_of_reports.php">📝 Reports</a>
        <a href="plans.php">📋 Plans</a>
        <a href="admin_settings.php">⚙ Settings</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="settings-container">
            <h1>Admin Settings</h1>
            
            <div class="settings-options">
                <div class="settings-option">
                    <a href="admin_edit_updates_website.php">
                        <i>📝</i>
                        Edit Updates/Improvements in Website
                    </a>
                </div>
                
                <div class="settings-option">
                    <a href="admin_edit_testimonials.php">
                        <i>💬</i>
                        Edit User Testimonials
                    </a>
                </div>
                
                <div class="settings-option">
                    <a href="#" onclick="alert('Feature coming soon!')">
                        <i>🎨</i>
                        Customize UI
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Dark Mode Toggle
        const toggleSwitch = document.getElementById('darkModeToggle');
        const body = document.body;

        // Check Local Storage for Dark Mode Preference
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
    </script>
</body>
</html>