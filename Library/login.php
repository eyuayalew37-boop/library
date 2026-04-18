<?php
include('dbcon.php'); // Make sure $conn is defined
session_start();

if (isset($_POST['login'])) {
    $student_no = mysqli_real_escape_string($conn, $_POST['student_no']);
    $password   = $_POST['password'];

    // Fetch active student
    $query = "SELECT * FROM students WHERE student_no = '$student_no' AND status = 'active' LIMIT 1";
    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verify password (assuming stored hashed password)
        if (password_verify($password, $row['password'])) {
            $_SESSION['id'] = $row['student_id'];
            header('Location: dashboard.php');
            exit();
        } else {
            header('Location: access_denied.php');
            exit();
        }
    } else {
        header('Location: access_denied.php');
        exit();
    }
}
?>
