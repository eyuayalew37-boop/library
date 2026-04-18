<?php
include('dbcon.php'); // Make sure $conn is defined in dbcon.php

$id = $_GET['id'];

// Escape the ID to prevent SQL injection
$id = mysqli_real_escape_string($conn, $id);

// Perform the deletion
$query = "DELETE FROM member WHERE member_id='$id'";
$result = mysqli_query($conn, $query) or die(mysqli_error($conn));

// Redirect after deletion
header('Location: member.php');
exit();
?>
