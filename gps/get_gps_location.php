<?php
require_once '../db_helper.php';

// Fetch GPS location details and status with 12-hour formatted time
$query = "SELECT 
    latitude, 
    longitude, 
    DATE_FORMAT(updated_at, '%Y-%m-%d %h:%i:%s %p') AS updated_at_12hr,
    updated_at,
    gps_status 
FROM ba_gps_location 
WHERE id = 1";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    echo json_encode([
        'latitude' => $row['latitude'] ?? 0,
        'longitude' => $row['longitude'] ?? 0,
        'updated_at' => $row['updated_at_12hr'] ?? "N/A",  // Formatted 12-hour time
        'updated_at_raw' => $row['updated_at'] ?? null,    // Original timestamp for calculations
        'gps_status' => (int) $row['gps_status']
    ]);
} else {
    // If no data is found, return default values
    echo json_encode([
        'latitude' => 0,
        'longitude' => 0,
        'updated_at' => "N/A",
        'updated_at_raw' => null,
        'gps_status' => 0
    ]);
}

$conn->close();
?>