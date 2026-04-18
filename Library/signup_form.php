<?php
include('dbcon.php'); // Ensure $conn is defined

if (isset($_POST['submit'])) {
    $student_no = mysqli_real_escape_string($conn, $_POST['student_no']);
    $password   = $_POST['password'];
    $cpassword  = $_POST['cpassword'];

    // Check if student exists
    $query = "SELECT * FROM students WHERE student_no = '$student_no'";
    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $count = mysqli_num_rows($result);

    $exist = $count > 0 ? "" : "ID Number not Found!";
    $a = ($password !== $cpassword) ? "Passwords do not match" : "";

    if ($count == 1 && $password === $cpassword) {
        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $uploadDir = "registrar/upload/";
            $imageName = basename($_FILES['image']['name']);
            $targetFile = $uploadDir . $imageName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Hash the password

                // Update student record
                $updateQuery = "UPDATE students 
                                SET password = '$hashedPassword', 
                                    photo = '$targetFile', 
                                    status = 'active' 
                                WHERE student_no = '$student_no'";
                mysqli_query($conn, $updateQuery) or die(mysqli_error($conn));

                echo "<script>window.location='success.php';</script>";
                exit();
            } else {
                echo "<div class='alert alert-danger'>Failed to upload image.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Please select an image to upload.</div>";
        }
    }
}
?>

<form method="post" enctype="multipart/form-data">
    <div class="span5">
        <div class="form-horizontal">
            <div class="control-group">
                <label class="control-label" for="student_no">Student No:</label>
                <div class="controls">
                    <input type="text" name="student_no" value="<?php echo isset($student_no) ? htmlspecialchars($student_no) : ''; ?>" placeholder="Student No" required>
                    <?php if (isset($exist) && $exist != "") echo "<span class='label label-important'>$exist</span>"; ?>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="password">Password:</label>
                <div class="controls">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="cpassword">Confirm Password:</label>
                <div class="controls">
                    <input type="password" name="cpassword" placeholder="Confirm Password" required>
                    <?php if (isset($a) && $a != "") echo "<span class='label label-important'>$a</span>"; ?>
                </div>
            </div>

            <div class="control-group">
                <div class="controls">
                    <button name="submit" type="submit" class="btn btn-info">
                        <i class="icon-signin icon-large"></i>&nbsp;Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="span6">
        <div class="form-horizontal">
            <div class="control-group">
                <label class="control-label" for="image">Image:</label>
                <div class="controls">
                    <input type="file" name="image" class="font" required>
                </div>
            </div>
        </div>
    </div>
</form>
