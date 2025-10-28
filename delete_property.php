<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$property_id = intval($_GET['id'] ?? 0);

// Verify the property belongs to the current user
$stmt = $conn->prepare("SELECT image FROM properties WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $property_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$property = $result->fetch_assoc();

if (!$property) {
    // Property not found or not owned by user
    header("Location: dashboard.php?error=Property+not+found");
    exit();
}

// Delete the image file if it exists
$image_path = "uploads/properties/" . $property['image'];
if (file_exists($image_path)) {
    unlink($image_path);
}

// Delete the property from the database
$stmt = $conn->prepare("DELETE FROM properties WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $property_id, $_SESSION['user_id']);
$stmt->execute();

header("Location: dashboard.php?message=Property+deleted+successfully");
exit();
?>
