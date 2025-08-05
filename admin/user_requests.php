<?php
session_start();
include("../includes/config.php");
include '../header/adminheader.php';

// ✅ Ensure admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Access Denied! You must be an admin to access this page.";
    header("Location: ../users/login.php");
    exit();
}

// ✅ Fetch all users and their service requests with payment details
$sql = "SELECT u.name AS user_name, sr.request_id, sr.appliances, sr.service_type, sr.description, sr.location, 
               sr.contact_number, sr.schedule, sa.status, p.payment_status, p.amount
        FROM service_requests sr
        JOIN users u ON sr.user_id = u.user_id
        JOIN service_assignments sa ON sr.request_id = sa.request_id
        LEFT JOIN payments p ON sr.request_id = p.request_id"; // Join payments table

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Service Requests</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">User Service Requests</h2>
    
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>User</th>
                    <th>Appliance</th>
                    <th>Service Type</th>
                    <th>Description</th>
                    <th>Location</th>
                    <th>Contact</th>
                    <th>Schedule</th>
                    <th>Status</th>
                    <th>Payment Status</th>
                    <th>Amount Paid</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['user_name']) ?></td>
                        <td><?= htmlspecialchars($row['appliances']) ?></td>
                        <td><?= htmlspecialchars($row['service_type']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td><?= htmlspecialchars($row['contact_number']) ?></td>
                        <td><?= htmlspecialchars($row['schedule']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td class="fw-bold <?= $row['payment_status'] === 'Paid' ? 'text-success' : 'text-danger' ?>">
                            <?= htmlspecialchars($row['payment_status']) ?>
                        </td>
                        <td>₱<?= number_format($row['amount'] ?? 0, 2) ?></td> <!-- Show 0 if null -->
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center text-danger">No service requests found.</p>
    <?php endif; ?>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
