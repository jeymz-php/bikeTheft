<?php
require_once '../db_helper.php';

// Get current status
$query = "SELECT gps_status FROM ba_gps_location WHERE id = 1";
$result = $conn->query($query);
$row = $result->fetch_assoc();
$newStatus = ($row['gps_status'] == 1) ? 0 : 1;

// Update GPS status
$updateQuery = "UPDATE ba_gps_location SET gps_status = $newStatus WHERE id = 1";
$conn->query($updateQuery);

// Return new status
echo json_encode(['gps_status' => $newStatus]);
?>
