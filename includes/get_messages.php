<?php
session_start();
include("config.php");

if (!isset($_GET['request_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Request ID is required']);
    exit;
}

$request_id = $_GET['request_id'];

// Get all messages for this request, regardless of sender/receiver
$query = "SELECT * FROM messages 
          WHERE request_id = ? 
          ORDER BY sent_at ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $request_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        'message_id' => $row['message_id'],
        'sender_id' => $row['sender_id'],
        'receiver_id' => $row['receiver_id'],
        'message' => $row['message'],
        'sent_at' => $row['sent_at']
    ];
}

echo json_encode(['status' => 'success', 'messages' => $messages]);
?>