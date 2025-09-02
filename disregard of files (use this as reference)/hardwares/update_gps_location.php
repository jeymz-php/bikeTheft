<?php
include 'db_helper.php'; // Ensure this file correctly connects to your database

// ✅ Log Incoming Request
file_put_contents("debug_log.txt", "Request Method: " . $_SERVER["REQUEST_METHOD"] . "\n", FILE_APPEND);

// ✅ Check if Data is Sent via POST
if ($_POST) {

    file_put_contents("debug_log.txt", "POST Data Received: " . json_encode($_POST) . "\n", FILE_APPEND);

    if (isset($_POST['latitude']) && isset($_POST['longitude'])) {
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];

        // ✅ Sanitize Data
        $latitude = floatval($latitude);
        $longitude = floatval($longitude);

        // ✅ Insert or Update GPS Location in Database
        $sql = "UPDATE gps_location SET latitude = ?, longitude = ? WHERE id = 1"; 
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("dd", $latitude, $longitude);

        if ($stmt->execute()) {
            echo "✅ GPS Location Updated Successfully!";
        } else {
            echo "❌ Error Updating GPS Location!";
        }
    } else {
        echo "❌ Missing Latitude or Longitude!";
    }
} else {
    echo "❌ Invalid Request!";
}

// ✅ Debugging Output
file_put_contents("debug_log.txt", "Request Ended\n", FILE_APPEND);
?>
