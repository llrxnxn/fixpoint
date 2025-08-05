<?php
session_start();
include("../includes/config.php");

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $loc = trim($_POST['location']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $role = 'user'; 
    $status = 'activated';
    $img_url = NULL;

    if (!empty($_FILES['img_path']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = basename($_FILES["img_path"]["name"]);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $unique_name = uniqid() . "_" . $file_name;
        $target_file = $target_dir . $unique_name;

        $allowed_types = array("jpg", "jpeg", "png", "gif");

        if (in_array($file_ext, $allowed_types)) {
            if (move_uploaded_file($_FILES["img_path"]["tmp_name"], $target_file)) {
                $img_url = $target_file;
            } else {
                $_SESSION['message'] = "Error uploading image.";
                header("Location: register.php");
                exit;
            }
        } else {
            $_SESSION['message'] = "Invalid image format. Only JPG, JPEG, PNG & GIF allowed.";
            header("Location: register.php");
            exit;
        }
    }

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['message'] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $_SESSION['message'] = "Passwords do not match.";
    } else {
        $check_email = "SELECT email FROM users WHERE email = ?";
        $stmt = $conn->prepare($check_email);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $_SESSION['message'] = "Email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, contact, location, email, password_hash, img_path, role, created_at, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssss", $name, $contact, $loc, $email, $hashed_password, $img_url, $role, $status);

            if ($stmt->execute()) {
                $_SESSION['message'] = "Registration successful! Please login.";
                
                echo "<script>alert('Registration successful! Please login.'); window.location.href = 'login.php';</script>";
                exit();
            } else {
                $_SESSION['message'] = "Error registering account.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../style/create.css">
</head>
<body>
    <div class="register-container">
        <h2>Sign Up</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            <input type="text" name="contact" class="form-control" placeholder="Contact Number" required>
            <input type="text" name="location" class="form-control" placeholder="Location" required>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>

            <label for="img_path">Upload Profile Picture:</label>
            <input type="file" name="img_path" class="form-control" accept="image/*">

            <?php if (isset($_SESSION['message'])): ?>
                <div class="error-message">
                    <?php 
                        echo $_SESSION['message']; 
                        unset($_SESSION['message']); 
                    ?>
                </div>
            <?php endif; ?>

            <button type="submit" name="submit" class="btn btn-primary">Register</button>
        </form>
        <div class="text-center mt-3">
            <a href="login.php">Already have an account? Login</a>
        </div>
    </div>
</body>
</html>
