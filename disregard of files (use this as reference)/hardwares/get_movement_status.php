<?php
require 'db_helper.php';
$conn = new mysqli($server, $user, $pass, $dbname);

$result = $conn->query("SELECT movement_detected FROM motor_status WHERE id = 1");
$row = $result->fetch_assoc();
$movement_status = $row['movement_detected'];

$conn->close();

echo json_encode([
    'movement_detected' => $movement_status
]);
?>
