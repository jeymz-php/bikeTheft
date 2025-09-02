<?php
require 'db_helper.php';

$conn = new mysqli($server, $user, $pass, $dbname);
$result = $conn->query("SELECT movement_detected, silent_mode, status FROM motor_status WHERE id = 1");
$row = $result->fetch_assoc();
$movement_status = $row['movement_detected'];
$silent_mode = $row['silent_mode'];
$motor_status = $row['status'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Alert System</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>🚨 Motorcycle Movement Status</h2>
    <p id="movementText">Movement Detected: <strong><?= ($movement_status == 1) ? 'YES' : 'NO' ?></strong></p>

    <h2>🔕 Silent Mode (No Buzzer Sound)</h2>
    <label class="switch">
        <input type="checkbox" id="silentToggle" <?= ($silent_mode == 1) ? 'checked' : '' ?>>
        <span class="slider round"></span>
    </label>
    <p id="silentText">Silent Mode: <strong><?= ($silent_mode == 1) ? 'ON' : 'OFF' ?></strong></p>

    <h2>🔌 Turn Off Device</h2>
    <button onclick="turnOffArduino()">🛑 Turn Off Device</button>
    <button onclick="turnOnArduino()">✅ Turn On Device</button>
    <p id="arduinoStatus">Device Status: <strong><?= ($motor_status == 'ON') ? 'ON' : 'OFF' ?></strong></p>

    <script>
        // ✅ Handle Silent Mode Toggle
        $("#silentToggle").change(function() {
            var silent_mode = this.checked ? 1 : 0;

            $.post("update_silent_mode.php", { silent_mode: silent_mode }, function(response) {
                let data = JSON.parse(response);
                $("#silentText").html("Silent Mode: <strong>" + (silent_mode == 1 ? "ON" : "OFF") + "</strong>");
            });
        });

        // ✅ Handle Arduino Turn OFF
        function turnOffArduino() {
            $.post("update_motor_status.php", { motor_status: 'OFF' }, function(response) {
                let data = JSON.parse(response);
                $("#arduinoStatus").html("Device Status: <strong>OFF</strong>");
                alert("✅ Device Successfully Turned Off!");
            });
        }

        // ✅ Handle Arduino Turn ON
        function turnOnArduino() {
            $.post("update_motor_status.php", { motor_status: 'ON' }, function(response) {
                let data = JSON.parse(response);
                $("#arduinoStatus").html("Device Status: <strong>ON</strong>");
                alert("✅ Device Successfully Turned On!");
            });
        }

        // ✅ Auto Update Movement Status
        setInterval(function() {
            $.get("get_movement_status.php", function(response) {
                let data = JSON.parse(response);
                let movement_status = data.movement_detected == 1 ? "YES" : "NO";
                $("#movementText").html("Movement Detected: <strong>" + movement_status + "</strong>");
            });
        }, 3000);
    </script>
</body>
</html>
