<?php
session_start();
include("../includes/config.php");

if (!isset($_GET['technician_id']) || !isset($_GET['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Technician ID or User ID is missing.']);
    exit();
}

$technician_id = $_GET['technician_id'];
$user_id = $_GET['user_id'];

// Fetch the request_id for the selected technician and customer
$stmt = $conn->prepare("
    SELECT request_id 
    FROM service_assignments 
    WHERE technician_id = ? AND request_id IN (SELECT request_id FROM service_requests WHERE user_id = ?)
");
$stmt->bind_param("ii", $technician_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode(['status' => 'success', 'request_id' => $row['request_id']]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No request found for the selected technician.']);
}
?>