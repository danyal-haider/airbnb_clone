<?php
session_start();
require 'config.php';

// Validate property ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Get property details
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$property = $result->fetch_assoc();

if (!$property) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($property['title']) ?> - Airbnb Clone</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            color: #222;
        }
        .property-image {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 12px;
        }
        .price {
            color: #FF385C;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #FF385C;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($property['title']) ?></h1>
    <img src="uploads/properties/<?= htmlspecialchars($property['image']) ?>" class="property-image">
    <p><?= nl2br(htmlspecialchars($property['description'])) ?></p>
    <div class="price">$<?= number_format($property['price'], 2) ?> per night</div>
    <p><strong>Location:</strong> <?= htmlspecialchars($property['location']) ?></p>
    
    <!-- Edit button links to edit_property.php -->
    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $property['user_id']): ?>
        <a href="edit_property.php?id=<?= $property['id'] ?>" style="
            background: #FF385C;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        ">
            Edit Property
        </a>
    <?php endif; ?>
    
    <!-- Booking Form -->
    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $property['user_id']): ?>
    <div class="booking-form" style="margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2>Book this property</h2>
        <form action="process_booking.php" method="POST">
            <input type="hidden" name="property_id" value="<?= $property['id'] ?>">
            <div style="margin-bottom: 15px;">
                <label for="check_in">Check-in Date:</label><br>
                <input type="date" id="check_in" name="check_in" required min="<?= date('Y-m-d') ?>" style="padding: 8px; width: 200px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="check_out">Check-out Date:</label><br>
                <input type="date" id="check_out" name="check_out" required min="<?= date('Y-m-d') ?>" style="padding: 8px; width: 200px;">
            </div>
            <button type="submit" style="background: #FF385C; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                Book Now
            </button>
        </form>
    </div>
    <?php endif; ?>
    <a href="index.php" class="back-link">← Back to Listings</a>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div style="background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
</body>
</html>