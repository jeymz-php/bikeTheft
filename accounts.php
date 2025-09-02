<?php
session_start();
require_once 'db_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit();
}

$conn = $conn;
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$page_title = ($user_role === 'admin') ? "List of User/Admin Accounts" : "My Account";
$users = ($user_role === 'admin') ? getAllUsers($search) : [getUser($user_id)];

function getAllUsers($search = "") {
    global $conn;
    $sql = "SELECT user_id, full_name, email, phone_number, role, username, profile_picture FROM users";
    if (!empty($search)) {
        $sql .= " WHERE full_name LIKE ? OR email LIKE ?";
    }
    $stmt = $conn->prepare($sql);
    if (!empty($search)) {
        $search_param = "%" . $search . "%";
        $stmt->bind_param("ss", $search_param, $search_param);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getUser($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT user_id, full_name, email, phone_number, role, username, profile_picture FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style/accounts.css">
    <link rel="stylesheet" href="style/darkmode.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4><a href="index.php">Bike Alert</a></h4>
    <a href="<?php echo ($user_role === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>">📊 Dashboard</a>
    <a href="accounts.php"><?php echo ($user_role === 'admin') ? '👥 Admin Accounts' : '👤 My Account'; ?></a>
    <?php if ($user_role === 'admin'): ?>
        <button class="btn-add" onclick="openAddAdminModal()">➕ Add Admin</button>
    <?php endif; ?>
    <a href="plans.php">📋 Plans</a>
    <a href="controls.php">⚙️ Controls</a>
    <a href="logout.php" class="text-danger">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="content">
    <nav class="navbar navbar-light bg-light">
        <div class="container-fluid">
            <h3><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard'; ?></h3>

            <div class="d-flex align-items-center">
                <!-- Search Form -->
                <form class="d-flex" method="GET" action="">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search users..."
                            value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>">
                    <button class="btn btn-outline-dark" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Fetch User Profile Picture -->
    <?php

    $profile_picture = "uploads/default.jpg"; // Default image

    if (!empty($users[0]['profile_picture'])) {
        $profile_picture = "uploads/" . trim($users[0]['profile_picture']);
    }

    // Debugging output
    if (!file_exists($profile_picture)) {
        error_log("Profile picture not found: " . $profile_picture);
        $profile_picture = "uploads/default.jpg";
    }


    ?>

    <!-- My Account Section -->
    <?php if ($user_role !== 'admin'): ?>
    <div class="content">
        <h3 class="text-center">EDIT YOUR PROFILE</h3>

        <!-- Display Profile Picture -->
        <div class="text-center mb-3">
        <img src="<?php echo $profile_picture . '?t=' . time(); ?>" alt="Profile Picture" class="rounded-circle" width="120" height="120">
        </div>

        <!-- Profile Picture Upload -->
        <form id="editUserForm" method="POST" action="update_user.php" enctype="multipart/form-data">
            <input type="hidden" name="update_user_id" value="<?php echo $user_id; ?>">

            <div class="row">

            <div class="form-group mb-3 text-center">
    <label for="profile_picture" class="upload-link">Upload New Profile Picture</label>
    <input type="file" class="form-control d-none" id="profile_picture" name="profile_picture" accept="image/*">

    <span id="file-name" class="text-muted"></span>
    </div>

    <style>
    .upload-link {
    color: blue;
    text-decoration: underline;
    cursor: pointer;
    font-weight: bold;
    display: inline-block;
    margin-top: 10px;
    }

    .upload-link:hover {
    color: darkblue;
    }
    </style>

    <script>
    document.getElementById('profile_picture').addEventListener('change', function(event) {
    event.preventDefault(); // Prevent form from submitting
    var fileName = this.files[0] ? this.files[0].name : "No file chosen";
    document.getElementById('file-name').textContent = fileName;
    });

    document.querySelector('.upload-link').addEventListener('click', function(event) {
    event.preventDefault(); // Stop any default action
    document.getElementById('profile_picture').click();
    });

    </script>
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="full_name">Full Name:</label>
                        <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($users[0]['full_name']); ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="username">Username:</label>
                        <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($users[0]['username']); ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="phone_number">Contact Number:</label>
                        <input type="tel" class="form-control" name="phone_number" value="<?php echo htmlspecialchars($users[0]['phone_number']); ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="address">Email:</label>
                        <input type="text" class="form-control" name="email" value="<?php echo htmlspecialchars($users[0]['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Right Column -->
               <div class="col-md-6">

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-warning">SAVE CHANGES</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->




    <!-- Add Admin Modal -->
    <div id="addAdminModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Add New Admin</h2>
            <form id="addAdminForm" method="POST" action="add_admin_process.php">
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" class="form-control" name="full_name" id="full_name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" name="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" class="form-control" name="username" id="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                </div>
                <label for="role">Role:</label> <br>
                <input type="radio" id="user" name="role" value="user" required>
                <label for="user">User</label> <br>
                <input type="radio" id="admin" name="role" value="admin" required>
                <label for="admin">Admin</label> <br>
                <button type="submit" class="btn btn-success">Add Admin</button>
            </form>
            <div id="addAdminMessage"></div>
        </div>
    </div>

    <script>
    // Open Add Admin Modal
    function openAddAdminModal() {
        document.getElementById("addAdminModal").style.display = "block";
    }

    // Open Edit User Modal
    function openEditModal(user_id, full_name, email, phone_number, status) {
        document.getElementById("user_id").value = user_id;
        document.getElementById("full_name_user").value = full_name;
        document.getElementById("email_user").value = email;
        document.getElementById("phone_number_user").value = phone_number;
        document.getElementById("status").value = status;
        document.getElementById("editUserModal").style.display = "block";
    }

    // Close All Modals
    function closeModal() {
        document.getElementById("addAdminModal").style.display = "none";
        document.getElementById("editUserModal").style.display = "none";
    }

    // Close Modal When Clicking Outside
    window.onclick = function(event) {
        if (event.target.classList.contains("modal")) {
            closeModal();
        }
    };

    // Handle Add Admin Form Submission
    document.getElementById('addAdminForm').addEventListener('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        fetch('add_admin_process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('addAdminMessage').innerHTML = `<p class="success">${data.message}</p>`;
                setTimeout(() => {
                    closeModal(); // Close the modal
                    location.reload(); // Reload to show the new admin
                }, 1500);
            } else {
                document.getElementById('addAdminMessage').innerHTML = `<p class="error">${data.message}</p>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
    // Dark Mode Toggle
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;

    // Check if dark mode is enabled in localStorage
    if (localStorage.getItem('darkMode') === 'enabled') {
        body.classList.add('dark-mode');
        darkModeToggle.checked = true;
    }

    // Toggle dark mode
    darkModeToggle.addEventListener('change', () => {
        if (darkModeToggle.checked) {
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
