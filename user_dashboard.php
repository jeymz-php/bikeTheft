<?php
session_start();
require_once 'db_helper.php';

if (!isset($_SESSION['role'])) {
    header("Location: index.php");
    exit();
}

$conn = $conn;

// Fetch user details
$sql = "SELECT user_id, full_name, email, role FROM ba_users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Check if user has any approved payments
$sql = "SELECT COUNT(*) as approved_count FROM payments WHERE user_id = ? AND status = 'approved'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$approved_result = $stmt->get_result();
$approved_count = $approved_result->fetch_assoc()['approved_count'];
$stmt->close();

// Only fetch location data if user has approved payments
$gps_data = null;
$sensor_data = null;
if ($approved_count > 0) {
    // Fetch last known location
    $sql = "SELECT latitude, longitude, updated_at FROM ba_gps_location ORDER BY updated_at DESC LIMIT 1";
    $gps_result = $conn->query($sql);
    $gps_data = $gps_result->fetch_assoc();

    // Fetch last sensor data
    $sql = "SELECT distance, status, updated_at FROM ba_sensor_data ORDER BY updated_at DESC LIMIT 1";
    $sensor_result = $conn->query($sql);
    $sensor_data = $sensor_result->fetch_assoc();
}

// Fetch user's payment/subscription history
$sql = "SELECT p.*, s.name as plan_name, s.amount 
        FROM payments p
        LEFT JOIN ba_plans s ON p.plan_name = s.name
        WHERE p.user_id = ?
        ORDER BY p.payment_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$payment_result = $stmt->get_result();
$payments = [];
while ($row = $payment_result->fetch_assoc()) {
    $payments[] = $row;
}
$stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style/user_dashboard.css">
    <link rel="stylesheet" href="style/darkmode.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<button class="hamburger" id="hamburger">☰</button>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4><a href="index.php">Bike Alert</a></h4>
        <div class="dark-mode-toggle">
            <label class="switch">
                <input type="checkbox" id="darkModeToggle">
                <span class="slider round"></span>
            </label>
            <span>Dark Mode</span>
        </div>
        <a href="user_dashboard.php">📊 Dashboard</a>
        <a href="user_profile.php">👥 My Account</a>
        <a href="plans.php">📋 Plans</a>
        <a href="controls.php">⚙️ Controls</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container">
            <h3>Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!</h3>

            <?php if ($approved_count > 0): ?>
                <!-- Last Known Location (only shown if payment is approved) -->
                <div class="box">
                    <h4>📍 Last Known Location</h4>
                    <div id="map"></div>
                    <p><strong>Latitude:</strong> <?php echo $gps_data['latitude'] ?? 'N/A'; ?></p>
                    <p><strong>Longitude:</strong> <?php echo $gps_data['longitude'] ?? 'N/A'; ?></p>
                    <p><strong>Last Updated:</strong> <?php echo $gps_data['updated_at'] ?? 'N/A'; ?></p>
                </div>

                <?php if ($approved_count > 0): ?>
                <!-- Only show controls button if payment is approved -->
                <a href="controls.php" class="btn">Go to Controls</a>
            <?php endif; ?>

            <?php else: ?>
                <!-- Show message if no approved payments -->
                <div class="box">
                    <h4>🔒 Location Access</h4>
                    <p>Your bike's location tracking will be activated once your payment is approved.</p>
                    <?php if (!empty($payments)): ?>
                        <p>Current payment status: 
                            <span class="status-badge status-<?= strtolower($payments[0]['status']) ?>">
                                <?= htmlspecialchars($payments[0]['status']) ?>
                            </span>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Payment History Section -->
            <div class="box">
                <h4>💰 Subscription & Payment History</h4>
                <?php if (empty($payments)): ?>
                    <p>No payment history found. <a href="plans.php">Subscribe to a plan</a></p>
                <?php else: ?>
                    <div class="payment-history">
                        <table>
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Payment Date</th>
                                    <th>Status</th>
                                    <th>Proof</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?= htmlspecialchars($payment['plan_name']) ?></td>
                                    <td>₱<?= number_format($payment['amount'], 2) ?></td>
                                    <td><?= date('M d, Y H:i', strtotime($payment['payment_date'])) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= strtolower($payment['status']) ?>">
                                            <?= htmlspecialchars($payment['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (!empty($payment['proof_filename'])): ?>
                                            <a href="uploads/payments/<?= htmlspecialchars($payment['proof_filename']) ?>" 
                                               target="_blank" class="view-proof">
                                                <i class="fas fa-receipt"></i> View
                                            </a>
                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Leaflet.js -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let latitude = <?php echo $gps_data['latitude'] ?? '14.656038'; ?>;
            let longitude = <?php echo $gps_data['longitude'] ?? '120.969391'; ?>;

            let map = L.map('map').setView([latitude, longitude], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker([latitude, longitude]).addTo(map)
                .bindPopup("Last Known Location")
                .openPopup();
        });

        // Dark Mode Toggle
        const toggleSwitch = document.getElementById('darkModeToggle');
        const body = document.body;
        if (localStorage.getItem('darkMode') === 'enabled') {
            body.classList.add('dark-mode');
            toggleSwitch.checked = true;
        }
        toggleSwitch.addEventListener('change', () => {
            body.classList.toggle('dark-mode', toggleSwitch.checked);
            localStorage.setItem('darkMode', toggleSwitch.checked ? 'enabled' : 'disabled');
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.getElementById('hamburger');
            const sidebar = document.querySelector('.sidebar');
            const body = document.body;
            
            hamburger.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                body.classList.toggle('sidebar-active');
            });
            
            // Close sidebar when clicking on a link (optional)
            const sidebarLinks = document.querySelectorAll('.sidebar a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    sidebar.classList.remove('active');
                    body.classList.remove('sidebar-active');
                });
            });
        });
    </script>

</body>
</html>