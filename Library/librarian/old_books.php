<?php 
include('header.php'); 
include('session.php'); 
include('navbar_books.php'); 

// Make sure you have a mysqli connection in session.php or elsewhere
// Example connection (if not already defined):
// $conn = new mysqli('localhost', 'root', '', 'library_db');
// if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

?>
<div class="container">
    <div class="margin-top">
        <div class="row">    
            <div class="span12">    
               <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong><i class="icon-user icon-large"></i>&nbsp;Books Table</strong>
                </div>

                <ul class="nav nav-pills">
                    <li><a href="books.php">All</a></li>
                    <li><a href="new_books.php">New Books</a></li>
                    <li class="active"><a href="old_books.php">Old Books</a></li>
                    <li><a href="lost.php">Lost Books</a></li>
                    <li><a href="damage.php">Damage Books</a></li>
                    <li><a href="sub_rep.php">Subject for Replacement</a></li>
                </ul>

                <center class="title">
                    <h1>Old Books</h1>
                </center>

                <table cellpadding="0" cellspacing="0" border="0" class="table table-bordered" id="example">
                    <div class="pull-right">
                        <a href="" onclick="window.print()" class="btn-default">Print</a>
                    </div>
                    <p><a href="add_books.php" class="btn-default">&nbsp;Add Books</a></p>

                    <thead>
                        <tr>
                            <th>Acc No.</th>                                 
                            <th>Book Title</th>                                 
                            <th>Category</th>
                            <th>Author</th>
                            <th class="action">copies</th>
                            <th>Book Pub</th>
                            <th>Publisher Name</th>
                            <th>ISBN</th>
                            <th>Copyright Year</th>
                            <th>Date Added</th>
                            <th class="action">Action</th>        
                        </tr>
                    </thead>
                    <tbody>
                    <?php  
                    $user_query = $conn->query("SELECT * FROM book WHERE status = 'old'");
                    if (!$user_query) {
                        die("Query failed: " . $conn->error);
                    }

                    while($row = $user_query->fetch_assoc()){
                        $id = $row['book_id'];  
                        $cat_id = $row['category_id'];

                        $cat_query = $conn->query("SELECT * FROM category WHERE category_id = '$cat_id'");
                        $cat_row = $cat_query->fetch_assoc();
                    ?>
                        <tr class="del<?php echo $id ?>">
                            <td><?php echo $row['book_id']; ?></td>
                            <td><?php echo $row['book_title']; ?></td>
                            <td><?php echo $cat_row['classname']; ?></td>
                            <td><?php echo $row['author']; ?></td> 
                            <td class="action"><?php echo $row['book_copies']; ?></td>
                            <td><?php echo $row['book_pub']; ?></td>
                            <td><?php echo $row['publisher_name']; ?></td>
                            <td><?php echo $row['isbn']; ?></td>
                            <td><?php echo $row['copyright_year']; ?></td>        
                            <td><?php echo $row['date_added']; ?></td>
                            <?php include('toolttip_edit_delete.php'); ?>
                            <td class="action">
                                <div class="span2">
                                    <a rel="tooltip" title="Delete" id="<?php echo $id; ?>" href="#delete_book<?php echo $id; ?>" data-toggle="modal" class="btn-default">
                                        <i class="icon-trash icon-large"></i>
                                    </a>
                                    <?php include('delete_book_modal.php'); ?>
                                    <div class="span1">
                                        <a rel="tooltip" title="Edit" id="e<?php echo $id; ?>" href="edit_book.php<?php echo '?id='.$id; ?>" class="btn-default">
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
