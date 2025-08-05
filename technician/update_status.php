<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'technician') {
    $_SESSION['error_message'] = "Access Denied! You must be a technician to access this page.";
    header("Location: ../users/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["request_id"], $_POST["status"])) {
    $request_id = $_POST["request_id"];
    $status = $_POST["status"];

    if (!empty($request_id) && !empty($status)) {
        $conn->begin_transaction();

        try {
            // ✅ Update the status in `service_assignments`
            $sql1 = "UPDATE service_assignments SET status = ? WHERE request_id = ?";
            $stmt1 = $conn->prepare($sql1);
            $stmt1->bind_param("si", $status, $request_id);
            $stmt1->execute();
            $stmt1->close();

            // ✅ Update the status in `service_requests`
            $sql2 = "UPDATE service_requests SET status = ? WHERE request_id = ?";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param("si", $status, $request_id);
            $stmt2->execute();
            $stmt2->close();

            $conn->commit();

            // ✅ Show modal if status is "Completed"
            if ($status === "Completed") {
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        openModal();
                        document.getElementById('modalRequestId').value = '$request_id';
                    });
                </script>";
            }
        } catch (Exception $e) {
            $conn->rollback();
            echo "<script>alert('Error updating status: " . $e->getMessage() . "');</script>";
        }
    }
}

// ✅ Handle completion form submission (update `completion_date` and `img_path`)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["completion_submit"])) {
    $request_id = $_POST["request_id"];
    $completion_date = $_POST["completion_date"];
    $img_path = "";

    // ✅ Handle file upload
    if (!empty($_FILES["img_path"]["name"])) {
        $target_dir = "uploads/";

        // ✅ Ensure the uploads directory exists
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . basename($_FILES["img_path"]["name"]);

        if (move_uploaded_file($_FILES["img_path"]["tmp_name"], $target_file)) {
            $img_path = $target_file;
        } else {
            echo "<script>alert('File upload failed.');</script>";
        }
    }

    if (!empty($request_id) && !empty($completion_date)) {
        $sql = "UPDATE service_assignments SET completion_date = ?, img_path = ? WHERE request_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $completion_date, $img_path, $request_id);

        if ($stmt->execute()) {
            echo "<script>alert('Completion details updated successfully!'); window.location.href = 'technician_dashboard.php';</script>";
        } else {
            echo "<script>alert('Error updating completion details.');</script>";
        }
        $stmt->close();
    }
}
?>

<!-- ✅ Completion Modal -->
<div id="completionModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2>Update Completion Details</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="request_id" id="modalRequestId">
            
            <label><b>Completion Date:</b></label>
            <input type="date" name="completion_date" required>
            <br><br>

            <label><b>Upload Photo:</b></label>
            <input type="file" name="img_path" accept="image/*">
            <br><br>

            <button type="submit" name="completion_submit" class="submit-btn">Submit</button>
            <button type="button" class="close-btn" onclick="closeModal()">Cancel</button>
        </form>
    </div>
</div>

<!-- ✅ CSS Styling -->
<style>
/* ✅ Modal Background */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
    display: flex;
    animation: fadeIn 0.3s ease-in-out;
}

/* ✅ Modal Content */
.modal-content {
    background: linear-gradient(135deg, #ff9a9e, #fad0c4);
    padding: 25px;
    width: 40%;
    border-radius: 12px;
    box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.3);
    text-align: center;
    position: relative;
    animation: slideIn 0.3s ease-in-out;
}

/* ✅ Close Button (×) */
.close-btn {
    position: absolute;
    top: 12px;
    right: 18px;
    font-size: 24px;
    font-weight: bold;
    color: #333;
    cursor: pointer;
    transition: color 0.3s ease;
}

.close-btn:hover {
    color: #ff5252;
}

/* ✅ Input Fields */
input[type="date"],
input[type="file"] {
    width: 90%;
    padding: 10px;
    margin-top: 8px;
    border: 2px solid #ff758c;
    border-radius: 6px;
    outline: none;
    font-size: 16px;
    background: #fff;
    transition: border-color 0.3s ease;
}

input[type="date"]:focus,
input[type="file"]:focus {
    border-color: #ff5252;
}

/* ✅ Submit Button */
.submit-btn {
    background: linear-gradient(135deg, #ff758c, #ff7eb3);
    color: white;
    padding: 12px 18px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.submit-btn:hover {
    background: linear-gradient(135deg, #ff5252, #ff7eb3);
    transform: scale(1.05);
}

/* ✅ Cancel Button */
.cancel-btn {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: white;
    padding: 12px 18px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.cancel-btn:hover {
    background: linear-gradient(135deg, #5a0eaf, #1a5ddf);
    transform: scale(1.05);
}

/* ✅ Animations */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from { transform: translateY(-20px); }
    to { transform: translateY(0); }
}

</style>

<!-- ✅ JavaScript for Modal -->
<script>
function openModal() {
    document.getElementById("completionModal").style.display = "flex";
}

function closeModal() {
    document.getElementById("completionModal").style.display = "none";
}

document.addEventListener("DOMContentLoaded", function() {
    const statusSelect = document.querySelector('select[name="status"]');
    if (statusSelect) {
        statusSelect.addEventListener("change", function() {
            if (this.value === "Completed") {
                openModal();
                document.getElementById("modalRequestId").value = 
                    document.querySelector('input[name="request_id"]').value;
            }
        });
    }
});
</script>
