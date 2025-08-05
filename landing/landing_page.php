<?php
session_start();
include("../includes/config.php");

// Check if user is logged in, redirect to home.php if true
if (isset($_SESSION['user_id'])) {
    header("Location: ../users/home.php");
    exit();
}

$user_name = "Guest";

// Fetch available services
$query = "SELECT * FROM services";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Point | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <link rel="stylesheet" href="../style/landing.css">
    <link rel="stylesheet" href="../style/home.css">
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="landing_page.php">Fixpoint</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="landing_page.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="../users/login.php">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="container text-center">
    <h2 class="welcome-message">Welcome to Fix Point, <?php echo htmlspecialchars($user_name); ?>!</h2>
</div>

<div class="container">
    <main class="content">
        <section class="main-section">
            <h1>FixPoint Services Request Platform</h1>
            <p>Request services, chat with support, and diagnose issues with your appliances.</p>

            <!-- Embedded Video -->
            <div class="video-container">
                <video autoplay loop muted playsinline>
                    <source src="../users/uploads/ads.mp4" type="video/mp4">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
