<?php
// Database configuration
$servername = "localhost";
$username = "oubomnof_bikeTheft";
$password = "F.zsydd]wvl9";
$dbname = "oubomnof_bikeTheft";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    
    // Insert into database
    $stmt = $conn->prepare("INSERT INTO ba_contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $name, $email, $message);
    
    if ($stmt->execute()) {
        // Success - return JSON response for AJAX
        echo json_encode(['status' => 'success', 'message' => 'Thank you for contacting us, our team will email you within business hours.']);
    } else {
        // Error
        echo json_encode(['status' => 'error', 'message' => 'There was an error submitting your message. Please try again.']);
    }
    
    $stmt->close();
    $conn->close();
    exit();
}
?>