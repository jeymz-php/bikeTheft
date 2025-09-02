<?php
session_start();
require_once 'db_helper.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Fetch GPS location from database
$query = "SELECT latitude, longitude, DATE_FORMAT(updated_at, '%Y-%m-%d %h:%i:%s %p') AS updated_at_12hr, gps_status FROM ba_gps_location WHERE id = 1";
$result = $conn->query($query);
$row = $result->fetch_assoc();

$latitude = $row['latitude'] ?? 14.5995; // Default to Manila if not found
$longitude = $row['longitude'] ?? 120.9842;
$updated_at = $row['updated_at_12hr'] ?? "N/A";  // Use the formatted version
$gps_status = $row['gps_status'] ?? 1; // 1 = Enabled, 0 = Disabled
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controls</title>
    <link rel="stylesheet" href="style/controls.css">
    <link rel="stylesheet" href="style/darkmode.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>
<div class="menu-toggle">
    <span></span>
    <span></span>
    <span></span>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <h4><a href="index.php" style="text-decoration: none; color: inherit;">Bike Alert</a></h4>
    <div class="dark-mode-toggle">
        <label class="switch">
            <input type="checkbox" id="darkModeToggle">
            <span class="slider round"></span>
        </label>
        <span>Dark Mode</span>
    </div>
    <a href="<?= ($_SESSION['role'] === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>">📊 Dashboard</a>
    <a href="user_profile.php">👤 My Account</a>
    <a href="plans.php">📋 Plans</a>
    <a href="controls.php">⚙️ Controls</a>
    <a href="logout.php" class="text-danger">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="content">
    <h3>Device Location</h3>
    <div id="map"></div>

    <button onclick="getLocationDetails()">📍 Get Location Details</button>
    <button id="gpsToggleBtn" onclick="toggleGPS()">
        <?= $gps_status ? "🛰 Turn Off Location Tracker" : "📍 Turn On Location Tracker" ?>
    </button>

    <button onclick="sendLocationEmail()">📩 Send Location to Email</button>

    <div class="location-details" id="locationDetails">
        <p><strong>Location Name:</strong> <span id="locationName">N/A</span></p>
        <p><strong>Longitude:</strong> <span id="longitude"><?= $longitude ?></span></p>
        <p><strong>Latitude:</strong> <span id="latitude"><?= $latitude ?></span></p>
        <p><strong>Updated at:</strong> <span id="updatedAt"><?= $updated_at ?></span></p>
        <p><strong>GPS Status:</strong> <span id="gpsStatus"><?= $gps_status ? "Enabled" : "Disabled" ?></span></p>
    </div>
</div>

<script>
// Global variable to store the interval ID
var gpsUpdateInterval;

var map = L.map('map').setView([<?= $latitude ?>, <?= $longitude ?>], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
var marker = L.marker([<?= $latitude ?>, <?= $longitude ?>]).addTo(map);
marker.bindPopup("📍 This is your location").openPopup();

function getSensorStatus() {
    fetch('sensor/get_sensor_status.php')
        .then(response => response.json())
        .then(data => {
            document.getElementById("distance").innerText = data.distance + " cm";
            document.getElementById("movementStatus").innerText = data.movement_status;
            document.getElementById("sensorUpdatedAt").innerText = data.timestamp;
        })
        .catch(error => console.error("Error fetching sensor data:", error));
}

// Initialize intervals when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Start sensor updates
    setInterval(getSensorStatus, 5000);
    
    // Start GPS updates with exact 5-second interval
    startGPSUpdates();
});

function startGPSUpdates() {
    // Clear any existing interval to prevent multiple intervals running
    if (gpsUpdateInterval) {
        clearInterval(gpsUpdateInterval);
    }
    
    // Start new interval with exact 5-second updates
    gpsUpdateInterval = setInterval(function() {
        updateMapRealTime();
    }, 5000);
    
    // Also call immediately when starting
    updateMapRealTime();
}

function sendLocationEmail() {
    fetch('api/send_location_email.php', { method: 'POST' })
        .then(response => response.text())
        .then(data => {
            alert(data); // Show response from PHP (success or error)
        })
        .catch(error => {
            console.error("Error sending email:", error);
            alert("❌ Error sending email.");
        });
}

function getLocationDetails() {
    fetch('gps/get_gps_location.php')
        .then(response => response.json())
        .then(data => {
            if (data.latitude && data.longitude) {
                document.getElementById("longitude").innerText = data.longitude;
                document.getElementById("latitude").innerText = data.latitude;
                document.getElementById("updatedAt").innerText = data.updated_at_12hr || data.updated_at;
                document.getElementById("gpsStatus").innerText = data.gps_status ? "Enabled" : "Disabled";

                // Reverse Geocode: Fetch Location Name using OpenStreetMap API
                fetch(`https://nominatim.openstreetmap.org/reverse?lat=${data.latitude}&lon=${data.longitude}&format=json`)
                    .then(response => response.json())
                    .then(locationData => {
                        document.getElementById("locationName").innerText = locationData.display_name || "Unknown Location";
                    })
                    .catch(error => {
                        console.error("Error fetching location name:", error);
                        document.getElementById("locationName").innerText = "Error retrieving location";
                    });

                // Show location details section
                document.getElementById("locationDetails").style.display = "block";

                // Update GPS button text
                let gpsToggleBtn = document.getElementById("gpsToggleBtn");
                gpsToggleBtn.innerText = data.gps_status ? "🛰 Turn Off Location Tracker" : "📍 Turn On Location Tracker";
            } else {
                alert("❌ Failed to fetch location details.");
            }
        })
        .catch(error => {
            console.error("Error fetching location details:", error);
            alert("❌ Error retrieving location details.");
        });
    }

function toggleGPS() {
    fetch('gps/toggle_gps.php', { method: 'POST' })
        .then(response => response.json())
        .then(data => {
            document.getElementById("gpsStatus").innerText = data.gps_status ? "Enabled" : "Disabled";

            // Update button text after toggling GPS status
            let gpsToggleBtn = document.getElementById("gpsToggleBtn");
            gpsToggleBtn.innerText = data.gps_status ? "🛰 Turn Off Location Tracker" : "📍 Turn On Location Tracker";
            
            // If GPS was just enabled, start updates immediately
            if (data.gps_status) {
                startGPSUpdates();
            }
        });
    }

function updateMapRealTime() {
    fetch('gps/get_gps_location.php')
        .then(response => response.json())
        .then(data => {
            if (data.latitude && data.longitude) {
                map.setView([data.latitude, data.longitude], map.getZoom());

                marker.setLatLng([data.latitude, data.longitude])
                      .bindPopup("📍 Live Location")
                      .openPopup();

                document.getElementById("longitude").innerText = data.longitude;
                document.getElementById("latitude").innerText = data.latitude;
                document.getElementById("updatedAt").innerText = data.updated_at_12hr || data.updated_at;
                document.getElementById("gpsStatus").innerText = data.gps_status ? "Enabled" : "Disabled";
            }
        })
        .catch(error => console.error("Error updating real-time GPS:", error));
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

document.querySelector('.menu-toggle').addEventListener('click', function() {
    this.classList.toggle('active');
    document.querySelector('.sidebar').classList.toggle('active');
});
</script>
</body>
</html>