<?php
session_start();
include("../includes/config.php");


// ✅ Ensure the request is a POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ✅ Validate input
    if (!isset($_POST["request_id"], $_POST["schedule"])) {
        die("Missing required parameters.");
    }

    $request_id = $_POST["request_id"];
    $schedule = $_POST["schedule"];

    // ✅ Check if request_id is a valid number
    if (!is_numeric($request_id) || intval($request_id) <= 0) {
        die("Invalid request ID.");
    }
    
    $request_id = intval($request_id); // Convert to integer

    // ✅ Validate the schedule (Optional: Ensure it's a valid date/time format)
    if (strtotime($schedule) === false) {
        die("Invalid schedule format.");
    }

    // ✅ Update the schedule in the database
    $sql = "UPDATE service_requests SET schedule = ? WHERE request_id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("si", $schedule, $request_id);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: technician_dashboard.php?success=1");
            exit();
        } else {
            die("Error updating schedule.");
        }
    } else {
        die("Database error.");
    }
} else {
    die("Invalid request method.");
}
?>
