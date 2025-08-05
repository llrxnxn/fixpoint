<?php
session_start(); // ✅ Ensure session starts
include("../includes/config.php");
include ("../header/adminheader.php");


if (!isset($_SESSION['name'])) {
    header("Location: ../users/login.php");
    exit();
}

// Securely fetch user details
$username = htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');

// ✅ Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Access Denied! You must be an admin to access this page.";
    header("Location: ../users/login.php"); // Redirect to login if not admin
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appliance Repair Admin Dashboard</title>
    
    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ✅ General Styles */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* ✅ Admin Header */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: #2c3e50;
            color: white;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        /* Added styles for the admin navigation */
        .admin-nav {
            display: flex;
            gap: 15px;
        }

        .admin-nav .nav-link {
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
            text-decoration: none;
        }

        .admin-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* ✅ Profile Image */
        .profile-img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style/admin_dash.css">
    
</head>
<body>
<header class="admin-header">
    <div class="logo">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
    </div>
    
    <!-- Added navigation links that mirror dashboard options -->
    <div class="admin-nav">
        <a href="manage_user.php" class="nav-link text-white">Customers</a>
        <a href="user_requests.php" class="nav-link text-white position-relative">
            Requests
            <?php
            // Count pending service requests
            $pending_query = "SELECT COUNT(*) as pending_count FROM service_requests WHERE status = 'pending'";
            $pending_result = mysqli_query($conn, $pending_query);
            $pending_row = mysqli_fetch_assoc($pending_result);
            $pending_count = $pending_row['pending_count'];
            
            // Display notification badge if there are pending requests
            if ($pending_count > 0) {
                echo '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">' 
                    . $pending_count . 
                    '<span class="visually-hidden">pending requests</span></span>';
            }
            ?>
        </a>
        <a href="manage_feedback.php" class="nav-link text-white">Feedback</a>
        <a href="technician_request.php" class="nav-link text-white">Technicians</a>
        <a href="income_reports.php" class="nav-link text-white">Reports</a>
        <a href="technician_salaries.php" class="nav-link text-white">Salaries</a>
    </div>
    
    <ul class="nav">
        <li class="nav-item dropdown">
            <!-- ✅ Ensure `data-bs-toggle="dropdown"` is included -->
            <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php echo $username; ?>
            </a>

            <!-- ✅ Ensure `dropdown-menu` has the correct Bootstrap classes -->
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item text-danger" href="delete_account.php">Delete Account</a></li>
                <li><a class="dropdown-item text-danger" href="../users/logout.php">Logout</a></li>
            </ul>
        </li>
    </ul>
</header>

<div class="container mt-4">
    <h1 class="text-center">Appliance Repair Admin Dashboard</h1>
    <p class="text-center">Manage repair requests, customers, technicians, and reports efficiently.</p>

    <div class="row g-3">
        <div class="col-md-4">
            <a href="manage_user.php" class="text-decoration-none">
                <div class="card bg-primary text-white">
                    <div class="card-header">Customers</div>
                    <div class="card-body">
                        <p class="card-text">You can Deactivate and Delete account of the Customers</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="user_requests.php" class="text-decoration-none">
                <div class="card bg-success text-white">
                    <div class="card-header">User Service Requests</div>
                    <div class="card-body">
                        <p class="card-text">You can view schedules, check status, and review paid services.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="manage_feedback.php" class="text-decoration-none">
                <div class="card bg-info text-white">
                    <div class="card-header">Feedback</div>
                    <div class="card-body">
                        <p class="card-text">You can View and Delete customer feedback</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="technician_request.php" class="text-decoration-none">
                <div class="card bg-warning text-white">
                    <div class="card-header">Technicians</div>
                    <div class="card-body">
                        <p class="card-text">Assign Technicians and Schedule Services</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="income_reports.php" class="text-decoration-none">
                <div class="card bg-secondary text-white">
                    <div class="card-header">Reports</div>
                    <div class="card-body">
                        <p class="card-text">Generate and analyze system reports</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="technician_salaries.php" class="text-decoration-none">
                <div class="card bg-danger text-white">
                    <div class="card-header">Technician Salaries</div>
                    <div class="card-body">
                        <p class="card-text">View and process technician payments</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Bootstrap JavaScript (Ensures dropdowns work) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
