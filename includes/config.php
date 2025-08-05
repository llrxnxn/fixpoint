<?php

$db_host = "localhost";
$db_username = "root";
$db_pass = "";
$conn = mysqli_connect($db_host, $db_username, $db_pass) or die("Could not connect!\n");

$db_name = "fixpoint";
mysqli_select_db($conn, $db_name) or die("Could not select the database $db_name!\n" . mysqli_error($conn));



