<?php
session_start();
require 'db_helper.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $satisfaction = htmlspecialchars($_POST['satisfaction']);
    $feedback = htmlspecialchars($_POST['feedback']);

    $stmt = $conn->prepare("INSERT INTO feedbacks (first_name, last_name, email, satisfaction, comments) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $first_name, $last_name, $email, $satisfaction, $feedback);

    if ($stmt->execute()) {
        $_SESSION['feedback_success'] = "Thank you for your feedback, $first_name!";
    } else {
        $_SESSION['feedback_error'] = "Error submitting feedback: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
    
    header("Location: index.php#feedbacks");
    exit();
}
?>