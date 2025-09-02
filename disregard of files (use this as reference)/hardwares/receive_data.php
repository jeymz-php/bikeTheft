<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bikealert_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_GET['motor_status'])) {
    $status = $_GET['motor_status'];
    
    $sql = "INSERT INTO motor_status (motor_status) VALUES ('$status')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Data inserted successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
