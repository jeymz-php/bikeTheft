<?php
require '../db_helper.php';

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $distance = isset($_POST['distance']) ? $_POST['distance'] : null;
    $alarm_status = isset($_POST['alarm_status']) ? $_POST['alarm_status'] : null;

    if ($distance !== null && $alarm_status !== null) {
        $sql = "UPDATE ba_sensor_data SET distance = ?, alarm_status = ?, updated_at = NOW() WHERE id = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("di", $distance, $alarm_status);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Sensor data updated successfully"]);
        } else {
            echo json_encode(["success" => false, "message" => "Database update failed"]);
        }

        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Invalid data received"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}
?>
