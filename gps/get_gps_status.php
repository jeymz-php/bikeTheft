<?php
require_once '../db_helper.php';

$query = "SELECT gps_status FROM ba_gps_location WHERE id = 1";
$result = $conn->query($query);
$row = $result->fetch_assoc();

echo $row['gps_status']; // Output "1" or "0"
?>
