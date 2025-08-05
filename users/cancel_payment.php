<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error_message'] = "Access Denied!";
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['request_id'])) {
    $request_id = $_POST['request_id'];

    // Update the payment status to "Cancelled"
    $sql = "UPDATE payments SET payment_status = 'Cancelled' WHERE request_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $request_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Payment request cancelled successfully.";
    } else {
        $_SESSION['error_message'] = "Failed to cancel payment request.";
    }

    $stmt->close();
    header("Location: payment.php"); // Redirect back to the payments page
    exit();
} else {
    $_SESSION['error_message'] = "Invalid request.";
    header("Location: payment_page.php");
    exit();
}
?>
