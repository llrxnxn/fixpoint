<?php
session_start();
include("../includes/config.php"); // Ensure config.php contains $conn
$error_message = '';

// ✅ Check if an error message exists
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']); // Remove message after displaying
}

// ✅ Form Submission Check
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = 'Fill up the form first.';
        header("Location: login.php");
        exit();
    }

    if (!$conn) {
        die("Database connection error: " . mysqli_connect_error());
    }

    // ✅ Secure Query
    $sql = "SELECT user_id, name, role, password_hash, img_path, status FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // ✅ Check if Account is Deactivated
        if ($row['status'] === 'deactivated') {
            $_SESSION['error_message'] = "Your account has been deactivated. Please contact support.";
            header("Location: login.php");
            exit();
        }

        // ✅ Verify Password
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = strtolower(trim($row['role']));
            $_SESSION['img_path'] = $row['img_path'] ?? "default.png";

            // ✅ Debugging: Log role
            error_log("User Role: " . $_SESSION['role']);

            // ✅ Redirect Based on Role
            switch ($_SESSION['role']) {
                case 'admin':
                    header("Location: ../admin/dashboard.php");
                    break;
                case 'technician':
                    header("Location: ../technician/technician_dashboard.php");
                    break;
                default:
                    header("Location: home.php");
                    break;
            }
            exit();
        } else {
            $_SESSION['error_message'] = "Invalid password.";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['error_message'] = "Email not found.";
        header("Location: login.php");
        exit();
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../style/login.css">

</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if (!empty($_SESSION['message'])): ?>
            <div class="error-message"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" name="submit" class="btn btn-primary">Login</button>
            <a class="text-center mt-3">Don't have an account yet? Sign Up!</a>
            <button type="button" class="btn btn-secondary" onclick="window.location.href='create.php'">Sign Up</button>
        </form> 
    </div>


</body>
</html>
