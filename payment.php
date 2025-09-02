<?php
session_start();
require 'db_helper.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get plan from URL
$plan_name = isset($_GET['plan']) ? htmlspecialchars($_GET['plan']) : '';

// Fetch plan details from database
$plan_amount = '';
if (!empty($plan_name)) {
    $stmt = $conn->prepare("SELECT amount FROM ba_plans WHERE name = ?");
    $stmt->bind_param("s", $plan_name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $plan = $result->fetch_assoc();
        $plan_amount = $plan['amount'];
    }
    $stmt->close();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $errors = [];
    
    if (empty($_POST['gcash_number'])) {
        $errors[] = "GCash number is required";
    } elseif (!preg_match('/^09[0-9]{9}$/', $_POST['gcash_number'])) {
        $errors[] = "Invalid GCash number format (should be 09xxxxxxxxx)";
    }
    
    if (empty($_POST['gcash_name'])) {
        $errors[] = "GCash account name is required";
    }
    
    if (empty($_POST['reference_number'])) {
        $errors[] = "Reference number is required";
    }
    
    // Validate that the amount matches the plan
    if (empty($plan_amount) || floatval($_POST['amount']) != floatval($plan_amount)) {
        $errors[] = "Invalid payment amount for selected plan";
    }
    
    // Handle file upload
    $proof_filename = '';
    if (isset($_FILES['proof']) && $_FILES['proof']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if (!in_array($_FILES['proof']['type'], $allowed_types)) {
            $errors[] = "Only JPG, PNG, and GIF images are allowed";
        } elseif ($_FILES['proof']['size'] > $max_size) {
            $errors[] = "Image size must be less than 2MB";
        } else {
            // Create uploads directory if it doesn't exist
            $upload_dir = __DIR__ . '/uploads/payments/';
            
            if (!file_exists($upload_dir)) {
                if (!mkdir($upload_dir, 0755, true)) {
                    $errors[] = "Failed to create upload directory";
                }
            }
            
            if (file_exists($upload_dir)) {
                $proof_filename = 'payment_' . time() . '_' . basename($_FILES['proof']['name']);
                $upload_path = $upload_dir . $proof_filename;
                
                $proof_filename = preg_replace("/[^a-zA-Z0-9._-]/", "", $proof_filename);
                $upload_path = $upload_dir . $proof_filename;
                
                if (!move_uploaded_file($_FILES['proof']['tmp_name'], $upload_path)) {
                    $errors[] = "Failed to upload payment proof. Please try again.";
                }
            }
        }
    } else {
        $errors[] = "Payment proof is required";
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO payments 
            (user_id, plan_name, amount, gcash_number, gcash_name, reference_number, proof_filename, payment_date, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 'pending')");
        
        $stmt->bind_param(
            "isdssss",
            $_SESSION['user_id'],
            $plan_name,
            $plan_amount,
            $_POST['gcash_number'],
            $_POST['gcash_name'],
            $_POST['reference_number'],
            $proof_filename
        );
        
        if ($stmt->execute()) {
            $success = "Payment submitted successfully! Please wait for admin approval.";
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Payment - Bike Alert</title>
    <link rel="stylesheet" href="style/homepage.css">
    <style>
        /* Additional styles specific to payment page */
        .payment-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .payment-methods {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .gcash-info {
            flex: 1;
            min-width: 300px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #518B34;
        }
        
        .gcash-qr {
            flex: 1;
            min-width: 300px;
            text-align: center;
        }
        
        .gcash-qr img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .gcash-details {
            margin-top: 15px;
        }
        
        .gcash-details p {
            margin: 5px 0;
            font-size: 16px;
        }
        
        .gcash-details strong {
            color: #518B34;
        }
        
        .amount-display {
            font-size: 24px;
            color: #518B34;
            font-weight: bold;
            margin: 10px 0;
        }
        
        @media (max-width: 768px) {
            .payment-methods {
                flex-direction: column;
            }
            
            .gcash-info, .gcash-qr {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="logo">
            <img src="uploads/logo.png" alt="Bike Alert Logo">Bike Alert
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="plans.php">Plans</a>
            <a href="contact.php">Contact</a>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <section class="payment-section">
        <div class="payment-container">
            <h2>Complete Your Payment</h2>
            <p>You're subscribing to: <strong><?= $plan_name ?></strong></p>
            
            <?php if (!empty($plan_amount)): ?>
                <div class="amount-display">
                    Amount to Pay: ₱<?= number_format($plan_amount, 2) ?>
                </div>
            <?php endif; ?>
            
            <div class="payment-methods">
                <div class="gcash-info">
                    <h3>GCash Payment Instructions</h3>
                    <div class="gcash-details">
                        <p><strong>GCash Number:</strong> 09123456789</p>
                        <p><strong>Account Name:</strong> JUAN DELA CRUZ</p>
                        <p><strong>Amount:</strong> ₱<?= number_format($plan_amount, 2) ?></p>
                        <p>Please include your username in the payment reference.</p>
                    </div>
                </div>
                
                <div class="gcash-qr">
                    <h3>Scan QR Code to Pay</h3>
                    <img src="uploads/GCash Payment.jpg" alt="GCash QR Code">
                </div>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?= $error ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="success-message">
                    <p><?= $success ?></p>
                    <p><a href="user_dashboard.php">Go to Dashboard</a></p>
                </div>
            <?php else: ?>
                <form action="payment.php?plan=<?= urlencode($plan_name) ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="amount" value="<?= $plan_amount ?>">
                    
                    <div class="form-group">
                        <label for="gcash_number">GCash Number</label>
                        <input type="text" id="gcash_number" name="gcash_number" 
                               placeholder="09xxxxxxxxx" pattern="09[0-9]{9}" 
                               title="Please enter a valid GCash number (09xxxxxxxxx)" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gcash_name">GCash Account Name</label>
                        <input type="text" id="gcash_name" name="gcash_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reference_number">Reference Number</label>
                        <input type="text" id="reference_number" name="reference_number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="proof">Proof of Payment (Screenshot)</label>
                        <input type="file" id="proof" name="proof" accept="image/*" required>
                        <small>Upload a clear screenshot of your payment (max 2MB)</small>
                    </div>
                    
                    <button type="submit" class="submit-btn">Submit Payment</button>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Bike Alert. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>