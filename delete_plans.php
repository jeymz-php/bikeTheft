<?php
session_start();
require_once 'db_helper.php';

// Ensure the user is logged in and an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  $_SESSION['error'] = "Unauthorized access!";
  header("Location: plans.php");
  exit();
}

// Handle delete request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_plan'])) {
  $plan_id = $_POST['plan_id'];

  $sql = "DELETE FROM plans WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $plan_id);

  if ($stmt->execute()) {
      $_SESSION['success'] = "Plan deleted successfully.";
  } else {
      $_SESSION['error'] = "Failed to delete plan.";
  }

  $stmt->close();
  header("Location: plans.php");
  exit();
}
?>
