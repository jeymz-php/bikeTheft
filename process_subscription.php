<?php
session_start();
require 'db_helper.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login to subscribe to a plan'
    ]);
    exit;
}

// Validate inputs
$required = ['plan_name', 'fullname', 'contact', 'address', 'city', 'postal_code', 'amount'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        echo json_encode([
            'success' => false,
            'message' => 'All fields are required'
        ]);
        exit;
    }
}

// Validate phone number (should be 10 digits after +63)
if (!preg_match('/^[0-9]{10}$/', $_POST['contact'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid 10-digit Philippine contact number (without +63)'
    ]);
    exit;
}

// Validate amount is numeric
if (!is_numeric($_POST['amount'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid amount specified'
    ]);
    exit;
}

// Process the subscription
try {
    // Create variables to hold the values
    $user_id = $_SESSION['user_id'];
    $plan_name = $_POST['plan_name'];
    $fullname = $_POST['fullname'];
    $contact = '+63' . $_POST['contact'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postal_code = $_POST['postal_code'];
    $amount = $_POST['amount'];
    
    // Insert into subscriptions table
    $stmt = $conn->prepare("INSERT INTO subscriptions 
        (user_id, plan_name, fullname, contact, address, city, postal_code, amount, subscription_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    
    // Bind parameters using variables instead of direct array access
    $stmt->bind_param(
        "issssssd",
        $user_id,
        $plan_name,
        $fullname,
        $contact,
        $address,
        $city,
        $postal_code,
        $amount
    );
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Subscription successful! Redirecting to payment...',
            'redirect' => 'payment.php?plan=' . urlencode($plan_name)
        ]);
    } else {
        throw new Exception("Database error: " . $stmt->error);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error processing subscription: ' . $e->getMessage()
    ]);
}

$conn->close();
?>