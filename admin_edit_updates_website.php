<?php
session_start();
require 'db_helper.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_update'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $is_important = isset($_POST['is_important']) ? 1 : 0;
        
        $stmt = $conn->prepare("INSERT INTO ba_updates (title, description, is_important) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $description, $is_important);
        $stmt->execute();
    } 
    elseif (isset($_POST['edit_update'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $is_important = isset($_POST['is_important']) ? 1 : 0;
        
        $stmt = $conn->prepare("UPDATE ba_updates SET title=?, description=?, is_important=? WHERE id=?");
        $stmt->bind_param("ssii", $title, $description, $is_important, $id);
        $stmt->execute();
    } 
    elseif (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $conn->prepare("DELETE FROM ba_updates WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

// Fetch all updates
$updates = $conn->query("SELECT * FROM ba_updates ORDER BY update_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings - Updates Management</title>
    <link rel="stylesheet" href="style/admin_edit_updates_website.css">
    <link rel="stylesheet" href="style/darkmode.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            <!-- Back Button -->
            <a href="admin_settings.php" class="back-button">← Back to Settings</a>
            <h1>Website Updates Management</h1>
            
            <!-- Add New Update Form -->
            <div class="update-form">
                <h2><?= isset($_GET['edit']) ? 'Edit Update' : 'Add New Update' ?></h2>
                <form method="POST">
                    <?php if (isset($_GET['edit'])): 
                        $edit_id = $_GET['edit'];
                        $edit_update = $conn->query("SELECT * FROM ba_updates WHERE id=$edit_id")->fetch_assoc();
                    ?>
                        <input type="hidden" name="id" value="<?= $edit_update['id'] ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="title">Title:</label>
                        <input type="text" id="title" name="title" required 
                            value="<?= isset($edit_update) ? htmlspecialchars($edit_update['title']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="5" required><?= isset($edit_update) ? htmlspecialchars($edit_update['description']) : '' ?></textarea>
                    </div>
                    
                    <div class="form-group checkbox">
                        <input type="checkbox" id="is_important" name="is_important" 
                            <?= isset($edit_update) && $edit_update['is_important'] ? 'checked' : '' ?>>
                        <label for="is_important">Mark as Important Update</label>
                    </div>
                    
                    <button type="submit" name="<?= isset($_GET['edit']) ? 'edit_update' : 'add_update' ?>">
                        <?= isset($_GET['edit']) ? 'Update' : 'Add' ?> Update
                    </button>
                    
                    <?php if (isset($_GET['edit'])): ?>
                        <a href="admin_edit_updates_website.php" class="cancel-btn">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <!-- Updates List -->
            <div class="updates-list">
                <h2>Current Updates</h2>
                <?php if ($updates->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Important</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($update = $updates->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($update['title']) ?></td>
                                    <td><?= nl2br(htmlspecialchars($update['description'])) ?></td>
                                    <td><?= date('M j, Y', strtotime($update['update_date'])) ?></td>
                                    <td><?= $update['is_important'] ? '⭐ Yes' : 'No' ?></td>
                                    <td class="actions">
                                        <a href="admin_edit_updates_website.php?edit=<?= $update['id'] ?>" class="edit">Edit</a>
                                        <a href="admin_edit_updates_website.php?delete=<?= $update['id'] ?>" class="delete" onclick="return confirm('Are you sure you want to delete this update?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No updates found.</p>
                <?php endif; ?>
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