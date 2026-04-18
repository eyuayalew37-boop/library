<?php 
include('header.php'); 
include('session.php'); 
include('navbar_borrow.php'); 
include('dbcon.php');

// MySQLi connection

?>

<div class="container">
    <div class="margin-top">
        <div class="row">    
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong><i class="icon-user icon-large"></i>&nbsp;Borrow Table</strong>
            </div>

            <div class="span12">        
                <form method="post" action="borrow_save.php">
                    <div class="span3">

                        <div class="control-group">
                            <label class="control-label" for="member_id">Borrower Name</label>
                            <div class="controls">
                                <select name="member_id" id="member_id" class="chzn-select" required>
                                    <option value="">Select Borrower</option>
                                    <?php 
                                    $result = $conn->query("SELECT member_id, firstname, lastname FROM member");
                                    while ($row = $result->fetch_assoc()) { ?>
                                        <option value="<?= $row['member_id'] ?>"><?= $row['firstname'] . " " . $row['lastname'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="control-group"> 
                            <label class="control-label" for="due_date">Due Date</label>
                            <div class="controls">
                                <input type="text" class="w8em format-d-m-y highlight-days-67 range-low-today" name="due_date" id="due_date" maxlength="10" style="border: 3px double #CCCCCC;" required/>
                            </div>
                        </div>

                        <div class="control-group"> 
                            <div class="controls">
                                <button name="borrow_books" class="btn btn-default">Borrow</button>
                            </div>
                        </div>
                    </div>

                    <div class="span8">
                        <div class="alert alert-success"><strong>Select Book</strong></div>
                        <table cellpadding="0" cellspacing="0" border="0" class="table" id="example">
                            <thead>
                                <tr>
                                    <th>Acc No.</th>                                 
                                    <th>Book title</th>                                 
                                    <th>Category</th>
                                    <th>Author</th>
                                    <th>Publisher name</th>
                                    <th>Status</th>
                                    <th>Add</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php  
                                $user_query = $conn->query("SELECT * FROM book WHERE status != 'Archive'");
                                while ($row = $user_query->fetch_assoc()) {
                                    $id = $row['book_id'];
                                    $cat_id = $row['category_id'];

                                    // Prepared statement for category
                                    $cat_stmt = $conn->prepare("SELECT classname FROM category WHERE category_id = ?");
                                    $cat_stmt->bind_param("i", $cat_id);
                                    $cat_stmt->execute();
                                    $cat_result = $cat_stmt->get_result();
                                    $cat_row = $cat_result->fetch_assoc();
                                    ?>
                                    <tr class="del<?= $id ?>">
                                        <td><?= $row['book_id'] ?></td>
                                        <td><?= $row['book_title'] ?></td>
                                        <td><?= $cat_row['classname'] ?></td>
                                        <td><?= $row['author'] ?></td>
                                        <td><?= $row['publisher_name'] ?></td>
                                        <td><?= $row['status'] ?></td>
                                        <td width="20">
                                            <input class="uniform_on" name="selector[]" type="checkbox" value="<?= $id ?>">
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>      
        </div>      
    </div>
</div>

<script>        
$(".uniform_on").change(function(){
    var max = 3;
    if($(".uniform_on:checked").length >= max){
        $(".uniform_on").attr('disabled', 'disabled');
        alert('3 Books are allowed per borrow');
        $(".uniform_on:checked").removeAttr('disabled');
    } else {
        $(".uniform_on").removeAttr('disabled');
    }
});
</script>      

<?php include('footer.php'); ?>
