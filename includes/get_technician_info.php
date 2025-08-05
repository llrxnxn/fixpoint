<?php
session_start();
include("config.php");

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

if (!isset($_GET['technician_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Technician ID not provided']);
    exit();
}

$technician_id = $_GET['technician_id'];

// Get technician information
$query = "SELECT technician_id, name, email, phone FROM technicians WHERE technician_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $technician_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Technician not found']);
    exit();
}

$technician = $result->fetch_assoc();
echo json_encode(['status' => 'success', 'technician' => $technician]);
?>