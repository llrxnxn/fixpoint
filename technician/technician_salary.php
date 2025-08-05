<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'technician') {
    $_SESSION['error_message'] = "Access Denied! You must be an technician to access this page.";
    header("Location: ../users/login.php"); // Redirect to login if not admin
    exit();
}

// ✅ Get logged-in user details
$user_id = $_SESSION['user_id'];
$sql = "SELECT u.role, u.name, t.technician_id 
        FROM users u 
        LEFT JOIN technicians t ON u.user_id = t.user_id 
        WHERE u.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($role, $name, $technician_id);
$stmt->fetch();
$stmt->close();

// ✅ Fetch all technicians for navigation
$technicians = [];
$sql = "SELECT technician_id, name FROM technicians";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $technicians[] = $row;
}

// ✅ Determine selected technician (default to logged-in technician)
$selected_technician_id = $_GET['technician_id'] ?? $technician_id;

// ✅ Fetch Technician Salary
$sql = "SELECT total_jobs, salary_amount, commission_amount, total_earnings, salary_date 
        FROM technician_salaries 
        WHERE technician_id = ? 
        ORDER BY salary_date DESC LIMIT 7"; // Show last 7 days
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $selected_technician_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician Salary</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../style/tech_salary.css">

</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">Salary Details for <?= htmlspecialchars($name) ?></h2>

    <!-- ✅ Technician Navigation Dropdown -->
    <form method="GET" class="mb-3 text-center">
        <label for="technician_id" class="form-label">View Technician:</label>
        <select name="technician_id" id="technician_id" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
            <?php foreach ($technicians as $tech): ?>
                <option value="<?= $tech['technician_id'] ?>" <?= $selected_technician_id == $tech['technician_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($tech['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Completed Jobs</th>
                    <th>Base Salary</th>
                    <th>Commission</th>
                    <th>Total Earnings</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['salary_date']) ?></td>
                        <td><?= $row['total_jobs'] ?></td>
                        <td>₱<?= number_format($row['salary_amount'], 2) ?></td>
                        <td>₱<?= number_format($row['commission_amount'], 2) ?></td>
                        <td><strong>₱<?= number_format($row['total_earnings'], 2) ?></strong></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center text-danger">No salary records found.</p>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="technician_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
