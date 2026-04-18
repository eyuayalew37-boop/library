<?php 
include('header.php'); 
include('session.php'); 
include('navbar_member.php'); 

// Make sure you have a mysqli connection in session.php or elsewhere
// Example:
// $conn = new mysqli('localhost', 'root', '', 'library_db');
// if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

?>
<div class="container">
    <div class="margin-top">
        <div class="row">    
            <div class="span12">    
               <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong><i class="icon-user icon-large"></i>&nbsp;Member Table</strong>
                </div>

                <p><a href="add_member.php" class="btn-default">&nbsp;Add Member</a></p>

                <table cellpadding="0" cellspacing="0" border="0" class="table table-bordered" id="example">
                    <thead>
                        <tr>
                            <th>Name</th>                                 
                            <th>Gender</th>
                            <th>Address</th>
                            <th>Contact</th>
                            <th>Type</th>
                            <th>Year level</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php  
                    $user_query = $conn->query("SELECT * FROM member");
                    if (!$user_query) {
                        die("Query failed: " . $conn->error);
                    }

                    while($row = $user_query->fetch_assoc()){
                        $id = $row['member_id'];
                    ?>
                        <tr class="del<?php echo $id ?>">
                            <td><?php echo $row['firstname'] . " " . $row['lastname']; ?></td>
                            <td><?php echo $row['gender']; ?></td> 
                            <td><?php echo $row['address']; ?></td>
                            <td><?php echo $row['contact']; ?></td>
                            <td><?php echo $row['type']; ?></td> 
                            <td><?php echo $row['year_level']; ?></td> 
                            <td><?php echo $row['status']; ?></td> 
                            <?php include('toolttip_edit_delete.php'); ?>
                            <td width="100">
                                <div class="span2">
                                    <a rel="tooltip" title="Delete" id="<?php echo $id; ?>" href="#delete_student<?php echo $id; ?>" data-toggle="modal" class="btn-default">
                                        <i class="icon-trash icon-large"></i>
                                    </a>
                                    <?php include('delete_student_modal.php'); ?>
                                    <div class="span1">
                                        <a rel="tooltip" title="Edit" id="e<?php echo $id; ?>" href="edit_member.php<?php echo '?id='.$id; ?>" class="btn-default">
                                            <i class="icon-pencil icon-large"></i>
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>        
        </div>
    </div>
</div>
<?php include('footer.php') ?>
