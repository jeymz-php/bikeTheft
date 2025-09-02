<?php
require 'db_helper.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli($server, $user, $pass, $dbname);
    $motor_status = $_POST['motor_status'];

    $sql = "UPDATE motor_status SET status = '$motor_status' WHERE id = 1";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }

    $conn->close();
} else {
    echo json_encode(["status" => "error"]);
}
?>
