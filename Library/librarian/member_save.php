<?php 
include('dbcon.php'); // Make sure this file creates a MySQLi connection: $mysqli

if (isset($_POST['submit'])) {
    // Collect form data
    $firstname  = $_POST['firstname'];
    $lastname   = $_POST['lastname'];
    $gender     = $_POST['gender'];
    $address    = $_POST['address'];
    $contact    = $_POST['contact'];
    $type       = $_POST['type'];
    $year_level = $_POST['year_level'];

    // Prepare SQL statement (prevents SQL injection)
    $stmt = $conn->prepare("INSERT INTO member (firstname, lastname, gender, address, contact, type, year_level) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $firstname, $lastname, $gender, $address, $contact, $type, $year_level);

    // Execute and check for errors
    if ($stmt->execute()) {
        header('Location: member.php');
        exit();
    } else {
        die("Error inserting member: " . $stmt->error);
    }
}
?>
