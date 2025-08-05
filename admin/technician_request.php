<?php
session_start();
include("../includes/config.php");
include '../header/adminheader.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ✅ Initialize message variable
$success_message = "";

// ✅ Fetch all unassigned service requests
$sql = "SELECT sr.request_id, sr.appliances, sr.service_type, sr.description, sr.location, sr.schedule
        FROM service_requests sr
        LEFT JOIN service_assignments sa ON sr.request_id = sa.request_id
        WHERE sa.request_id IS NULL OR sr.schedule IS NULL OR sr.schedule = ''";
$requests = $conn->query($sql);

// ✅ Fetch all available technicians (Moved outside the loop)
$technicians = $conn->query("SELECT technician_id, name FROM technicians WHERE status = 'Available'");

// ✅ Handle technician assignment and scheduling
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['assign'])) {
    $request_id = $_POST['request_id'];
    $technician_id = $_POST['technician_id'];
    $schedule = $_POST['schedule'];

    if (!empty($request_id) && !empty($technician_id) && !empty($schedule)) {
        $current_time = date('Y-m-d H:i:s');
        if ($schedule < $current_time) {
            $success_message = "Schedule must be a future date and time.";
        } else {
            // ✅ Check if the request is already assigned
            $stmt = $conn->prepare("SELECT technician_id FROM service_assignments WHERE request_id = ?");
            $stmt->bind_param("i", $request_id);
            $stmt->execute();
            $stmt->store_result();

            // ✅ Update the schedule in the service_requests table regardless
            $update_stmt = $conn->prepare("UPDATE service_requests SET schedule = ? WHERE request_id = ?");
            $update_stmt->bind_param("si", $schedule, $request_id);
            $update_stmt->execute();
            $update_stmt->close();

            if ($stmt->num_rows == 0) {
                $stmt->close();

                // ✅ Assign the technician
                $stmt = $conn->prepare("INSERT INTO service_assignments (request_id, technician_id, status) VALUES (?, ?, 'Pending')");
                $stmt->bind_param("ii", $request_id, $technician_id);

                if ($stmt->execute()) {
                    $success_message = "Technician successfully assigned and service scheduled!";
                    echo "<script>window.location.reload();</script>";
                } else {
                    $success_message = "Error assigning technician.";
                }
                $stmt->close();
            } else {
                $success_message = "Schedule updated successfully! (Request already had a technician assigned)";
            }
        }
    } else {
        $success_message = "Please select a technician and provide a schedule.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Technicians</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .table th, .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-light">
<div class="container">
    <h3 class="text-center">Assign Technicians and Schedule Services</h3>
    <p class="text-center text-muted">Assign available technicians and schedule pending service requests.</p>

    <!-- ✅ Display success message -->
    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success text-center">
            <?= htmlspecialchars($success_message) ?>
        </div>
    <?php endif; ?>

    <?php if ($requests->num_rows > 0): ?>
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Request ID</th>
                    <th>Appliance</th>
                    <th>Service Type</th>
                    <th>Description</th>
                    <th>Location</th>
                    <th>Schedule & Assign</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $requests->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center"><strong>#<?= $row['request_id'] ?></strong></td>
                        <td><?= htmlspecialchars($row['appliances']) ?></td>
                        <td><?= htmlspecialchars($row['service_type']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td>
                            <form method="post" class="row g-2">
                                <input type="hidden" name="request_id" value="<?= $row['request_id'] ?>">
                                <div class="col-12">
                                    <label class="form-label small">Schedule Date & Time:</label>
                                    <input 
                                        type="datetime-local" 
                                        name="schedule" 
                                        class="form-control" 
                                        value="<?= htmlspecialchars($row['schedule']) ?>" 
                                        min="<?= date('Y-m-d\TH:i') ?>" 
                                        required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small">Select Technician:</label>
                                    <select name="technician_id" class="form-select" required>
                                        <option value="">Choose a technician</option>
                                        <?php 
                                        $technicians->data_seek(0); // ✅ Reset pointer before looping
                                        while ($tech = $technicians->fetch_assoc()): ?>
                                            <option value="<?= $tech['technician_id'] ?>"><?= htmlspecialchars($tech['name']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="submit" name="assign" class="btn btn-primary btn-sm w-100">Assign & Schedule</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i> No unassigned service requests available.
        </div>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
