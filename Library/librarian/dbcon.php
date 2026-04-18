<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "eb_lms";   // ✅ MUST match SQL dump

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
