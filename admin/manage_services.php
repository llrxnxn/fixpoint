<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Access Denied! You must be an admin to access this page.";
    header("Location: ../users/login.php");
    exit();
}
// Securely fetch user details
$username = htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');
// Handle service addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {
    $service_name = htmlspecialchars($_POST['service_name'], ENT_QUOTES, 'UTF-8');
    $service_description = htmlspecialchars($_POST['service_description'], ENT_QUOTES, 'UTF-8');
    
    if (!empty($service_name) && !empty($service_description)) {
        $stmt = $conn->prepare("INSERT INTO services (appliances, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $service_name, $service_description);
        $stmt->execute();
        $stmt->close();
        $_SESSION['success_message'] = "Service added successfully!";
    } else {
        $_SESSION['error_message'] = "Invalid input. Please enter valid service details.";
    }
}

// Handle service deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM services WHERE services_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['success_message'] = "Service deleted successfully!";
    header("Location: manage_services.php");
    exit();
}

// Fetch existing services
$services = $conn->query("SELECT * FROM services");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services</title>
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
    </style>
</head>
<body>
<header class="admin-header">
    <div class="logo">
        <h2>Admin Panel</h2>
    </div>
    <ul class="nav">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php echo $username; ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item text-danger" href="delete_account.php">Delete Account</a></li>
                <li><a class="dropdown-item text-danger" href="../users/logout.php">Logout</a></li>
            </ul>
        </li>
    </ul>
</header>
<div class="container mt-4">
    <h2>Manage Services</h2>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"> <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?> </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"> <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?> </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="mb-3">
            <label for="service_name" class="form-label">Service Name</label>
            <input type="text" class="form-control" name="service_name" required>
        </div>
        <div class="mb-3">
            <label for="service_description" class="form-label">Service Description</label>
            <textarea class="form-control" name="service_description" required></textarea>
        </div>
        <button type="submit" name="add_service" class="btn btn-primary">Add Service</button>
    </form>
    
    <h3 class="mt-4">Existing Services</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $services->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['services_id']; ?></td>
                    <td><?php echo $row['appliances']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td>
                        <a href="manage_services.php?delete_id=<?php echo $row['services_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this service?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>