<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: ../users/login.php");
    exit();
}

// Securely fetch user details
$username = htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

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

        /* ✅ Profile Image */
        .profile-img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body>

<header class="admin-header">
    <div class="logo">
    <a class="navbar-brand" href="../admin/dashboard.php"><h2>Admin Panel</h2>
    </div>
    <ul class="nav">
        <li class="nav-item dropdown">
            <!-- ✅ Ensure `data-bs-toggle="dropdown"` is included -->
            <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php echo $username; ?>
            </a>

            <!-- ✅ Ensure `dropdown-menu` has the correct Bootstrap classes -->
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="../users/profile.php">View Profile</a></li>
                <li><a class="dropdown-item" href="../users/feedback.php">Payment History</a></li>
                <li><a class="dropdown-item text-danger" href="../users/logout.php">Logout</a></li>
            </ul>
        </li>
    </ul>
</header>

<!-- ✅ Bootstrap Bundle (Includes Popper.js for dropdowns) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
