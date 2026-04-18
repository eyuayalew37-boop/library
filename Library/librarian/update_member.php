<?php
include('dbcon.php'); // Ensure $conn is defined

if (isset($_POST['submit'])) {
    // Escape input data to prevent SQL injection
    $id          = mysqli_real_escape_string($conn, $_POST['id']);
    $firstname   = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname    = mysqli_real_escape_string($conn, $_POST['lastname']);
    $gender      = mysqli_real_escape_string($conn, $_POST['gender']);
    $address     = mysqli_real_escape_string($conn, $_POST['address']);
    $contact     = mysqli_real_escape_string($conn, $_POST['contact']);
    $type        = mysqli_real_escape_string($conn, $_POST['type']);
    $year_level  = mysqli_real_escape_string($conn, $_POST['year_level']);
    $status      = mysqli_real_escape_string($conn, $_POST['status']);

    // Update member
    $query = "UPDATE member SET 
                firstname='$firstname',
                lastname='$lastname',
                gender='$gender',
                address='$address',
                contact='$contact',
                type='$type',
                year_level='$year_level',
                status='$status'
              WHERE member_id='$id'";

    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

    if ($result) {
        header('Location: member.php');
        exit();
    } else {
        echo "Error updating member!";
    }
}
?>
