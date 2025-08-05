<?php
session_start();
include '../header/landing_header.php';
include("../includes/config.php");

// Check if user is NOT logged in (instead of checking if they are logged in)
$user_logged_in = isset($_SESSION['user_id']) && $_SESSION['role'] === 'user';
$user_id = $_SESSION['user_id'] ?? 0; 
$user_name = $_SESSION['name'] ?? "Guest";

// Fetch available services
$query = "SELECT * FROM services";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

// Only fetch user requests if logged in
$user_requests = null;
if ($user_logged_in) {
    $request_query = "SELECT sr.*, s.img_url FROM service_requests sr
                      JOIN services s ON sr.services_id = s.services_id
                      WHERE sr.user_id = ?";
    $stmt = $conn->prepare($request_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_requests = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Point</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../style/services.css">
    
    <!-- FontAwesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</head>
<body>
   
    <div class="container mt-5 text-center">
        <h2>Welcome to Fix Point, <?php echo htmlspecialchars($user_name); ?>!</h2>

        <div class="mt-4">
            <a href="../users/login.php" class="btn btn-info">Login to Request Service</a>
            <a href="review.php" class="btn btn-info">Reviews</a>
        </div>

        <h3 class="mt-4">Our Services</h3>
        <div class="row">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="service-card">
                            <div class="appliance">
                                <?php if (!empty($row['img_url'])): ?>
                                    <img src="../users/uploads/<?php echo htmlspecialchars($row['img_url']); ?>" alt="Appliance Image">
                                <?php else: ?>
                                    <img src="default-image.jpg" alt="No Image Available">
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"> <?php echo htmlspecialchars($row['appliances']); ?> </h5>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No appliances found.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <a href="#privacy">Privacy Policy</a>
        <a href="#terms">Terms and Conditions</a>
    </footer>

    <!-- Bootstrap JS & jQuery for Dropdown -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <?php 
    if (isset($conn)) {
        $conn->close();
    }
    ?>

</body>
</html>