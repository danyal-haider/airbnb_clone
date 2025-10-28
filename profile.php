<?php

require_once 'config.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

// Prepare and execute query
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id); // "i" for integer
$stmt->execute();
$result = $stmt->get_result();

// Fetch user data
if ($user = $result->fetch_assoc()) {
    // User found, proceed to display profile
} else {
    echo "User not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .profile-box {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        h2 {
            margin-bottom: 10px;
        }

        h3 {
            margin-top: 0;
            color: #333;
        }

        p {
            margin: 10px 0;
        }

        .btn {
            display: inline-block;
            background-color: #ff385c;
            color: white;
            padding: 10px 20px;
            border: none;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }

        .btn:hover {
            background-color: #e12d50;
        }
    </style>
</head>
<body>

<div class="profile-box">
    <h2>Hello,</h2>
    <h3><?php echo htmlspecialchars($user['name']); ?></h3>

    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

</body>
</html>