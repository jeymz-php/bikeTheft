<?php
require 'db_helper.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli($server, $user, $pass, $dbname);
    $movement_status = $_POST['movement'];

    $sql = "UPDATE motor_status SET movement_detected = '$movement_status' WHERE id = 1";
    
    if ($conn->query($sql) === TRUE) {
        echo "Movement status updated!";
    } else {
        echo "Error updating movement status: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Invalid request!";
}
?>