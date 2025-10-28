<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$property_id = intval($_GET['id'] ?? 0);

// Verify property belongs to user
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $property_id, $_SESSION['user_id']);
$stmt->execute();
$property = $stmt->get_result()->fetch_assoc();

if (!$property) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $location = $_POST['location'] ?? '';
    $image = $property['image']; // default to existing image

    // If a new image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_name = basename($_FILES['image']['name']);
        $target_dir = "uploads/properties/";
        $target_file = $target_dir . time() . "_" . $image_name;

        // Move the uploaded file
        if (move_uploaded_file($image_tmp, $target_file)) {
            $image = basename($target_file);
        }
    }

    // Update query
    $stmt = $conn->prepare("UPDATE properties SET title = ?, description = ?, price = ?, location = ?, image = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ssdssii", $title, $description, $price, $location, $image, $property_id, $_SESSION['user_id']);

    if ($stmt->execute()) {
        header("Location: dashboard.php?message=Property+updated+successfully");
        exit();
    } else {
        echo "Error updating property.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit <?= htmlspecialchars($property['title']) ?> - Airbnb Clone</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            color: #222;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        textarea {
            min-height: 150px;
        }
        .btn {
            background: #FF385C;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>Edit Property</h1>
    
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($property['title']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required><?= htmlspecialchars($property['description']) ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Price ($)</label>
            <input type="number" name="price" step="0.01" min="1" value="<?= htmlspecialchars($property['price']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($property['location']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Image (Leave blank to keep current)</label>
            <input type="file" name="image" accept="image/*">
            <img src="uploads/properties/<?= htmlspecialchars($property['image']) ?>" style="max-width: 300px; margin-top: 10px;">
        </div>
        
        <button type="submit" class="btn">Update Property</button>
    </form>
</body>
</html>
