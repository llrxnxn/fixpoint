<?php
session_start();
include("../includes/config.php");
include ("../header/adminheader.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Access Denied! You must be an admin to access this page.";
    header("Location: ../users/login.php");
    exit();
}

// Fetch total revenue (Ensure correct column name in payments table)
$queryRevenue = "SELECT SUM(amount) AS total_revenue FROM payments WHERE payment_status = 'Completed'";
$resultRevenue = $conn->query($queryRevenue);
$totalRevenue = $resultRevenue->fetch_assoc()['total_revenue'] ?? 0;

// Fetch total technician salaries paid (Fix reference to total_earnings)
$querySalaries = "SELECT SUM(total_earnings) AS total_salaries FROM technician_salaries";
$resultSalaries = $conn->query($querySalaries);
$totalSalaries = $resultSalaries->fetch_assoc()['total_salaries'] ?? 0;

// Calculate net income
$netIncome = $totalRevenue - $totalSalaries;

// Fetch monthly revenue data for chart
$queryChart = "SELECT DATE_FORMAT(payment_date, '%Y-%m') AS month, SUM(amount) AS total_revenue
               FROM payments WHERE payment_status = 'Completed'
               GROUP BY month ORDER BY month DESC";
$resultChart = $conn->query($queryChart);

$months = [];
$revenues = [];
while ($row = $resultChart->fetch_assoc()) {
    $months[] = $row['month'];
    $revenues[] = $row['total_revenue'];
}

// Fetch most requested appliances for services
$queryAppliances = "SELECT appliances, COUNT(*) AS request_count
                    FROM service_requests 
                    GROUP BY appliances
                    ORDER BY request_count DESC 
                    LIMIT 5";  // Get top 5 most requested appliances

$resultAppliances = $conn->query($queryAppliances);
$applianceData = [];
while ($row = $resultAppliances->fetch_assoc()) {
    $applianceData[] = $row;
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Income Report</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Income Report</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 shadow">
                <h4>Total Revenue</h4>
                <p>₱<?= number_format($totalRevenue, 2) ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow">
                <h4>Total Technician Salaries Paid</h4>
                <p>₱<?= number_format($totalSalaries, 2) ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow">
                <h4>Net Income</h4>
                <p>₱<?= number_format($netIncome, 2) ?></p>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <canvas id="incomeChart"></canvas>
    </div>

    <div class="mt-5">
        <h3 class="text-center">Most Requested Appliances for Services</h3>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Appliance Type</th>
                    <th>Number of Requests</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applianceData as $appliance): ?>
                <tr>
                    <td><?= htmlspecialchars($appliance['appliances']) ?></td>
                    <td><?= $appliance['request_count'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    const ctx = document.getElementById('incomeChart').getContext('2d');
    const chartData = {
        labels: <?= json_encode(array_reverse($months)) ?>,
        datasets: [{
            label: 'Monthly Revenue (₱)',
            data: <?= json_encode(array_reverse($revenues)) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2
        }]
    };
    new Chart(ctx, { type: 'line', data: chartData });
</script>
</body>
</html>