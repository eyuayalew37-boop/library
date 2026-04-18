<?php
include('dbcon.php'); // Make sure $conn is your mysqli connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        header('Location: users.php');
        exit();
    } else {
        die("Error deleting user: " . $stmt->error);
    }
} else {
    die("No user ID specified.");
}
?>
