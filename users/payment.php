<?php
session_start();
include("../header/header.php");
include("../includes/config.php");

// ✅ Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch service requests that require payment
$sql = "SELECT sr.request_id, sr.appliances, sr.service_type, COALESCE(sr.schedule, 'Not Scheduled') AS schedule, 
               p.amount, p.payment_status 
        FROM service_requests sr
        JOIN payments p ON sr.request_id = p.request_id
        WHERE sr.user_id = ? AND p.payment_status = 'Pending'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// ✅ Fetch payment history (completed payments)
$history_sql = "SELECT sr.request_id, sr.appliances, sr.service_type, 
                      COALESCE(sr.schedule, 'Not Scheduled') AS schedule, 
                      p.amount, p.payment_status, p.payment_date, p.payment_method,
                      (SELECT COUNT(*) FROM feedback f WHERE f.request_id = sr.request_id) AS has_feedback
               FROM service_requests sr
               JOIN payments p ON sr.request_id = p.request_id
               WHERE sr.user_id = ? AND p.payment_status = 'Completed'
               ORDER BY p.payment_date DESC";

$history_stmt = $conn->prepare($history_sql);
$history_stmt->bind_param("i", $user_id);
$history_stmt->execute();
$history_result = $history_stmt->get_result();
$history_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        /* QR Code Modal Styling */
        .qr-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
        }
        .qr-modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            position: relative;
        }
        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h3 class="text-center">Pending Payments</h3>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Appliance</th>
                    <th>Service Type</th>
                    <th>Schedule</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['appliances']) ?></td>
                        <td><?= htmlspecialchars($row['service_type']) ?></td>
                        <td><?= htmlspecialchars($row['schedule']) ?></td>
                        <td>₱<?= number_format($row['amount'], 2) ?></td>
                        <td>
                            <select name="payment_method" id="payment_method_<?= $row['request_id'] ?>" class="form-control payment-method" required>
                                <option value="Cash">Cash on Service</option>
                                <option value="Online">Gcash</option>
                            </select>
                        </td>
                        <td>
                            <form method="post" action="process_payment.php" class="d-inline">
                                <input type="hidden" name="request_id" value="<?= $row['request_id'] ?>">
                                <input type="hidden" name="amount" value="<?= $row['amount'] ?>">
                                <button type="submit" class="btn btn-success mt-2">Pay Now</button>
                            </form>

                            <form method="post" action="cancel_payment.php" class="d-inline">
                                <input type="hidden" name="request_id" value="<?= $row['request_id'] ?>">
                                <button type="submit" class="btn btn-danger mt-2">Cancel</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center text-muted">No pending payments.</p>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="home.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>
 <!-- Payment History Section -->
 <h3 class="text-center mt-5">Payment History</h3>
    
    <?php if ($history_result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Appliance</th>
                    <th>Service Type</th>
                    <th>Schedule</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Payment Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $history_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['appliances']) ?></td>
                        <td><?= htmlspecialchars($row['service_type']) ?></td>
                        <td><?= htmlspecialchars($row['schedule']) ?></td>
                        <td>₱<?= number_format($row['amount'], 2) ?></td>
                        <td><?= htmlspecialchars($row['payment_method']) ?></td>
                        <td><?= date('M d, Y h:i A', strtotime($row['payment_date'])) ?></td>
                        <td>
                            <?php if ($row['has_feedback'] > 0): ?>
                                <button class="btn btn-secondary btn-sm" disabled>Feedback Submitted</button>
                            <?php else: ?>
                                <a href="feedback.php?request_id=<?= $row['request_id'] ?>" class="btn btn-primary btn-sm">Leave Feedback</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center text-muted">No payment history available.</p>
    <?php endif; ?>
    
    <div class="text-center mt-3">
        <a href="home.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<!-- QR Code Modal -->
<div id="qr_code_modal" class="qr-modal">
    <div class="qr-modal-content">
        <span class="close" onclick="closeQRCode()">&times;</span>
        <p>Scan this QR code to proceed with Gcash payment:</p>
        <img src="uploads/qrcode.png" alt="Gcash QR Code" width="250">
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".payment-method").forEach(function(selectElement) {
        selectElement.addEventListener("change", function() {
            let paymentMethod = this.value;
            let qrModal = document.getElementById("qr_code_modal");

            if (paymentMethod === "Online") {
                qrModal.style.display = "flex";
            } else {
                qrModal.style.display = "none";
            }
        });
    });
});

function closeQRCode() {
    document.getElementById("qr_code_modal").style.display = "none";
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
