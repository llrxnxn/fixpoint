<?php
session_start();
include("config.php");

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

if (!isset($_GET['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User ID not provided']);
    exit();
}

$user_id = $_GET['user_id'];

// Get all technicians assigned to this user's requests
$query = "SELECT t.technician_id, t.name, sa.request_id 
          FROM technicians t
          JOIN service_assignments sa ON t.technician_id = sa.technician_id
          JOIN service_requests sr ON sa.request_id = sr.request_id
          WHERE sr.user_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$technicians = [];
while ($row = $result->fetch_assoc()) {
    $technicians[] = $row;
}

// For debugging
error_log("Technicians for user $user_id: " . json_encode($technicians));

echo json_encode(['status' => 'success', 'technicians' => $technicians]);
?>