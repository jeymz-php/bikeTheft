<?php session_start();
require_once 'db_helper.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="stylesheet" href="style/settings.css">
    <link rel="stylesheet" href="style/darkmode.css">
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4><a href="index.php" style="text-decoration: none; color: inherit; font-size: 24px;">Bike Alert</a></h4>
      <a href="<?php echo ($user_role === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>">📊 Dashboard</a>
      <a href="accounts.php"> <?php echo ($user_role === 'admin') ? '👥 Accounts' : '👤 My Account'; ?> </a>
          <a href="plans.php">📋 Plans</a>
      <a href="controls.php">⚙️ Controls</a>
      <a href="settings.php">🔧 Settings</a>
      <a href="logout.php" class="text-danger">🚪 Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">

      <!-- Top Bar -->
      <nav class="topbar">
          <h2>Settings</h2>
      </nav>

      <!-- Settings Container -->
      <div class="settings-container">
          <div class="setting-item">
              <h3>Dark Mode</h3>
              <label class="switch">
                  <input type="checkbox" id="darkModeToggle">
                  <span class="slider"></span>
              </label>
          </div>
      </div>

  </div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const darkModeToggle = document.getElementById("darkModeToggle");
    const darkModeStylesheet = document.querySelector('link[href="style/darkmode.css"]');

    // Check local storage for dark mode preference
    if (localStorage.getItem("darkMode") === "enabled") {
        document.body.classList.add("dark-mode");
        darkModeToggle.checked = true;
        darkModeStylesheet.disabled = false;
    } else {
        darkModeStylesheet.disabled = true;
    }

    // Toggle dark mode
    darkModeToggle.addEventListener("change", function () {
        if (this.checked) {
            document.body.classList.add("dark-mode");
            localStorage.setItem("darkMode", "enabled");
            darkModeStylesheet.disabled = false;
        } else {
            document.body.classList.remove("dark-mode");
            localStorage.setItem("darkMode", "disabled");
            darkModeStylesheet.disabled = true;
        }
    });
});
</script>

</body>
</html>
