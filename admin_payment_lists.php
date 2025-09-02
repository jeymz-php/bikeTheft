<?php
session_start();
require_once 'db_helper.php';

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Handle payment status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $payment_id = $_POST['payment_id'];
    $action = $_POST['action'];
    $notes = isset($_POST['notes']) ? $_POST['notes'] : '';
    
    // Validate action
    if (in_array($action, ['approve', 'reject'])) {
        $status = $action === 'approve' ? 'approved' : 'rejected';
        
        $stmt = $conn->prepare("UPDATE payments SET 
                              status = ?, 
                              processed_date = NOW(), 
                              admin_notes = ?
                              WHERE id = ?");
        $stmt->bind_param("ssi", $status, $notes, $payment_id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Payment $action" . "d successfully!";
        } else {
            $_SESSION['error'] = "Error updating payment: " . $stmt->error;
        }
        $stmt->close();
        
        header("Location: admin_payment_lists.php");
        exit();
    }
}

// Fetch all payments with user details
$sql = "SELECT p.*, u.full_name, u.email, s.amount 
        FROM payments p
        JOIN ba_users u ON p.user_id = u.user_id
        LEFT JOIN ba_plans s ON p.plan_name = s.name
        ORDER BY p.payment_date DESC";
$result = $conn->query($sql);
$payments = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management - Admin</title>
    <link rel="stylesheet" href="style/admin_payment_lists.css">
    <link rel="stylesheet" href="style/darkmode.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        <div class="container">
            <h2>Payment Management</h2>
            
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert success">
                    <?= $_SESSION['message']; unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert error">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            
            <div class="payment-filters">
                <div class="filter-group">
                    <label for="status-filter">Filter by Status:</label>
                    <select id="status-filter" onchange="filterPayments()">
                        <option value="all">All Payments</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="filter-group">
                    <input type="text" id="search-input" placeholder="Search by name or reference..." onkeyup="searchPayments()">
                </div>
            </div>
            
            <div class="payment-list">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Plan</th>
                            <th>Amount</th>
                            <th>GCash Details</th>
                            <th>Reference</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Proof</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                        <tr class="payment-row status-<?= $payment['status'] ?>">
                            <td>
                                <strong><?= htmlspecialchars($payment['full_name']) ?></strong><br>
                                <small><?= htmlspecialchars($payment['email']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($payment['plan_name']) ?></td>
                            <td>₱<?= number_format($payment['amount'], 2) ?></td>
                            <td>
                                <?= htmlspecialchars($payment['gcash_number']) ?><br>
                                <small><?= htmlspecialchars($payment['gcash_name']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($payment['reference_number']) ?></td>
                            <td><?= date('M d, Y h:i A', strtotime($payment['payment_date'])) ?></td>
                            <td>
                                <span class="status-badge status-<?= $payment['status'] ?>">
                                    <?= ucfirst($payment['status']) ?>
                                </span>
                                <?php if ($payment['processed_date']): ?>
                                    <br><small><?= date('M d, Y', strtotime($payment['processed_date'])) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($payment['proof_filename'])): ?>
                                    <a href="uploads/payments/<?= htmlspecialchars($payment['proof_filename']) ?>" 
                                       target="_blank" class="view-proof">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($payment['status'] === 'pending'): ?>
                                    <form method="POST" class="action-form">
                                        <input type="hidden" name="payment_id" value="<?= $payment['id'] ?>">
                                        <button type="submit" name="action" value="approve" class="btn approve">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                        <button type="button" onclick="showRejectModal(<?= $payment['id'] ?>)" class="btn reject">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="processed">Processed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Reject Payment Modal -->
    <div id="reject-modal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Reject Payment</h3>
            <form id="reject-form" method="POST">
                <input type="hidden" name="payment_id" id="reject-payment-id">
                <input type="hidden" name="action" value="reject">
                <div class="form-group">
                    <label for="reject-notes">Reason for rejection (optional):</label>
                    <textarea id="reject-notes" name="notes" rows="3"></textarea>
                </div>
                <button type="submit" class="btn reject">
                    <i class="fas fa-times"></i> Confirm Rejection
                </button>
            </form>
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
            
            // Highlight current page in sidebar
            document.querySelector('.sidebar a[href="admin_payment_lists.php"]').classList.add('active');
        });

        // Filter payments by status
        function filterPayments() {
            const status = document.getElementById('status-filter').value;
            const rows = document.querySelectorAll('.payment-row');
            
            rows.forEach(row => {
                if (status === 'all' || row.classList.contains(`status-${status}`)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Search payments
        function searchPayments() {
            const input = document.getElementById('search-input').value.toLowerCase();
            const rows = document.querySelectorAll('.payment-row');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(input)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Reject payment modal
        function showRejectModal(paymentId) {
            document.getElementById('reject-payment-id').value = paymentId;
            document.getElementById('reject-modal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('reject-modal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('reject-modal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>