<?php
include('header.php');
include('session.php');
include('navbar_books.php');
include('dbcon.php'); // Ensure $conn is defined
?>

<div class="container">
    <div class="margin-top">
        <div class="row">    
            <div class="span12">    
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong><i class="icon-user icon-large"></i>&nbsp;Books Table</strong>
                </div>

                <ul class="nav nav-pills nav-justified">
                    <li class="active"><a href="books.php">All</a></li>
                    <li><a href="new_books.php">New Books</a></li>
                    <li><a href="old_books.php">Old Books</a></li>
                    <li><a href="lost.php">Lost Books</a></li>
                    <li><a href="damage.php">Damage Books</a></li>
                    <li><a href="sub_rep.php">Subject for Replacement</a></li>
                </ul>

                <center class="title"><h1>Books List</h1></center>

                <div class="pull-right mb-2">
                    <a href="#" onclick="window.print()" class="btn btn-default">Print</a>
                </div>
                <p><a href="add_books.php" class="btn btn-default">&nbsp;Add Books</a></p>

                <table cellpadding="0" cellspacing="0" border="0" class="table table-bordered" id="example">
                    <thead>
                        <tr>
                            <th>Acc No.</th>                                 
                            <th>Book Title</th>                                 
                            <th>Category</th>
                            <th>Author</th>
                            <th class="action">Copies</th>
                            <th>Book Pub</th>
                            <th>Publisher Name</th>
                            <th>ISBN</th>
                            <th>Copyright Year</th>
                            <th>Date Added</th>
                            <th>Status</th>
                            <th class="action">Action</th>        
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    // Fetch books with category name using JOIN
                    $user_query = mysqli_query($conn, "
                        SELECT book.*, category.classname 
                        FROM book 
                        LEFT JOIN category ON book.category_id = category.category_id 
                        WHERE book.status != 'Archive'
                    ") or die(mysqli_error($conn));

                    while ($row = mysqli_fetch_array($user_query)) {
                        $id = $row['book_id'];  
                        $book_copies = $row['book_copies'];

                        // Count borrowed copies
                        $borrow_details = mysqli_query($conn, "SELECT * FROM borrowdetails WHERE book_id = '$id' AND borrow_status = 'pending'") or die(mysqli_error($conn));
                        $count = mysqli_num_rows($borrow_details);

                        $total = $book_copies - $count;
                    ?>
                        <tr class="del<?php echo $id ?>">
                            <td><?php echo $row['book_id']; ?></td>
                            <td><?php echo $row['book_title']; ?></td>
                            <td><?php echo $row['classname']; ?></td>
                            <td><?php echo $row['author']; ?></td> 
                            <td class="action"><?php echo $total; ?></td>
                            <td><?php echo $row['book_pub']; ?></td>
                            <td><?php echo $row['publisher_name']; ?></td>
                            <td><?php echo $row['isbn']; ?></td>
                            <td><?php echo $row['copyright_year']; ?></td>        
                            <td><?php echo $row['date_added']; ?></td>
                            <td><?php echo $row['status']; ?></td>
                            <?php include('toolttip_edit_delete.php'); ?>
                            <td class="action">
                                <div class="span2">
                                    <a rel="tooltip" title="Delete" id="<?php echo $id; ?>" href="#delete_book<?php echo $id; ?>" data-toggle="modal" class="btn btn-default"><i class="icon-trash icon-large"></i></a>
                                    <?php include('delete_book_modal.php'); ?>
                                    <div class="span1">
                                        <a rel="tooltip" title="Edit" id="e<?php echo $id; ?>" href="edit_book.php?id=<?php echo $id; ?>" class="btn btn-default"><i class="icon-pencil icon-large"></i></a>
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

<?php include('footer.php'); ?>
