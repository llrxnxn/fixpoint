<?php
session_start();
include '../header/header.php';
include("../includes/config.php");



if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error_message'] = "Access Denied! You must be an customer to access this page.";
    header("Location: login.php"); // Redirect to login if not admin
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if request_id is provided
if (!isset($_GET['request_id'])) {
    echo "<script>alert('Invalid request!'); window.location.href='payment.php';</script>"; 
    exit();
}


$request_id = $_GET['request_id'];

// Verify that this request belongs to the user and is paid
$verify_query = "SELECT sr.request_id, sr.appliances, sr.service_type, sr.schedule,
                        p.amount, p.payment_date, p.payment_method,
                        t.technician_id, t.name AS technician_name
                 FROM service_requests sr 
                 JOIN payments p ON sr.request_id = p.request_id 
                 LEFT JOIN service_assignments sa ON sr.request_id = sa.request_id
                 LEFT JOIN technicians t ON sa.technician_id = t.technician_id
                 WHERE sr.request_id = ? AND sr.user_id = ? AND p.payment_status = 'Completed'";
$verify_stmt = $conn->prepare($verify_query);
$verify_stmt->bind_param("ii", $request_id, $user_id);
$verify_stmt->execute();
$verify_result = $verify_stmt->get_result();


$service_details = $verify_result->fetch_assoc();

// Check if feedback already exists
$check_query = "SELECT * FROM feedback WHERE request_id = ?";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("i", $request_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    echo "<script>alert('You have already submitted feedback for this service!'); window.location.href='payment.php';</script>";
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    if (!isset($_POST['rating']) || !isset($_POST['comments'])) {
        echo "<script>alert('Missing required fields!'); window.location.href='feedback.php?request_id=" . $request_id . "';</script>";
        exit();
    }
    
    $rating = intval($_POST['rating']);
    $comments = trim($_POST['comments']);
    
    // Validate rating
    if ($rating < 1 || $rating > 5) {
        echo "<script>alert('Invalid rating!'); window.location.href='feedback.php?request_id=" . $request_id . "';</script>";
        exit();
    }
    
    // Insert feedback
    $insert_query = "INSERT INTO feedback (request_id, user_id, technician_id, rating, comments, created_at) 
                     VALUES (?, ?, ?, ?, ?, NOW())";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("iiiis", $request_id, $user_id, $service_details['technician_id'], $rating, $comments);
    
    if ($insert_stmt->execute()) {
        echo "<script>alert('Thank you for your feedback!'); window.location.href='payment.php';</script>";
    } 
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Feedback</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .feedback-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        
        .service-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .rating-container {
            margin: 20px 0;
        }
        
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        
        .star-rating input {
            display: none;
        }
        
        .star-rating label {
            cursor: pointer;
            font-size: 30px;
            color: #ddd;
            padding: 0 5px;
        }
        
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #ffc107;
        }
    </style>
</head>
<body class="bg-light">

<div class="feedback-container">
    <h2 class="text-center mb-4">Leave Feedback</h2>
    
    <div class="service-details">
        <h5>Service Details</h5>
        <div class="row">
            <div class="col-md-6">
                <p><strong>Appliance:</strong> <?= htmlspecialchars($service_details['appliances']) ?></p>
                <p><strong>Service Type:</strong> <?= htmlspecialchars($service_details['service_type']) ?></p>
                <p><strong>Schedule:</strong> <?= htmlspecialchars($service_details['schedule']) ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Amount Paid:</strong> ₱<?= number_format($service_details['amount'], 2) ?></p>
                <p><strong>Payment Date:</strong> <?= date('M d, Y h:i A', strtotime($service_details['payment_date'])) ?></p>
                <p><strong>Technician:</strong> <?= htmlspecialchars($service_details['technician_name'] ?? 'Not Assigned') ?></p>
            </div>
        </div>
    </div>
    
    <form method="post" action="">
        <div class="rating-container">
            <h5>How would you rate our service?</h5>
            <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5" required />
                <label for="star5" title="5 stars">★</label>
                <input type="radio" id="star4" name="rating" value="4" />
                <label for="star4" title="4 stars">★</label>
                <input type="radio" id="star3" name="rating" value="3" />
                <label for="star3" title="3 stars">★</label>
                <input type="radio" id="star2" name="rating" value="2" />
                <label for="star2" title="2 stars">★</label>
                <input type="radio" id="star1" name="rating" value="1" />
                <label for="star1" title="1 star">★</label>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="comments" class="form-label">Comments</label>
            <textarea class="form-control" id="comments" name="comments" rows="5" placeholder="Please share your experience with our service..." required></textarea>
        </div>
        
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="payment.php" class="btn btn-secondary me-md-2">Cancel</a>
            <button type="submit" class="btn btn-primary">Submit Feedback</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>