<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db_helper.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$conn = new mysqli('localhost', 'oubomnof_bikeTheft', 'F.zsydd]wvl9', 'oubomnof_bikeTheft');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT user_id, full_name, email, role FROM ba_users WHERE full_name LIKE ? OR email LIKE ?";
$stmt = $conn->prepare($sql);
$searchTerm = "%$search%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

function getTotalUsers($conn) {
    $result = $conn->query("SELECT COUNT(*) AS total_users FROM ba_users");
    $row = $result->fetch_assoc();
    return $row['total_users'];
}
$total_users = getTotalUsers($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style/admin_dashboard.css">
    <link rel="stylesheet" href="style/darkmode.css">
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
<div class="content">
    <header>
        <h3>Admin Dashboard</h3>
        <button class="add-admin-btn" onclick="openAddAdminModal()">Add Admin</button>
    </header>
    
    <div class="cards">
        <div class="card" onclick="window.location.href='accounts.php'">
            <h5>Total Users</h5>
            <p><?php echo $total_users; ?></p>
        </div>
        <div class="card" onclick="window.location.href='plans.php'">
            <h5>Plans</h5>
            <p>View Plans</p>
        </div>
    </div>

    <h3>Registered Users</h3>

    <!-- Moved Search Bar Here -->
    <div class="search-bar">
        <form method="GET" action="">
            <input type="search" name="search" placeholder="Search users..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php $counter = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $counter; ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['role']); ?></td>
            </tr>
            <?php $counter++; endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Add Admin Modal -->
<div id="addAdminModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeAddAdminModal()">&times;</span>
        <h2>Add New Admin</h2>
        <form id="addAdminForm" method="POST" action="add_admin_process.php">
            <div class="form-group">
                <label for="full_name">Full Name:</label>
                <input type="text" class="form-control" name="full_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" class="form-control" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <input type="hidden" name="role" value="admin">
            <button type="submit" class="btn btn-success">Add Admin</button>
        </form>
    </div>
</div>

<script>
// Open Modal
function openAddAdminModal() {
    document.getElementById("addAdminModal").style.display = "block";
}

// Close Modal
function closeAddAdminModal() {
    document.getElementById("addAdminModal").style.display = "none";
}

// Close modal when clicking outside
window.onclick = function(event) {
    let modal = document.getElementById("addAdminModal");
    if (event.target === modal) {
        closeAddAdminModal();
    }
};

// Dark Mode Toggle
document.addEventListener("DOMContentLoaded", function () {
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;
    if (localStorage.getItem('darkMode') === 'enabled') {
        body.classList.add('dark-mode');
        darkModeToggle.checked = true;
    }
    darkModeToggle.addEventListener('change', function () {
        if (this.checked) {
            body.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            body.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
    });
});

// Add this to your existing script section in admin_dashboard.php

// Function to show notification
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        ${message}
        <span class="close-notification" onclick="this.parentElement.remove()">&times;</span>
    `;
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Handle form submission with AJAX
document.getElementById('addAdminForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('add_admin_process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            closeAddAdminModal();
            this.reset();
            
            // Refresh the page after 1 second to show the new admin
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    });
});
</script>

</body>
</html>