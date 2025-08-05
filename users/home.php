<?php
session_start();
include '../header/header.php';
include("../includes/config.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error_message'] = "Access Denied! You must be an customer to access this page.";
    header("Location: login.php"); // Redirect to login if not admin
    exit();
}

// Get user details
$user_id = $_SESSION['user_id'] ?? 0; // Ensure user ID exists
$user_name = $_SESSION['name'] ?? "Guest"; // Display name
$user_img = $_SESSION['img_path'] ?? "default.png"; // Ensure correct profile image path

// Fetch available services
$query = "SELECT * FROM services";
$result = mysqli_query($conn, $query);

// Fetch user's service requests
$request_query = "SELECT sr.*, s.img_url FROM service_requests sr
                  JOIN services s ON sr.services_id = s.services_id
                  WHERE sr.user_id = ?";
$stmt = $conn->prepare($request_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_requests = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Fix Point</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style/home.css">
</head>
<body>

<div class="container text-center">
<h2 class="welcome-message">Welcome to Fix Point, <?php echo htmlspecialchars($user_name); ?>!</h2>

</div>

<div class="container">
    <main class="content">
        <section class="main-section">
            <h1>Welcome to FixPoint Services Request Platform</h1>
            <p>Request services, chat with support, and diagnose issues with your appliances.</p>

            <!-- ✅ Embed local video -->
            <div class="video-container">
                <video autoplay loop muted playsinline>
                    <source src="uploads/ads.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </section>

        <aside class="sidebar">
            <h2>Fixpoint</h2>
            <ul>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="self_diagnosis.php">Self-Diagnosis</a></li>
            </ul>
        </aside>
    </main>
</div>

<footer class="footer">
    <a href="policy.php">Privacy Policy</a>
    <a href="terms.php">Terms and Conditions</a>
</footer>

<!-- ✅ Bootstrap Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
