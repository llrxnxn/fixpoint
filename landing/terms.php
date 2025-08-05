<?php
session_start();
include '../header/landing_header.php';


$title = "Terms and Conditions";
$date = date("F j, Y");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="../style/terms.css">
</head>
<body>
    <div class="container">
        <div class="content">
            <h1><?php echo $title; ?></h1>
            <p>Last updated: <?php echo $date; ?></p>
            
            <h2>Introduction</h2>
            <p>Welcome to FixPoint. By accessing our website and services, you agree to comply with and be bound by these Terms and Conditions.</p>
            
            <h2>Use of Services</h2>
            <p>You agree to use FixPoint in compliance with all applicable laws and regulations. Unauthorized use or access is prohibited.</p>
            
            <h2>User Accounts</h2>
            <p>If you create an account, you are responsible for maintaining its confidentiality and ensuring all activities comply with these terms.</p>
            
            <h2>Limitation of Liability</h2>
            <p>FixPoint is not liable for any damages arising from the use or inability to use our services.</p>
            
            <h2>Changes to Terms</h2>
            <p>We reserve the right to update these terms at any time. Your continued use of FixPoint constitutes acceptance of any changes.</p>
            
            <h2>Contact</h2>
            <p>If you have any questions about these Terms, please contact us at support@fixpoint.com.</p>
        </div>
    </div>
</body>
</html>
