<?php
session_start();
require_once '../db_helper.php';
require __DIR__ . '/../vendor/autoload.php';

global $conn; // Ensure $conn is accessible

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "❌ User not logged in";
    exit();
}

// Get logged-in user's details (full_name & email)
$user_id = $_SESSION['user_id'];
$query = "SELECT full_name, email FROM ba_users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ User not found";
    exit();
}

$user = $result->fetch_assoc();
$full_name = $user['full_name'];
$email = $user['email'];

// Get latest GPS location
$query = "SELECT latitude, longitude, updated_at FROM ba_gps_location ORDER BY updated_at DESC LIMIT 1";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    echo "❌ No GPS data found";
    exit();
}

$gps = $result->fetch_assoc();
$latitude = $gps['latitude'];
$longitude = $gps['longitude'];
$updated_at = $gps['updated_at'];

// Reverse Geocode to get location name
$location_name = "Unknown Location";
$geo_url = "https://nominatim.openstreetmap.org/reverse?lat=$latitude&lon=$longitude&format=json";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $geo_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, "BikeAlertApp/1.0 (your-email@example.com)"); // Replace with your email

$geo_response = curl_exec($ch);
curl_close($ch);

if ($geo_response !== false) {
    $geo_data = json_decode($geo_response, true);
    $location_name = $geo_data['display_name'] ?? "Unknown Location";
}

// Send Email with Location Details
$mail = new PHPMailer(true);

try {
    // SMTP Settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'bikealert.2024@gmail.com';
    $mail->Password = 'yjez mhwl dbeh tzlw'; // Your App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Email Content
    $mail->setFrom('bikealert.2024@gmail.com', 'Bike Alert');
    $mail->addAddress($email);
    $mail->Subject = 'Bike Alert: Last Known Location Update';

    // HTML Email Body
    $dashboard_link = 'https://bsit-ucc.com/newbiketheft/bikeTheft/user_dashboard.php'; // Change to your actual URL
    $mail->isHTML(true);
    $mail->Body = "
        <p>Hello <b>$full_name</b>,</p>
        <p>Your bike's last known location is:</p>
        <p>📍 <b>Location:</b> $location_name</p>
        <p>🌍 <b>Latitude:</b> $latitude</p>
        <p>🌍 <b>Longitude:</b> $longitude</p>
        <p>🕒 <b>Last Updated:</b> $updated_at</p>
        <p>🔗 <b><a href='$dashboard_link' target='_blank' style='color: blue;'>Check the Dashboard</a></b></p>
    ";

    if ($mail->send()) {
        echo "✅ Location email sent to $email";
    } else {
        echo "❌ Email failed to send";
    }
} catch (Exception $e) {
    echo "❌ Mailer Error: " . $mail->ErrorInfo;
}
?>
