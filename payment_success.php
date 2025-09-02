<?php
session_start();
require_once 'db_helper.php';

// Check if payment details exist
if (!isset($_SESSION['payment_details'])) {
    header("Location: index.php");
    exit();
}

// Get payment details from session
$payment = $_SESSION['payment_details'];
// Keep session data for receipt generation
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <link rel="stylesheet" href="style/plans.css">
    <style>
        .btn-receipt {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }
        .btn-receipt:hover {
            background: #218838;
        }
        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<!-- Include your header/sidebar as needed -->
<div class="container">
    <div class="success-container">
        <h1>🎉 Payment Successful!</h1>

        <div class="payment-details">
            <h2>Payment Details</h2>

            <div class="detail-row">
                <span class="detail-label">Payment ID:</span>
                <span class="detail-value"><?= htmlspecialchars($payment['payment_id']) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Plan Name:</span>
                <span class="detail-value"><?= htmlspecialchars($payment['plan_name']) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Amount Paid:</span>
                <span class="detail-value">₱<?= number_format($payment['amount'], 2) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Transaction ID:</span>
                <span class="detail-value"><?= htmlspecialchars($payment['transaction_id']) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value"><?= date('F j, Y \a\t g:i A', strtotime($payment['date'])) ?></span>
            </div>
        </div>

        <div class="actions">
            <form action="generate_receipt.php" method="GET">
                <input type="hidden" name="payment_id" value="<?= $payment['payment_id'] ?>">
                <button type="submit" class="btn-receipt">
                    <span>📄</span> Download Receipt
                </button>
            </form>
            <a href="index.php" class="btn btn-primary">Return to Home</a>
            <a href="plans.php" class="btn btn-secondary">View Plans</a>
        </div>
    </div>
</div>

<?php
// Clear the session after displaying
unset($_SESSION['payment_details']);
?>
</body>
</html>
