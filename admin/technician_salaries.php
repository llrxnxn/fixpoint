<?php
session_start();
include("../header/adminheader.php");
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Access Denied! You must be an admin to access this page.";
    header("Location: ../users/login.php"); // Redirect to login if not admin
    exit();
}

$total_earnings = 0; // Initialize total earnings

// ✅ Ensure salary records are updated daily
$conn->query("UPDATE technician_salaries SET salary_date = CURDATE() WHERE salary_date != CURDATE()");

// ✅ Handle salary input and payment status update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_payment"])) {
    $technician_id = $_POST["technician_id"];
    $new_status = $_POST["new_status"];
    $base_salary = $_POST["base_salary"];

    if (!empty($technician_id) && !empty($new_status) && is_numeric($base_salary)) {
        $conn->begin_transaction();
        try {
            // Fetch existing commission amount
            $stmt = $conn->prepare("SELECT commission_amount FROM technician_salaries WHERE technician_id = ? AND salary_date = CURDATE()");
            $stmt->bind_param("i", $technician_id);
            $stmt->execute();
            $stmt->bind_result($commission_amount);
            $stmt->fetch();
            $stmt->close();

            $total_earnings = $base_salary + ($commission_amount ?? 0);

            // Update payment status, salary, and earnings
            $stmt = $conn->prepare("UPDATE technician_salaries SET payment_status = ?, salary_amount = ?, total_earnings = ? WHERE technician_id = ? AND salary_date = CURDATE()");
            $stmt->bind_param("sddi", $new_status, $base_salary, $total_earnings, $technician_id);
            $stmt->execute();
            $stmt->close();
            
            $conn->commit();
            $_SESSION['success_message'] = "Payment status updated successfully!";
            header("Location: technician_salaries.php");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['error_message'] = "Error updating payment status: " . $e->getMessage();
        }
    }
}

// Fetch today's technician salaries
$today_result = $conn->query("SELECT t.name AS technician_name, s.* FROM technician_salaries s JOIN technicians t ON s.technician_id = t.technician_id WHERE s.salary_date = CURDATE()");
$today_technicians = $today_result->fetch_all(MYSQLI_ASSOC);

// Fetch yesterday's technician salaries
$yesterday_result = $conn->query("SELECT t.name AS technician_name, s.* FROM technician_salaries s JOIN technicians t ON s.technician_id = t.technician_id WHERE s.salary_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
$yesterday_technicians = $yesterday_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician Salaries</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Technician Salaries</h2>
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"> <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?> </div>
    <?php endif; ?>
    
    <!-- Today's Earnings -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Today's Earnings (<?= date('F d, Y') ?>)</h4>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered text-center mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Technician</th>
                        <th>Completed Jobs</th>
                        <th>Base Salary</th>
                        <th>Commission (30%)</th>
                        <th>Total Earnings</th>
                        <th>Payment Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($today_technicians) > 0): ?>
                        <?php foreach ($today_technicians as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['technician_name']) ?></td>
                                <td><?= $row['total_jobs'] ?></td>
                                <td>
                                    <form method="POST" class="d-flex">
                                        <input type="hidden" name="technician_id" value="<?= $row['technician_id'] ?>">
                                        <input type="hidden" name="new_status" value="Paid">
                                        <input type="number" name="base_salary" class="form-control" step="0.01" min="0" value="<?= $row['salary_amount'] ?>" required>
                                </td>
                                <td>₱<?= number_format($row['commission_amount'], 2) ?></td>
                                <td><strong>₱<?= number_format($row['total_earnings'], 2) ?></strong></td>
                                <td><span class="<?= $row['payment_status'] == 'Paid' ? 'text-success' : 'text-danger' ?>">
                                    <?= $row['payment_status'] ?></span></td>
                                <td>
                                        <button type="submit" name="update_payment" class="btn btn-primary">Save & Mark as Paid</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">No salary records for today yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Yesterday's Earnings -->
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h4 class="mb-0">Yesterday's Earnings (<?= date('F d, Y', strtotime('-1 day')) ?>)</h4>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered text-center mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Technician</th>
                        <th>Completed Jobs</th>
                        <th>Base Salary</th>
                        <th>Commission (30%)</th>
                        <th>Total Earnings</th>
                        <th>Payment Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($yesterday_technicians) > 0): ?>
                        <?php foreach ($yesterday_technicians as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['technician_name']) ?></td>
                                <td><?= $row['total_jobs'] ?></td>
                                <td>₱<?= number_format($row['salary_amount'], 2) ?></td>
                                <td>₱<?= number_format($row['commission_amount'], 2) ?></td>
                                <td><strong>₱<?= number_format($row['total_earnings'], 2) ?></strong></td>
                                <td><span class="<?= $row['payment_status'] == 'Paid' ? 'text-success' : 'text-danger' ?>">
                                    <?= $row['payment_status'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No salary records for yesterday.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
