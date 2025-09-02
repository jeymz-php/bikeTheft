<?php
require 'db_helper.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli($server, $user, $pass, $dbname);
    $silent_mode = $_POST['silent_mode'];

    $sql = "UPDATE motor_status SET silent_mode = '$silent_mode' WHERE id = 1";
    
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
