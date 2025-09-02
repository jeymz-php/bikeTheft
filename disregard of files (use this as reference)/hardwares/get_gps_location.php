<?php
require_once 'db_helper.php';

$query = "SELECT latitude, longitude FROM gps_location WHERE id = 1";
$result = $conn->query($query);
$row = $result->fetch_assoc();

$response = [
    "latitude" => $row['latitude'] ?? null,
    "longitude" => $row['longitude'] ?? null
];

header('Content-Type: application/json');
echo json_encode($response);
?>
