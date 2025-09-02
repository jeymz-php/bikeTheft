<?php
require 'db_helper.php';

$conn = new mysqli($server, $user, $pass, $dbname);
$result = $conn->query("SELECT silent_mode FROM motor_status WHERE id = 1");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo $row['silent_mode'];
} else {
    echo "0"; // Default is OFF if no data
}

$conn->close();
?>
