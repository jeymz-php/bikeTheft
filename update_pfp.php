<?php
session_start();
require_once 'db_helper.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_picture'])) {
    $target_dir = "uploads/";
    $file_name = basename($_FILES["profile_picture"]["name"]);
    $target_file = $target_dir . uniqid() . "_" . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validate file
    $allowed_extensions = ["jpg", "jpeg", "png", "gif"];
    if (!in_array($imageFileType, $allowed_extensions)) {
        header("Location: user_profile.php?error=Invalid file type");
        exit();
    }

    if ($_FILES["profile_picture"]["size"] > 2000000) {
        header("Location: user_profile.php?error=File too large (max 2MB)");
        exit();
    }

    if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
        // Update database with just the filename (not full path)
        $filename = basename($target_file);
        $sql = "UPDATE ba_users SET profile_picture = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $filename, $user_id);

        if ($stmt->execute()) {
            header("Location: user_profile.php?success=Profile picture updated");
        } else {
            header("Location: user_profile.php?error=Database error");
        }
        $stmt->close();
    } else {
        header("Location: user_profile.php?error=Upload failed");
    }
} else {
    header("Location: user_profile.php?error=No file selected");
}
$conn->close();
?>
