<?php
session_start();
include("../includes/config.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error_message'] = "Access Denied! You must be an customer to access this page.";
    header("Location: login.php"); // Redirect to login if not admin
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $request_id = intval($_POST['request_id']);
    $amount = floatval($_POST['amount']);
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'Cash'; // Default to "Cash"

    // ✅ Validate payment details
    if ($request_id <= 0 || $amount <= 0 || empty($payment_method)) {
        echo "<script>alert('Invalid payment details.'); window.location.href='payment.php';</script>";
        exit();
    }

    // ✅ Check if payment is pending
    $check_query = "SELECT payment_status FROM payments WHERE request_id = ? AND payment_status = 'Pending'";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result->num_rows === 0) {
        echo "<script>alert('Payment not found or already completed.'); window.location.href='payment.php';</script>";
        exit();
    }

    // ✅ Update payment status and method
    $payment_date = date("Y-m-d H:i:s"); // Get current timestamp
    $update_query = "UPDATE payments SET payment_status = 'Completed', payment_date = ?, payment_method = ? WHERE request_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssi", $payment_date, $payment_method, $request_id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: payment_success.php?request_id=" . $request_id);
        exit();
    } else {
        echo "<script>alert('Error processing payment.'); window.location.href='payment.php';</script>";
    }

    $stmt->close();
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process Payment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center">Process Payment</h2>

    <?php if ($request): ?>
        <div class="card mx-auto mt-4" style="max-width: 500px;">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($request['appliances']) ?> (<?= htmlspecialchars($request['service_type']) ?>)</h5>
                <p><strong>Total Price:</strong> <span class="text-success">₱<?= number_format($request['total_price'], 2) ?></span></p>
                
                <?php if ($request['payment_status'] === 'Completed'): ?>
                    <p class="text-success"><strong>Payment Status:</strong> Paid</p>
                    <a href="home.php" class="btn btn-primary w-100">Back to Home</a>
                <?php else: ?>
                    <form method="post" action="process_payment.php">
                        <input type="hidden" name="request_id" value="<?= $request['request_id'] ?>">
                        <input type="hidden" name="amount" value="<?= $request['total_price'] ?>">
                        
                        <label for="payment_method">Select Payment Method:</label>
                        <select name="payment_method" id="payment_method" class="form-control" required>
                            <option value="Cash">Cash on Service</option>
                            <option value="Online">Online Payment</option>
                        </select>

                        <button type="submit" name="confirm_payment" class="btn btn-success mt-3 w-100">Confirm Payment</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <p class="text-center text-danger">Invalid request or payment not found.</p>
        <div class="text-center">
            <a href="home.php" class="btn btn-primary">Back to Home</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
