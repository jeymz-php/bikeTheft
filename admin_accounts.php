<?php
session_start();
require_once 'db_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Database connection
$conn = new mysqli('localhost', 'oubomnof_bikeTheft', 'F.zsydd]wvl9', 'oubomnof_bikeTheft');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT user_id, full_name, username, email, role, status FROM ba_users WHERE full_name LIKE ? OR email LIKE ?";
$stmt = $conn->prepare($sql);
$searchTerm = "%$search%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

// Separate users and admins into different arrays
$users = [];
$admins = [];
while ($row = $result->fetch_assoc()) {
    if ($row['role'] === 'admin') {
        $admins[] = $row;
    } else {
        $users[] = $row;
    }
}

// Function to get total users count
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
    <title>Admin Accounts</title>
    <link rel="stylesheet" href="style/admin_accs.css">
    <script src="script.js" defer></script>
    <style>
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 50%;
            max-width: 500px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-actions {
            margin-top: 20px;
            text-align: right;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #4CAF50;
            color: white;
        }

        .btn-secondary {
            background-color: #f44336;
            color: white;
            margin-right: 10px;
        }

        /* Dark mode modal styles */
        .dark-mode .modal-content {
            background-color: #333;
            color: #fff;
        }

        .dark-mode .form-group select,
        .dark-mode .form-group input {
            background-color: #444;
            color: #fff;
            border-color: #555;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4><a href="index.php">Bike Alert</a></h4>
        <!-- Dark Mode Toggle -->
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
        <div class="header">
            <h2>List of User/Admin Accounts</h2>
        </div>

        <div class="table-container">
            <h2>Admin Accounts</h2>
            <table>
                <tr>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
                <?php foreach ($admins as $admin): ?>
                <tr>
                    <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($admin['username']); ?></td>
                    <td><?php echo htmlspecialchars($admin['email']); ?></td>
                    <td><?php echo htmlspecialchars($admin['role']); ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="table-container">
            <h2>User Accounts</h2>
            <table>
                <tr>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                    <td><?php echo htmlspecialchars($user['status'] ?? 'active'); ?></td>
                    <td>
                        <button class="edit-btn"
                                data-id="<?php echo $user['user_id']; ?>"
                                data-fullname="<?php echo htmlspecialchars($user['full_name']); ?>"
                                data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                data-email="<?php echo htmlspecialchars($user['email']); ?>"
                                data-role="<?php echo htmlspecialchars($user['role']); ?>"
                                data-status="<?php echo htmlspecialchars($user['status'] ?? 'active'); ?>">
                            Edit
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit User Account</h2>
            <form id="editUserForm" action="update_user_admin.php" method="POST">
                <input type="hidden" name="user_id" id="editUserId">

                <div class="form-group">
                    <label for="editFullName">Full Name:</label>
                    <input type="text" id="editFullName" name="full_name" readonly>
                </div>

                <div class="form-group">
                    <label for="editUsername">Username:</label>
                    <input type="text" id="editUsername" name="username" readonly>
                </div>

                <div class="form-group">
                    <label for="editEmail">Email:</label>
                    <input type="email" id="editEmail" name="email" readonly>
                </div>

                <div class="form-group">
                    <label for="editRole">Role:</label>
                    <select id="editRole" name="role">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="editStatus">Status:</label>
                    <select id="editStatus" name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="expired">Expired</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal functionality
        const modal = document.getElementById("editUserModal");
        const span = document.getElementsByClassName("close")[0];

        // Open modal when edit button is clicked
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('editUserId').value = this.dataset.id;
                document.getElementById('editFullName').value = this.dataset.fullname;
                document.getElementById('editUsername').value = this.dataset.username;
                document.getElementById('editEmail').value = this.dataset.email;
                document.getElementById('editRole').value = this.dataset.role;
                document.getElementById('editStatus').value = this.dataset.status;
                modal.style.display = "block";
            });
        });

        // Close modal when X is clicked
        span.onclick = function() {
            modal.style.display = "none";
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        // Close modal function
        function closeModal() {
            modal.style.display = "none";
        }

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
