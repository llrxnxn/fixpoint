Can't create, edit, or upload … Not enough storage.
<?php
session_start();
include("../includes/config.php");

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $request_id = intval($_POST['request_id']);
    $amount = floatval($_POST['amount']);

    // ✅ Validate payment details
    if ($request_id <= 0 || $amount <= 0) {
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

    // ✅ Simulate successful payment
    $update_query = "UPDATE payments SET payment_status = 'Completed', payment_date = NOW() WHERE request_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("i", $request_id);

    if ($stmt->execute()) {
        echo "<script>alert('Payment successful!'); window.location.href='payment.php';</script>";
    } else {
        echo "<script>alert('Error processing payment.');</script>";
    }

    $stmt->close();
}

$conn->close();
?>