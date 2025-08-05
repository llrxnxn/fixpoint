<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style/review.css">
    <style>
        .feedback-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .feedback-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .feedback-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .feedback-card h5 {
            margin-bottom: 5px;
        }

        .feedback-card p {
            margin-bottom: 3px;
        }

        .back-btn-container {
            text-align: center;
            margin-top: 20px;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="feedback-container">
    <h2 class="text-center mb-4">User Feedback</h2>
    <div class="feedback-grid">
    <?php
    session_start();
    include("../includes/config.php");

    function filter_bad_words($text) {
        $bad_words = ["bad", "ugly", "not"]; // Add more bad words as needed
        $regex = "/" . implode("|", array_map("preg_quote", $bad_words)) . "/i";
        return preg_replace($regex, "****", $text);
    }

    $sql = "SELECT f.feedback_id, u.name, s.appliances, f.rating,
            f.comments, f.created_at 
            FROM feedback f 
            LEFT JOIN service_requests sr ON f.request_id = sr.request_id
            LEFT JOIN users u ON f.user_id = u.user_id 
            LEFT JOIN services s ON sr.services_id = s.services_id 
            ORDER BY f.created_at DESC";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $filtered_comment = filter_bad_words($row['comments']);
            echo "<div class='feedback-card'>
                    <h5><strong>" . htmlspecialchars($row['name']) . "</strong></h5>
                    <p><strong>Service:</strong> " . htmlspecialchars($row['appliances']) . "</p>
                    <p><strong>Rating:</strong> " . htmlspecialchars($row['rating']) . " ⭐</p>
                    <p><strong>Comment:</strong> " . htmlspecialchars($filtered_comment) . "</p>
                    <p><small><strong>Posted on:</strong> " . date('M d, Y h:i A', strtotime($row['created_at'])) . "</small></p>
                  </div>";
        }
    } else {
        echo "<p class='text-center'>No feedback available.</p>";
    }

    $conn->close();
    ?>
    </div>
    <!-- Back Button Below -->
    <div class="back-btn-container">
        <a href="services.php" class="back-btn">⬅ Back</a>
    </div>
</div>

<div class="footer text-center mt-4">
    <p>© 2025 Fixpoint - All Rights Reserved</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
