<?php
session_start();
require 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $location = trim($_POST['location']);
    $user_id = $_SESSION['user_id'];

    // Validate inputs
    if (empty($title) || empty($description) || empty($location) || $price <= 0) {
        $error = "Please fill in all fields correctly";
    } elseif (empty($_FILES['image']['name'])) {
        $error = "Please select an image for your property";
    } else {
        // Handle image upload
        $target_dir = "uploads/properties/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $imageFileType = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $image = uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $image;

        // Check if image file is valid
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check === false) {
            $error = "File is not an image";
        } elseif ($_FILES['image']['size'] > 5000000) { // 5MB limit
            $error = "Image size exceeds 5MB limit";
        } elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            $error = "Only JPG, JPEG, PNG & GIF files are allowed";
        } elseif (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO properties (title, description, price, location, image, user_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdssi", $title, $description, $price, $location, $image, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Property added successfully!";
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Database error: " . $conn->error;
                // Remove uploaded file if database insert failed
                if (file_exists($target_file)) {
                    unlink($target_file);
                }
            }
        } else {
            $error = "Sorry, there was an error uploading your file";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Property - Airbnb Clone</title>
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
            background-color: #fafafa;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            border-bottom: 1px solid var(--border);
            background: white;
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
        
        .form-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-header h1 {
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 16px;
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .image-upload {
            border: 2px dashed var(--border);
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .image-upload:hover {
            border-color: var(--primary);
        }
        
        .image-preview {
            max-width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 15px;
            display: none;
        }
        
        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: background 0.2s;
        }
        
        .btn:hover {
            background: #e61e4d;
        }
        
        .error {
            color: #ff0000;
            margin: 15px 0;
            padding: 10px;
            background: #ffeeee;
            border-radius: 5px;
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
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <!-- Main Form -->
    <div class="form-container">
        <div class="form-header">
            <h1><i class="fas fa-plus-circle"></i> Add New Property</h1>
            <p>List your property and start hosting guests</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Property Title*</label>
                <input type="text" id="title" name="title" required 
                       value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="description">Description*</label>
                <textarea id="description" name="description" required><?= 
                    isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' 
                ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Price per night ($)*</label>
                <input type="number" id="price" name="price" step="0.01" min="1" required 
                       value="<?= isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="location">Location*</label>
                <input type="text" id="location" name="location" required 
                       value="<?= isset($_POST['location']) ? htmlspecialchars($_POST['location']) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="image">Property Image*</label>
                <div class="image-upload" onclick="document.getElementById('image').click()">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 40px; color: var(--primary);"></i>
                    <p>Click to upload property image</p>
                    <p style="font-size: 14px; color: #717171;">(JPEG or PNG, max 5MB)</p>
                    <input type="file" id="image" name="image" accept="image/*" required 
                           style="display: none;" onchange="previewImage(this)">
                </div>
                <img id="imagePreview" class="image-preview">
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-home"></i> List My Property
            </button>
        </form>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                preview.style.display = 'block';
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>