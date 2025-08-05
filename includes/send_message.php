<?php
session_start();
include("config.php");

// Check if all required parameters are present
if (!isset($_POST['request_id']) || !isset($_POST['sender_id']) || !isset($_POST['receiver_id']) || !isset($_POST['message'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required parameters']);
    exit;
}

$request_id = $_POST['request_id'];
$sender_id = $_POST['sender_id'];
$receiver_id = $_POST['receiver_id'];
$message = $_POST['message'];

// Validate that the sender is either the user or the technician
if (!isset($_SESSION['user_id']) && !isset($_SESSION['technician_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// Insert the message
$query = "INSERT INTO messages (request_id, sender_id, receiver_id, message, sent_at) 
          VALUES (?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($query);
$stmt->bind_param("iiis", $request_id, $sender_id, $receiver_id, $message);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Message sent successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to send message: ' . $conn->error]);
}
?>