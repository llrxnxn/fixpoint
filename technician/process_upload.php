<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'technician') {
    $_SESSION['error_message'] = "Access Denied!";
    header("Location: ../users/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $request_id = $_POST["request_id"];

    if (!empty($_FILES["job_image"]["name"])) {
        $target_dir = "uploads/";
        $file_name = basename($_FILES["job_image"]["name"]);
        $file_path = $target_dir . $file_name;

        // ✅ Move uploaded file to server
        if (move_uploaded_file($_FILES["job_image"]["tmp_name"], $file_path)) {
            // ✅ Update DB with image path
            $sql = "UPDATE job_completion SET image_path = ? WHERE request_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $file_path, $request_id);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Image uploaded successfully!";
                header("Location: technician_dashboard.php");
                exit();
            } else {
                echo "Error updating database.";
            }
            $stmt->close();
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "No file selected.";
    }
} else {
    echo "Invalid request.";
}
?>
