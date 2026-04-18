<?php
include('dbcon.php'); // Ensure $conn is defined

if (isset($_POST['submit'])) {
    // Escape input data
    $firstname   = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname    = mysqli_real_escape_string($conn, $_POST['lastname']);
    $gender      = mysqli_real_escape_string($conn, $_POST['gender']);
    $address     = mysqli_real_escape_string($conn, $_POST['address']);
    $contact     = mysqli_real_escape_string($conn, $_POST['contact']);
    $type        = mysqli_real_escape_string($conn, $_POST['type']);
    $year_level  = mysqli_real_escape_string($conn, $_POST['year_level']);

    // Insert into database
    $query = "INSERT INTO member (firstname, lastname, gender, address, contact, type, year_level) 
              VALUES ('$firstname', '$lastname', '$gender', '$address', '$contact', '$type', '$year_level')";

    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

    if ($result) {
        header('Location: member.php');
        exit();
    } else {
        echo "Error adding member!";
    }
}
?>
