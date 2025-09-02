<?php
session_start();
require_once 'db_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Database connection
require_once 'db_helper.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Messages</title>
    <link rel="stylesheet" href="style/admin_accs.css">
    <style>
        .messages-container {
            margin-left: 250px;
            padding: 20px;
        }
        
        .messages-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .messages-table th, .messages-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .messages-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        
        .messages-table tr:hover {
            background-color: #f5f5f5;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .btn {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn-email {
            background-color: #4CAF50;
            color: white;
        }
        
        .btn-view {
            background-color: #2196F3;
            color: white;
        }
        
        .btn-delete {
            background-color: #f44336;
            color: white;
        }
        
        .unread {
            font-weight: bold;
            background-color: #e6f7ff;
        }
        
        .message-modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 60%;
            border-radius: 5px;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .dark-mode .messages-table th {
            background-color: #333;
            color: white;
        }
        
        .dark-mode .messages-table tr:hover {
            background-color: #444;
        }
        
        .dark-mode .unread {
            background-color: #1a3a4a;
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

    <div class="messages-container">
        <h2>Contact Messages</h2>
        
        <?php
        // Fetch messages from database
        $query = "SELECT m.*, u.username AS admin_username, u.full_name AS admin_full_name 
          FROM ba_contact_messages m 
          LEFT JOIN ba_users u ON m.read_by = u.user_id 
          ORDER BY created_at DESC";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) > 0): ?>
            <table class="messages-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Read By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="<?= $row['is_read'] ? '' : 'unread' ?>">
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= date('M d, Y h:i A', strtotime($row['created_at'])) ?></td>
                            <td><?= $row['is_read'] ? 'Read' : 'Unread' ?></td>
                            <td><?= $row['admin_full_name'] ? htmlspecialchars($row['admin_full_name']) : ($row['admin_username'] ? htmlspecialchars($row['admin_username']) : '--') ?></td>
                            <td class="action-buttons">
                                <button class="btn btn-email" onclick="emailMessage(<?= $row['id'] ?>, '<?= htmlspecialchars($row['email']) ?>')">Email</button>
                                <button class="btn btn-view" onclick="viewMessage(<?= $row['id'] ?>, '<?= htmlspecialchars($row['name']) ?>', '<?= htmlspecialchars($row['email']) ?>', '<?= htmlspecialchars($row['message']) ?>', '<?= date('M d, Y h:i A', strtotime($row['created_at'])) ?>')">View</button>
                                <button class="btn btn-delete" onclick="deleteMessage(<?= $row['id'] ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No messages found.</p>
        <?php endif; ?>
    </div>

    <!-- Message View Modal -->
    <div id="messageModal" class="message-modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3 id="modalTitle">Message Details</h3>
            <div class="modal-body">
                <p><strong>From:</strong> <span id="modalName"></span> &lt;<span id="modalEmail"></span>&gt;</p>
                <p><strong>Date:</strong> <span id="modalDate"></span></p>
                <div class="message-content">
                    <p><strong>Message:</strong></p>
                    <p id="modalMessage"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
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
            
            // Modal close button
            const modal = document.getElementById('messageModal');
            const span = document.getElementsByClassName('close')[0];
            
            span.onclick = function() {
                modal.style.display = 'none';
            }
            
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        });
        
        function viewMessage(id, name, email, message, date) {
            // Update modal content
            document.getElementById('modalName').textContent = name;
            document.getElementById('modalEmail').textContent = email;
            document.getElementById('modalMessage').textContent = message;
            document.getElementById('modalDate').textContent = date;
            
            // Show modal
            document.getElementById('messageModal').style.display = 'block';
            
            // Mark as read
            markAsRead(id);
        }
        
        function markAsRead(id) {
            fetch('admin_mark_as_read.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id=' + id
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the row to remove unread styling and show who read it
                    const rows = document.querySelectorAll('.messages-table tbody tr');
                    rows.forEach(row => {
                        if (row.cells[0].textContent == id) {
                            row.classList.remove('unread');
                            row.cells[4].textContent = 'Read';
                            // Display full name if available, otherwise username
                            row.cells[5].textContent = data.admin_full_name || data.admin_username || '--';
                        }
                    });
                }
            });
        }
        
        function emailMessage(id, email) {
            window.location.href = 'mailto:' + email + '?subject=Re: Your Message to Bike Alert';
        }
        
        function deleteMessage(id) {
            if (confirm('Are you sure you want to delete this message?')) {
                fetch('admin_delete_contact_us_message.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the row from the table
                        const rows = document.querySelectorAll('.messages-table tbody tr');
                        rows.forEach(row => {
                            if (row.cells[0].textContent == id) {
                                row.remove();
                            }
                        });
                        
                        // Show success message
                        alert('Message deleted successfully.');
                    } else {
                        alert('Error deleting message: ' + data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>