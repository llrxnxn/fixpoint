<?php
session_start();
include '../header/adminheader.php';
include '../includes/config.php';

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Access Denied! You must be an admin to access this page.";
    header("Location: ../users/login.php");
    exit();
}

// Handle feedback deletion if requested
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $feedback_id = $_GET['delete'];
    $delete_query = "DELETE FROM feedback WHERE feedback_id = ?";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->bind_param("i", $feedback_id);
    
    if ($delete_stmt->execute()) {
        $_SESSION['success'] = "Feedback deleted successfully.";
    } else {
        $_SESSION['error'] = "Error deleting feedback: " . $conn->error;
    }
    
    header("Location: manage_feedback.php");
    exit();
}

// Fetch all feedback with related information
$query = "SELECT f.*, 
          u.name AS customer_name, 
          t.name AS technician_name,
          sr.appliances,
          sr.service_type
          FROM feedback f
          JOIN users u ON f.user_id = u.user_id
          LEFT JOIN technicians t ON f.technician_id = t.technician_id
          JOIN service_requests sr ON f.request_id = sr.request_id
          ORDER BY f.created_at DESC";
          
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Feedback - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .feedback-card {
            margin-bottom: 20px;
            border-left: 5px solid #0d6efd;
        }
        .rating {
            color: #ffc107;
            font-size: 1.2rem;
        }
        .feedback-meta {
            color: #6c757d;
            font-size: 0.9rem;
        }
        .feedback-actions {
            position: absolute;
            top: 15px;
            right: 15px;
        }
    </style>
</head>
<body>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Manage Customer Feedback</h1>
        </div>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>All Customer Feedback</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($feedback = $result->fetch_assoc()): ?>
                                <div class="card feedback-card">
                                    <div class="card-body position-relative">
                                        <div class="feedback-actions">
                                            <a href="manage_feedback.php?delete=<?= $feedback['feedback_id'] ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this feedback?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                        
                                        <h5 class="card-title">
                                            <?= htmlspecialchars($feedback['appliances']) ?> - 
                                            <?= htmlspecialchars($feedback['service_type']) ?>
                                        </h5>
                                        
                                        <div class="rating mb-2">
                                            <?php for ($i = 0; $i < $feedback['rating']; $i++): ?>
                                                <i class="bi bi-star-fill"></i>
                                            <?php endfor; ?>
                                            <?php for ($i = $feedback['rating']; $i < 5; $i++): ?>
                                                <i class="bi bi-star"></i>
                                            <?php endfor; ?>
                                            <span class="ms-2 text-dark"><?= $feedback['rating'] ?>/5</span>
                                        </div>
                                        
                                        <p class="card-text"><?= htmlspecialchars($feedback['comments']) ?></p>
                                        
                                        <div class="feedback-meta mt-3">
                                            <p class="mb-1">
                                                <strong>Customer:</strong> <?= htmlspecialchars($feedback['customer_name']) ?>
                                            </p>
                                            <p class="mb-1">
                                                <strong>Technician:</strong> <?= htmlspecialchars($feedback['technician_name'] ?? 'Not Assigned') ?>
                                            </p>
                                            <p class="mb-0">
                                                <strong>Date:</strong> <?= date('F j, Y, g:i a', strtotime($feedback['created_at'])) ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="alert alert-info">
                                No feedback has been submitted yet.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>