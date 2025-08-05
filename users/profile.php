<?php
session_start();
include '../header/header.php'; // Kept the header include
include("../includes/config.php");

// Check if the user is logged in and has the correct role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error_message'] = "Access Denied! You must be a customer to access this page.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user information
$sql = "SELECT name, contact, location, email, img_path, role, status FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style/profile.css">
</head>
<body>

<!-- Profile Section -->
<div class="container mt-5">
    <div class="profile-container text-center">
        <h2>User Profile</h2>
        <?php if (!empty($user['img_path'])): ?>
            <img src="<?php echo htmlspecialchars($user['img_path']); ?>" alt="Profile Picture" class="img-thumbnail" width="150">
        <?php endif; ?>
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Contact:</strong> <?php echo htmlspecialchars($user['contact']); ?></p>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($user['location']); ?></p>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($user['status']); ?></p>
        <a href="update_profile.php" class="btn btn-primary">Edit Profile</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<!-- Footer -->
<footer class="footer bg-light text-center mt-5 py-3">
    <p>© 2025 Fixpoint - All Rights Reserved</p>
</footer>

<!-- Bootstrap JS (Fixes Dropdown Issue) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
