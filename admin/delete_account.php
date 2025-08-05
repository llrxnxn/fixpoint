<?php
session_start();
include("../includes/config.php");// Ensure you have a database connection file

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Access Denied! You must be an admin to access this page.";
    header("Location: ../users/login.php"); // Redirect to login if not admin
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id']; // Assuming you store user ID in the session

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        session_destroy();
        echo "<script>alert('Account deleted successfully.'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error deleting account. Please try again.');</script>";
    }

    $stmt->close();
    $conn->close();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        function confirmDeletion() {
            if (confirm("Are you sure you want to delete this account? This action cannot be undone.")) {
                document.getElementById("deleteForm").submit();
            }
        }
    </script>
</head>
<body>
    <div class="container text-center mt-5">
        <h2>Delete Account</h2>
        <p class="text-danger">This action is irreversible. Are you sure you want to proceed?</p>
        <form id="deleteForm" method="POST">
            <button type="button" class="btn btn-danger" onclick="confirmDeletion()">Delete Account</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
