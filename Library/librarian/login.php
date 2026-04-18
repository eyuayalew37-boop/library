<?php
session_start();
include('dbcon.php'); // Ensure $conn is defined

if (isset($_POST['submit'])) {
    // Escape input to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Fetch user by username
    $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verify password (assumes passwords were hashed using password_hash)
        if (password_verify($password, $row['password'])) {
            $_SESSION['id'] = $row['user_id'];
            header('Location: dashboard.php');
            exit();
        } else {
            echo '<div class="alert alert-danger">Access Denied: Incorrect password</div>';
        }
    } else {
        echo '<div class="alert alert-danger">Access Denied: User not found</div>';
    }
}
?>
