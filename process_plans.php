<?php
session_start();
require_once 'db_helper.php';

// Redirect if not logged in as admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Database connection
$conn = new mysqli('localhost', 'oubomnof_bikeTheft', 'F.zsydd]wvl9', 'oubomnof_bikeTheft');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $features = $_POST['features'];
    $info = $_POST['info'];

    // Initialize image path variable
    $image_path = null;

    // Handle file upload only if a file was actually uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES['image']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is valid
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check === false) {
            die("File is not an image.");
        }

        // Check file size (max 5MB)
        if ($_FILES['image']['size'] > 5000000) {
            die("File is too large. Max size is 5MB.");
        }

        // Allow only certain file formats
        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            die("Only JPG, JPEG, PNG, and GIF files are allowed.");
        }

        // Upload the file
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            die("Error uploading file.");
        }

        $image_path = $target_file;
    }

    // Insert or update plan
    if (isset($_POST['plan_id'])) {
        // Update existing plan
        $plan_id = $_POST['plan_id'];

        if ($image_path) {
            // If new image was uploaded, update all fields including image
            $stmt = $conn->prepare("UPDATE ba_plans SET name = ?, price = ?, image = ?, features = ?, info = ? WHERE id = ?");
            $stmt->bind_param("sdsssi", $name, $price, $image_path, $features, $info, $plan_id);
        } else {
            // If no new image, update all fields except image
            $stmt = $conn->prepare("UPDATE ba_plans SET name = ?, price = ?, features = ?, info = ? WHERE id = ?");
            $stmt->bind_param("sdssi", $name, $price, $features, $info, $plan_id);
        }
    } else {
        // Insert new plan - image is required for new plans
        if (!$image_path) {
            die("Image is required when creating a new plan.");
        }
        $stmt = $conn->prepare("INSERT INTO ba_plans (name, price, image, features, info) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsss", $name, $price, $image_path, $features, $info);
    }

    if ($stmt->execute()) {
        $_SESSION['success'] = "Plan saved successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $stmt->error;
    }

    $stmt->close();
    header("Location: plans.php");
    exit();
}

$conn->close();
?>
