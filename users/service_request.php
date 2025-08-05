<?php
session_start(); 
include '../header/header.php';
include("../includes/config.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error_message'] = "Access Denied! You must be an customer to access this page.";
    header("Location: login.php"); // Redirect to login if not admin
    exit();
}

$user_id = $_SESSION['user_id']; // Logged-in user's ID

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appliance = trim($_POST['appliances']); 
    $service_type = $_POST['service_type'];
    $appliance_size = $_POST['appliance_size'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $contact_number = $_POST['contact_number'];

    // Fetch `services_id`
    $query = "SELECT services_id FROM services WHERE appliances = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $appliance);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row) {
        $services_id = $row['services_id'];

        // Calculate pricing
        $price_list = [
            'Small' => ['Clean' => 500, 'Repair' => 1000, 'Install' => 1200],
            'Medium' => ['Clean' => 800, 'Repair' => 1500, 'Install' => 1800],
            'Large' => ['Clean' => 1200, 'Repair' => 2000, 'Install' => 2500]
        ];
        $price = $price_list[$appliance_size][$service_type] ?? 500;

        // Handle file upload
        $img_url = "default.png";
        if (!empty($_FILES['img_url']['name'])) {
            $target_dir = "uploads/";
            $img_url = $target_dir . basename($_FILES["img_url"]["name"]);
            move_uploaded_file($_FILES["img_url"]["tmp_name"], $img_url);
        }

        // Insert into `service_requests`
        $insert_query = "INSERT INTO service_requests (user_id, services_id, appliances, appliance_size, service_type, description, location, contact_number, price, img_url) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("iisssssdss", $user_id, $services_id, $appliance, $appliance_size, $service_type, $description, $location, $contact_number, $price, $img_url);

        if ($stmt->execute()) {
            $request_id = $stmt->insert_id; // Get the inserted request ID

            // Insert pending payment
            $payment_query = "INSERT INTO payments (request_id, user_id, amount, payment_status) VALUES (?, ?, ?, 'Pending')";
            $stmt_payment = $conn->prepare($payment_query);
            $stmt_payment->bind_param("iid", $request_id, $user_id, $price);
            $stmt_payment->execute();
            $stmt_payment->close();

            echo "<script>alert('Service request submitted successfully! Total price: ₱$price. Please proceed to payment.'); window.location.href='payment.php';</script>";
        } else {
            echo "<script>alert('Error submitting request.');</script>";
        }
    } else {
        echo "<script>alert('Selected appliance not found in services table!');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Request</title>
    <link rel="stylesheet" href="../style/req.css">
</head>
<body class="bg-light">

<div class="container">
    <h3 class="text-center mb-4">Request a Service</h3>
    <form method="post" enctype="multipart/form-data">
        
        <div class="mb-3">
            <label for="appliances" class="form-label">Select Appliance</label>
            <select name="appliances" id="appliances" class="form-control" required>
                <option value="Aircon">Aircon</option>
                <option value="Refrigerator">Refrigerator</option>
                <option value="Washing Machine">Washing Machine</option>
                <option value="Oven">Oven</option>
                <option value="Dishwasher">Dishwasher</option>
                <option value="Microwave">Microwave</option>
                <option value="Television">Television</option>
                <option value="Electric Fan">Electric Fan</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="service_type" class="form-label">Service Type</label>
            <select name="service_type" id="service_type" class="form-control" required>
                <option value="Repair">Repair</option>
                <option value="Clean">Clean</option>
                <option value="Install">Install</option>
            </select>
        </div>

        <div class="mb-3">
    <label for="appliance_size" class="form-label">Select Appliance Size</label>
    <select name="appliance_size" id="appliance_size" class="form-control" required>
        <option value="Small">Small</option>
        <option value="Medium">Medium</option>
        <option value="Large">Large</option>
    </select>
</div>

        <div class="mb-3">
            <label for="description" class="form-label">Issue Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Your Location</label>
            <input type="text" name="location" id="location" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="contact_number" class="form-label">Contact Number</label>
            <input type="text" name="contact_number" id="contact_number" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="img_url" class="form-label">Upload Image (Optional)</label>
            <input type="file" name="img_url" id="img_url" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">Submit Request</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>