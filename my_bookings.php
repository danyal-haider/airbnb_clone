<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user's bookings
$stmt = $conn->prepare("SELECT b.*, p.title, p.image, p.location 
    FROM bookings b 
    JOIN properties p ON b.property_id = p.id 
    WHERE b.user_id = ? 
    ORDER BY b.created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$bookings = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings - Airbnb Clone</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .booking-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
        }
        .property-image {
            width: 200px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
        .booking-details {
            flex: 1;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 14px;
        }
        .status-pending { background: #fff3e0; color: #e65100; }
        .status-confirmed { background: #e8f5e9; color: #2e7d32; }
        .status-cancelled { background: #ffebee; color: #c62828; }
    </style>
</head>
<body>
    <h1>My Bookings</h1>
    
    <?php if ($bookings->num_rows > 0): ?>
        <?php while ($booking = $bookings->fetch_assoc()): ?>
            <div class="booking-card">
                <img src="uploads/properties/<?= htmlspecialchars($booking['image']) ?>" class="property-image">
                <div class="booking-details">
                    <h2><?= htmlspecialchars($booking['title']) ?></h2>
                    <p><strong>Location:</strong> <?= htmlspecialchars($booking['location']) ?></p>
                    <p><strong>Check-in:</strong> <?= date('F j, Y', strtotime($booking['check_in_date'])) ?></p>
                    <p><strong>Check-out:</strong> <?= date('F j, Y', strtotime($booking['check_out_date'])) ?></p>
                    <p><strong>Total Price:</strong> $<?= number_format($booking['total_price'], 2) ?></p>
                    <p><strong>Status:</strong> 
                        <span class="status status-<?= $booking['status'] ?>">
                            <?= ucfirst($booking['status']) ?>
                        </span>
                    </p>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>You don't have any bookings yet.</p>
    <?php endif; ?>
    
    <a href="index.php" style="color: #FF385C; text-decoration: none;">← Back to Listings</a>
</body>
</html>