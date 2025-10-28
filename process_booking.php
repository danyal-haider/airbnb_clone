<?php
session_start();
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Validate input
if (!isset($_POST['property_id'], $_POST['check_in'], $_POST['check_out'])) {
    $_SESSION['error'] = "Missing required fields";
    header("Location: property_details.php?id=" . $_POST['property_id']);
    exit();
}

$property_id = intval($_POST['property_id']);
$user_id = $_SESSION['user_id'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];

// Validate dates
$check_in_obj = new DateTime($check_in);
$check_out_obj = new DateTime($check_out);
$today = new DateTime();

if ($check_in_obj < $today || $check_out_obj <= $check_in_obj) {
    $_SESSION['error'] = "Invalid dates selected";
    header("Location: property_details.php?id=$property_id");
    exit();
}

// Calculate number of nights and total price
$interval = $check_in_obj->diff($check_out_obj);
$num_nights = $interval->days;

// Get property price
$stmt = $conn->prepare("SELECT price FROM properties WHERE id = ?");
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();
$property = $result->fetch_assoc();

$total_price = $property['price'] * $num_nights;

// Check if property is available for these dates
$stmt = $conn->prepare("SELECT id FROM bookings WHERE property_id = ? AND 
    ((check_in_date <= ? AND check_out_date >= ?) OR 
     (check_in_date <= ? AND check_out_date >= ?) OR 
     (check_in_date >= ? AND check_out_date <= ?))");
$stmt->bind_param("issssss", $property_id, $check_out, $check_out, $check_in, $check_in, $check_in, $check_out);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error'] = "Property is not available for the selected dates";
    header("Location: property_details.php?id=$property_id");
    exit();
}

// Create the booking
$stmt = $conn->prepare("INSERT INTO bookings (property_id, user_id, check_in_date, check_out_date, total_price) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iissd", $property_id, $user_id, $check_in, $check_out, $total_price);

if ($stmt->execute()) {
    $_SESSION['success'] = "Booking created successfully!";
} else {
    $_SESSION['error'] = "Error creating booking";
}

header("Location: property_details.php?id=$property_id");
?>