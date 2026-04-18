<?php 
include('header.php');
include('session.php');
include('navbar_books.php');
include('dbcon.php'); // Make sure DB connection is included

$get_id = $_GET['id'];
?>

<div class="container">
    <div class="margin-top">
        <div class="row">    
            <div class="span12">    

                <?php 
                // Fetch book and category info
                $query = mysqli_query($conn, "SELECT * FROM book 
                    LEFT JOIN category ON category.category_id = book.category_id 
                    WHERE book_id='$get_id'") or die(mysqli_error($conn));

                $row = mysqli_fetch_array($query);
                $category_id = $row['category_id'];
                ?>

                <div class="alert alert-danger"><i class="icon-pencil"></i>&nbsp;Edit Books</div>
                <p><a class="btn-default" href="books.php"><i class="icon-arrow-left icon-large"></i>&nbsp;Back</a></p>

                <div class="addstudent">
                    <div class="details">Please Enter Details Below</div>    
                    <form class="form-horizontal" method="POST" action="update_books.php" enctype="multipart/form-data">
                        
                        <div class="control-group">
                            <label class="control-label" for="inputEmail">Book_title:</label>
                            <div class="controls">
                                <input type="text" class="span4" name="book_title" value="<?php echo $row['book_title']; ?>" placeholder="book_title" required>
                                <input type="hidden" name="id" value="<?php echo $get_id; ?>" required>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label" for="inputPassword">Category:</label>
                            <div class="controls">
                                <select name="category_id">
                                    <option value="<?php echo $category_id; ?>"><?php echo $row['classname']; ?></option>
                                    <?php 
                                    $query1 = mysqli_query($conn, "SELECT * FROM category WHERE category_id != '$category_id'") or die(mysqli_error($conn));
                                    while($row1 = mysqli_fetch_array($query1)){
                                    ?>
                                        <option value="<?php echo $row1['category_id']; ?>"><?php echo $row1['classname']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label">Author:</label>
                            <div class="controls">
                                <input type="text" class="span4" name="author" value="<?php echo $row['author']; ?>" placeholder="author" required>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label">Book_copies:</label>
                            <div class="controls">
                                <input class="span1" type="text" name="book_copies" value="<?php echo $row['book_copies']; ?>" placeholder="book_copies" required>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label">Book_pub:</label>
                            <div class="controls">
                                <input type="text" class="span4" name="book_pub" value="<?php echo $row['book_pub']; ?>" placeholder="book_pub" required>
                            </div>
                        </div>  

                        <div class="control-group">
                            <label class="control-label">Publisher_name:</label>
                            <div class="controls">
                                <input type="text" class="span4" name="publisher_name" value="<?php echo $row['publisher_name']; ?>" placeholder="publisher_name" required>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label">Isbn:</label>
                            <div class="controls">
                                <input type="text" class="span4" name="isbn" value="<?php echo $row['isbn']; ?>" placeholder="isbn" required>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label">Copyright_year:</label>
                            <div class="controls">
                                <input type="text" name="copyright_year" value="<?php echo $row['copyright_year']; ?>" placeholder="copyright_year" required>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label">Status:</label>
                            <div class="controls">
                                <select name="status">
                                    <option><?php echo $row['status']; ?></option>
                                    <option>New</option>
                                    <option>Old</option>
                                    <option>Lost</option>
                                    <option>Damage</option>
                                    <option>Subject for Replacement</option>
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
