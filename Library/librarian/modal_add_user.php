<div id="add_user" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-body">
        <div class="alert alert-info"><strong>Add User</strong></div>
        <form class="form-horizontal" method="post">
            <div class="control-group">
                <label class="control-label" for="inputEmail">Username</label>
                <div class="controls">
                    <input type="text" id="inputEmail" name="username" placeholder="Username" required>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputPassword">Password</label>
                <div class="controls">
                    <input type="password" name="password" id="inputPassword" placeholder="Password" required>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputFirstname">Firstname</label>
                <div class="controls">
                    <input type="text" id="inputFirstname" name="firstname" placeholder="Firstname" required>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputLastname">Lastname</label>
                <div class="controls">
                    <input type="text" id="inputLastname" name="lastname" placeholder="Lastname" required>
                </div>
            </div>
            <div class="control-group">
                <div class="controls">
                    <button name="submit" type="submit" class="btn btn-success">
                        <i class="icon-save icon-large"></i>&nbsp;Save
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true">
            <i class="icon-remove icon-large"></i>&nbsp;Close
        </button>
    </div>
</div>

<?php
if (isset($_POST['submit'])) {
    // Use mysqli and your connection
    // Make sure $conn is your mysqli connection
    // Example: $conn = new mysqli('localhost', 'root', '', 'library_db');

    $username = $_POST['username'];
    $password = $_POST['password'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users (username, password, firstname, lastname) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $password, $firstname, $lastname);

    if ($stmt->execute()) {
        echo "<script>alert('User added successfully');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
}
?>
