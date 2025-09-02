<?php
header('Content-Type: application/json');

$url = "http://192.168.12.97/newbiketheft/bikeTheft/turn_off.php";

$response = file_get_contents($url);

if ($response !== false) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}
?>
