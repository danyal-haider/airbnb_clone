<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's properties with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 6;
$offset = ($page - 1) * $per_page;

$sql = "SELECT * FROM properties WHERE user_id = $user_id LIMIT $offset, $per_page";
$result = $conn->query($sql);

// Count total properties for pagination
$count_sql = "SELECT COUNT(*) as total FROM properties WHERE user_id = $user_id";
$count_result = $conn->query($count_sql);
$total_properties = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_properties / $per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Dashboard - Airbnb Clone</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #FF385C;
            --text: #222222;
            --light-gray: #f7f7f7;
            --border: #ebebeb;
        }
        
        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            color: var(--text);
            line-height: 1.6;
        }
        
        /* Navigation */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            background: white;
            z-index: 100;
        }
        
        .logo {
            color: var(--primary);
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
            align-items: center;
        }
        
        .nav-links a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            padding: 10px;
            border-radius: 20px;
        }
        
        .nav-links a:hover {
            background: var(--light-gray);
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 30px;
            cursor: pointer;
        }
        
        /* Dashboard Content */
        .dashboard-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .add-property-btn {
            background: var(--primary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .add-property-btn:hover {
            background: #e61e4d;
        }
        
        /* Property Grid */
        .property-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }
        
        .property-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .property-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }
        
        .property-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .property-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            gap: 10px;
        }
        
        .action-btn {
            background: white;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .property-info {
            padding: 15px;
        }
        
        .property-title {
            font-size: 18px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .property-price {
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .property-location {
            color: #717171;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .property-description {
            color: #484848;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin: 40px 0;
            gap: 10px;
        }
        
        .page-link {
            padding: 8px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            color: var(--text);
        }
        
        .page-link.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        /* Footer */
        footer {
            text-align: center;
            padding: 30px;
            border-top: 1px solid var(--border);
            margin-top: 50px;
            color: #717171;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="index.php" class="logo">
            <i class="fab fa-airbnb"></i>
            <span>airbnb</span>
        </a>
        
        <div class="nav-links">
            <a href="#">Become a Host</a>
            <a href="index.php">Browse Listings</a>
            <div class="user-menu">
                <a href="profile.php">
                <i class="fas fa-user-circle"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Your Host Dashboard</h1>
            <a href="add_property.php" class="add-property-btn">
                <i class="fas fa-plus"></i> Add New Property
            </a>
        </div>
        
        <h2>Your Listings (<?php echo $total_properties; ?>)</h2>
        
        <?php if ($result->num_rows > 0): ?>
            <div class="property-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="property-card">
                        <div class="property-image">
                            <img src="uploads/properties/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                            <div class="property-actions">
                                <a href="edit_property.php?id=<?php echo $row['id']; ?>" class="action-btn" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <a href="delete_property.php?id=<?php echo $row['id']; ?>" class="action-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this property?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <div class="property-info">
                            <h3 class="property-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                            <div class="property-price">$<?php echo number_format($row['price'], 2); ?> <span>per night</span></div>
                            <div class="property-location"><?php echo htmlspecialchars($row['location']); ?></div>
                            <p class="property-description"><?php echo htmlspecialchars($row['description']); ?></p>
                            <a href="property_details.php?id=<?php echo $row['id']; ?>">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>" class="page-link">Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>" class="page-link">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 50px 0;">
                <h3>You haven't listed any properties yet</h3>
                <p>Get started by adding your first property</p>
                <a href="add_property.php" class="add-property-btn" style="margin-top: 20px;">
                    <i class="fas fa-plus"></i> Add Your First Property
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        &copy; <?php echo date('Y'); ?> Airbnb Clone. All rights reserved.
    </footer>

    <script>
        // Simple confirmation for delete actions
        document.querySelectorAll('.action-btn.delete').forEach(btn => {
            btn.addEventListener('click', (e) => {
                if (!confirm('Are you sure you want to delete this property?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>