<?php
require '../db_helper.php';

$sql = "SELECT distance, movement_status, timestamp FROM ba_sensor_data ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo json_encode($row);
?>
