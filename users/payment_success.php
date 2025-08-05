
<?php
session_start();
include("../header/header.php");
include("../includes/config.php");

// ✅ Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Check if request_id is set (from process_payment.php redirect)
if (!isset($_GET['request_id']) || !is_numeric($_GET['request_id'])) {
    die("<script>alert('Invalid payment request.'); window.location.href='payment.php';</script>");
}

$request_id = intval($_GET['request_id']);

// ✅ Retrieve payment details
$query = "SELECT sr.appliances, sr.service_type, p.amount, p.payment_date, p.payment_status 
          FROM service_requests sr
          JOIN payments p ON sr.request_id = p.request_id
          WHERE p.request_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $request_id);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();
$stmt->close();
$conn->close();

// ✅ If payment record is missing, redirect
if (!$payment) {
    die("<script>alert('Payment not found.'); window.location.href='payment.php';</script>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center text-success">Payment Successful!</h3>
        <p class="text-center">Thank you for your payment. Here are your transaction details:</p>

        <table class="table table-bordered">
            <tr>
                <th>Appliance</th>
                <td><?= htmlspecialchars($payment['appliances']) ?></td>
            </tr>
            <tr>
                <th>Service Type</th>
                <td><?= htmlspecialchars($payment['service_type']) ?></td>
            </tr>
            <tr>
                <th>Amount Paid</th>
                <td>₱<?= number_format($payment['amount'], 2) ?></td>
            </tr>
            <tr>
                <th>Payment Date</th>
                <td><?= htmlspecialchars($payment['payment_date']) ?></td>
            </tr>
            <tr>
                <th>Payment Status</th>
                <td>
                    <span class="badge bg-success"><?= htmlspecialchars($payment['payment_status']) ?></span>
                </td>
            </tr>
        </table>

        <div class="text-center">
            <a href="home.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>