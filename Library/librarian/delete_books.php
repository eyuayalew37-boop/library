<?php
include('dbcon.php');

$id = $_GET['id'];

// Use MySQLi instead of mysql_query
$query = "UPDATE book SET status = 'Archive' WHERE book_id='$id'";
mysqli_query($conn, $query) or die(mysqli_error($conn));

// Redirect back to books.php
header('Location: books.php');
exit;
?>
