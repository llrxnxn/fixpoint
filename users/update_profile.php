<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error_message'] = "Access Denied! You must be an customer to access this page.";
    header("Location: login.php"); // Redirect to login if not admin
    exit();
}
$user_id = $_SESSION['user_id'];

// Fetch user data
$query = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found!";
    exit();
}

// Handle profile update
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $contact_number = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    // Handle profile image upload
    if (!empty($_FILES['img_url']['name'])) {
        $img_name = $_FILES['img_url']['name'];
        $img_tmp = $_FILES['img_url']['tmp_name'];
        $img_folder = "uploads/" . $img_name;
        move_uploaded_file($img_tmp, $img_folder);
    } else {
        $img_folder = $user['img_path']; // Retain old image if none is uploaded
    }

    // Update user info in database
    $update_query = "UPDATE users SET name=?, email=?, contact=?, location=?, img_path=? WHERE user_id=?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("sssssi", $name, $email, $contact_number, $location, $img_folder, $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='profile.php';</script>";
        exit();
    } else {
        echo "Failed to update profile.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="../style/profile.css">
    <style>
        /* Apply the same styles as profile.css */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #ff9a9e, #fad0c4);
            color: #333;
        }

        .profile-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
            width: 100%;
            margin: 30px auto;
        }

        h2 {
            color: #ff758c;
        }

        .form-label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            color: #333;
        }

        input[type="text"], input[type="email"], input[type="file"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 2px solid #ff7eb3;
            border-radius: 5px;
            outline: none;
        }

        input[type="text"]:focus, input[type="email"]:focus {
            border-color: #ff5277;
        }

        .profile-image {
            display: block;
            margin: 10px auto;
            border-radius: 50%;
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 4px solid #ff758c;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            margin: 10px 5px;
            background: #ff7eb3;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease-in-out;
            border: none;
            cursor: pointer;
        }

        .button:hover {
            background: #ff5277;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>Update Profile</h2>
    <form method="POST" enctype="multipart/form-data">
        <label class="form-label">Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

        <label class="form-label">Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label class="form-label">Contact Number:</label>
        <input type="text" name="contact_number" value="<?php echo htmlspecialchars($user['contact']); ?>" required>

        <label class="form-label">Location:</label>
        <input type="text" name="location" value="<?php echo htmlspecialchars($user['location']); ?>" required>

        <label class="form-label">Profile Image:</label>
        <input type="file" name="img_url">
        <?php if (!empty($user['img_path'])): ?>
            <img src="<?php echo htmlspecialchars($user['img_path']); ?>" alt="Profile Image" class="profile-image">
        <?php endif; ?>

        <button type="submit" name="update" class="button">Update Profile</button>
        <a href="profile.php" class="button">Cancel</a>
    </form>
</div>

</body>
</html>
