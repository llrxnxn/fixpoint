<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'technician') {
    $_SESSION['error_message'] = "Access Denied!";
    header("Location: ../users/login.php");
    exit();
}

$request_id = $_GET['request_id'] ?? null;

if (!$request_id) {
    exit("Invalid request.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Job Completion Image</title>
    <link rel="stylesheet" href="../style/upload_image.css">
</head>
<body>
    <div class="upload-container">
        <h2>Upload Job Completion Image</h2>
        <form action="process_upload.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="request_id" value="<?php echo htmlspecialchars($request_id); ?>">
            <label for="job_image">Upload Image:</label>
            <input type="file" name="job_image" accept="image/*" class="form-control" required>
            <button type="submit" class="btn-upload">Upload</button>
        </form>
    </div>
</body>
</html>

