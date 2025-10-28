<?php
session_start();
require 'config.php';

// Enable debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Search functionality
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$sql = "SELECT * FROM properties";
if (!empty($location)) {
    $sql .= " WHERE location LIKE '%" . $conn->real_escape_string($location) . "%'";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airbnb Clone</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css ">
    <style>
        /* Your existing CSS styles go here (same as before) */
        /* We're omitting CSS for brevity */
    </style>
</head>
<style>
    /* Global Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Roboto, sans-serif;
    }
    
    body {
        color: #222;
        line-height: 1.5;
    }
    
    /* Navigation */
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 40px;
        border-bottom: 1px solid #ebebeb;
        position: sticky;
        top: 0;
        background: white;
        z-index: 100;
    }
    
    .logo {
        color: #ff385c;
        font-weight: bold;
        font-size: 22px;
        text-decoration: none;
        display: flex;
        align-items: center;
    }
    
    .logo i {
        font-size: 28px;
        margin-right: 8px;
    }
    
    .nav-links {
        display: flex;
        gap: 20px;
    }
    
    .nav-links a {
        color: #222;
        text-decoration: none;
        font-weight: 500;
        padding: 10px;
        border-radius: 20px;
    }
    
    .nav-links a:hover {
        background: #f7f7f7;
    }
    
    .user-menu {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 30px;
        cursor: pointer;
    }
    
    .user-menu:hover {
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Search Section */
    .search-container {
        display: flex;
        justify-content: center;
        padding: 20px 0;
        border-bottom: 1px solid #ebebeb;
    }
    
    .search-box {
        display: flex;
        align-items: center;
        width: 100%;
        max-width: 800px;
    }
    
    .search-input {
        flex: 1;
        padding: 12px 20px;
        border: 1px solid #ddd;
        border-radius: 30px;
        font-size: 16px;
        outline: none;
    }
    
    .search-btn {
        background: #ff385c;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 30px;
        margin-left: 10px;
        cursor: pointer;
        font-size: 16px;
    }
    
    /* Property Grid */
    .property-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        padding: 30px;
        max-width: 1400px;
        margin: 0 auto;
    }
    
    .property-card {
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
    }
    
    .property-image {
        height: 250px;
        overflow: hidden;
        position: relative;
    }
    
    .property-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }
    
    .property-card:hover .property-image img {
        transform: scale(1.03);
    }
    
    .property-info {
        padding: 10px 5px;
    }
    
    .property-info h3 {
        font-size: 16px;
        margin-bottom: 5px;
    }
    
    .property-price {
        font-weight: bold;
    }
    
    .property-location {
        color: #717171;
        font-size: 14px;
    }
    
    /* Footer */
    footer {
        text-align: center;
        padding: 20px;
        border-top: 1px solid #ebebeb;
        margin-top: 30px;
    }
</style>
<body>

<!-- Navigation -->
<nav class="navbar">
    <a href="index.php" class="logo">
        <i class="fab fa-airbnb"></i>
        <span>airbnb</span>
    </a>
    
    <div class="nav-links">
        <a href="#">Become a Host</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="my_bookings.php">My Bookings</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Sign Up</a>
        <?php endif; ?>
    </div>

    <div class="user-menu">
        <a href="profile.php"><i class="fas fa-user-circle"></i></a>
    </div>
</nav>

<!-- Search Section -->
<div class="search-container">
    <form method="GET" class="search-box">
        <input 
            type="text" 
            name="location" 
            class="search-input" 
            placeholder="Where are you going?"
            value="<?= htmlspecialchars($location); ?>"
        >
        <button type="submit" class="search-btn">
            <i class="fas fa-search"></i>
        </button>
    </form>
</div>

<!-- Property Listings -->
<div class="property-grid">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
                // Use fallback image if none exists
                $image = !empty($row['image']) ? 'uploads/properties/' . htmlspecialchars($row['image']) : 'images/default.jpg';
            ?>
            <a href="property_details.php?id=<?= $row['id']; ?>" class="property-card">
                <div class="property-image">
                    <img src="<?= $image; ?>" alt="<?= htmlspecialchars($row['title']); ?>">
                </div>
                <div class="property-info">
                    <h3><?= htmlspecialchars($row['title']); ?></h3>
                    <div class="property-price">$<?= number_format($row['price'], 2); ?> night</div>
                    <div class="property-location"><?= htmlspecialchars($row['location']); ?></div>
                </div>
            </a>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="grid-column: 1/-1; text-align: center;">No properties found. Try a different search.</p>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer>
    &copy; <?= date('Y'); ?> Airbnb Clone. All rights reserved.
</footer>

<script>
    document.querySelectorAll('.property-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.querySelector('img').style.transform = 'scale(1.03)';
        });
        card.addEventListener('mouseleave', () => {
            card.querySelector('img').style.transform = 'scale(1)';
        });
    });
</script>

</body>
</html>