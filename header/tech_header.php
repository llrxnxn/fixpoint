<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: ../users/login.php");
    exit();
}
$username = $_SESSION['name']; // Get logged-in username
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician Dashboard</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery for dropdown -->
    <style>
        /* ✅ General Styles */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
}

/* ✅ Header */
.tech-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background: linear-gradient(to right, #004aad, #1c7ed6); /* 🔵 Blue Gradient */
    color: white;
}

/* ✅ Logo */
.tech-header .logo h2 {
    margin: 0;
    font-size: 22px;
    font-weight: bold;
}

/* ✅ User Menu */
.user-menu {
    position: relative;
}

.user-btn {
    background: none;
    border: none;
    color: white;
    font-size: 16px;
    cursor: pointer;
    padding: 10px 15px;
    font-weight: bold;
}

.user-btn:hover {
    opacity: 0.8;
}

/* ✅ Dropdown */
.dropdown {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    border-radius: 5px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    min-width: 150px;
    overflow: hidden;
}

.dropdown a {
    display: block;
    padding: 10px;
    color: #333;
    text-decoration: none;
    font-size: 14px;
    transition: background 0.3s;
}

.dropdown a:hover {
    background: #f5f5f5;
}

    </style>
</head>
<body>

<header class="tech-header">
    <div class="logo">
    <h2 class="navbar-brand" href="../tehcnician/technician_dashboard.php">Technician Panel</h2>
    </div>
    <div class="user-menu">
        <button class="user-btn"><?php echo htmlspecialchars($username); ?> ▼</button>
        <div class="dropdown">
            <a href="technician_salary.php">View Salary</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</header>

<script>
$(document).ready(function() {
    $(".user-btn").click(function() {
        $(".dropdown").toggle();
    });

    $(document).click(function(event) {
        if (!$(event.target).closest(".user-menu").length) {
            $(".dropdown").hide();
        }
    });
});
</script>

</body>
</html>
