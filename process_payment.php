<?php
session_start();
require_once 'db_helper.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get form data
$user_id = $_SESSION['user_id'];
$plan_name = $_POST['plan_name'];
$amount = floatval($_POST['amount']);
$paypal_transaction_id = $_POST['paypal_transaction_id'];

// Validate input
if (empty($plan_name) || $amount <= 0 || empty($paypal_transaction_id)) {
    $_SESSION['error'] = "Invalid payment details received";
    header("Location: plans.php");
    exit();
}

try {
    // Insert payment with PayPal transaction ID
    $stmt = $conn->prepare(" INSERT INTO ba_payments (
            user_id,
            plan_name,
            amount,
            paypal_transaction_id,
            status
        ) VALUES (?, ?, ?, ?, 'completed')
    ");

    $stmt->bind_param("isds", $user_id, $plan_name, $amount, $paypal_transaction_id);
    $stmt->execute();

    $payment_id = $stmt->insert_id;
    $stmt->close();

    // Store payment details in session for the success page
    $_SESSION['payment_details'] = [
        'payment_id' => $payment_id,
        'plan_name' => $plan_name,
        'amount' => $amount,
        'transaction_id' => $paypal_transaction_id,
        'date' => date('Y-m-d H:i:s')
    ];

    header("Location: payment_success.php");
    exit();

} catch (Exception $e) {
    $_SESSION['error'] = "Payment processing failed: " . $e->getMessage();
    header("Location: plans.php");
    exit();
}
?>
