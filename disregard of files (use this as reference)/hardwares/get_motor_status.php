<?php
require 'db_helper.php';

header('Content-Type: text/plain');

// ✅ Connect to the Database
$conn = new mysqli($server, $user, $pass, $dbname);

// ✅ Check if Database Connection is Successful
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ✅ Query to Get the Motor Status (ON/OFF)
$result = $conn->query("SELECT status FROM motor_status WHERE id = 1");
$row = $result->fetch_assoc();

// ✅ Return Motor Status (1 = ON, 0 = OFF)
if ($row['status'] == 'ON') {
    echo "1";   // 🚀 Arduino Will Continue Working
} else {
    echo "0";   // 🚀 Arduino Will Turn Off Completely
}

$conn->close();
?>
