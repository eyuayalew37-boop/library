<?php 
include('header.php');
include('session.php');
include('navbar_member.php');
include('dbcon.php'); // Make sure $conn is your mysqli connection

$get_id = $_GET['id'];

// Use prepared statement to fetch member details
$stmt = $conn->prepare("SELECT * FROM member WHERE member_id = ?");
$stmt->bind_param("i", $get_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
?>

<div class="container">
    <div class="margin-top">
        <div class="row">    
            <div class="span12">    
                <div class="alert alert-danger"><i class="icon-pencil"></i>&nbsp;Edit Member</div>
                <p><a class="btn-default" href="member.php"><i class="icon-arrow-left icon-large"></i>&nbsp;Back</a></p>
                
                <div class="addstudent">
                    <div class="details">Please Enter Details Below</div>    
                    <form class="form-horizontal" method="POST" action="update_member.php" enctype="multipart/form-data">
                        <div class="control-group">
                            <label class="control-label" for="inputEmail">Firstname:</label>
                            <div class="controls">
                                <input type="text" id="inputEmail" name="firstname" value="<?php echo $row['firstname']; ?>" placeholder="Firstname" required>
                                <input type="hidden" name="id" value="<?php echo $get_id; ?>" required>
                            </div>
                        </div>
                        
                        <div class="control-group">
                            <label class="control-label" for="inputPassword">Lastname:</label>
                            <div class="controls">
                                <input type="text" id="inputPassword" name="lastname" value="<?php echo $row['lastname']; ?>" placeholder="Lastname" required>
                            </div>
                        </div>
                        
                        <div class="control-group">
                            <label class="control-label" for="inputPassword">Gender:</label>
                            <div class="controls">
                                <input type="text" name="gender" value="<?php echo $row['gender']; ?>" placeholder="Gender" required>
                            </div>
                        </div>
                        
                        <div class="control-group">
                            <label class="control-label" for="inputPassword">Address:</label>
                            <div class="controls">
                                <input type="text" name="address" value="<?php echo $row['address']; ?>" placeholder="Address" required>
                            </div>
                        </div>
                        
                        <div class="control-group">
                            <label class="control-label" for="inputPassword">Contact:</label>
                            <div class="controls">
                                <input type="tel" pattern="[0-9]{11}" name="contact" value="<?php echo $row['contact']; ?>" placeholder="Phone Number" maxlength="11">
                            </div>
                        </div>
                        
                        <div class="control-group">
                            <label class="control-label" for="inputPassword">Type:</label>
                            <div class="controls">
                                <select name="type" required>
                                    <option><?php echo $row['type']; ?></option>
                                    <option>Student</option>
                                    <option>Teacher</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="control-group">
                            <label class="control-label" for="inputPassword">Year Level:</label>
                            <div class="controls">
                                <select name="year_level" required>
                                    <option><?php echo $row['year_level']; ?></option>
                                    <option>First Year</option>
                                    <option>Second Year</option>
                                    <option>Third Year</option>
                                    <option>Fourth Year</option>
                                    <option>Faculty</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="control-group">
                            <label class="control-label" for="inputPassword">Status:</label>
                            <div class="controls">
                                <select name="status" required>
                                    <option><?php echo $row['status']; ?></option>
                                    <option>Active</option>
                                    <option>Banned</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="control-group">
                            <div class="controls">
                                <button name="submit" type="submit" class="btn btn-default"><i class="icon-save icon-large"></i>&nbsp;Update</button>
                            </div>
                        </div>
                    </form>                
                </div>        
            </div>        
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
