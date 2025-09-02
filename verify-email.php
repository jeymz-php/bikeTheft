<?php
require 'db_helper.php';

$token = $_GET['token'];

$stmt = $conn->prepare("SELECT verified FROM ba_users WHERE token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$message = "Invalid or expired token."; // Default message

if ($user) {
    if ($user['verified'] == 1) {
        $message = "Your email has already been verified.";
    } else {
        $updateStmt = $conn->prepare("UPDATE ba_users SET verified = 1 WHERE token = ?");
        $updateStmt->bind_param("s", $token);
        $updateStmt->execute();
        
        if ($updateStmt->affected_rows > 0) {
            $message = "Your email has now been verified.";
        }
        $updateStmt->close();
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Verification</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #b5d4a9;
            animation: fadeIn 3s ease-out;
        }
        .container {
            background: #111;
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 20px;
            box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.2);
            transform: scale(0.8);
            opacity: 0;
            animation: zoomIn 3s ease-in-out forwards;
        }
        .logo {
            width: 250px;
            margin-bottom: 20px;
        }
        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }
        @keyframes zoomIn {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        h2 {
            font-size: 48px;
        }
        .message {
            font-size: 32px;
            margin-top: 10px;
        }
        .redirect {
            margin-top: 20px;
            font-size: 16px;
            opacity: 0;
            animation: fadeIn 2s 3s forwards;
        }
    </style>
    <script>
        setTimeout(() => {
            window.location.href = "index.php";
        }, 8000);
    </script>
</head>
<body>
    <div class="container">
        <img src="uploads/lolologo.png" alt="Logo" class="logo">
        <h2>ACCOUNT VERIFICATION</h2>
        <p class="message"><?php echo $message; ?></p>
        <?php if ($message !== "Invalid or expired token."): ?>
            <p class="redirect">Proceeding to login...</p>
        <?php endif; ?>
    </div>
</body>
</html>
