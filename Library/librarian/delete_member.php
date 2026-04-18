<?php
include('dbcon.php'); // Make sure $conn is defined

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    $query = "DELETE FROM member WHERE member_id = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header('Location: member.php');
        exit();
    } else {
        die("Error deleting member: " . mysqli_error($conn));
    }
} else {
    die("No member ID specified.");
}
?>
