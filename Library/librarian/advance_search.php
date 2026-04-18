<?php
include('header.php');
include('session.php');
include('navbar_books.php');
include('dbcon.php'); // ensure $conn is your mysqli connection

$title  = $_POST['title'];
$author = $_POST['author'];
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
                    <li class="active"><a href="books.php">All</a></li>
                    <li><a href="new_books.php">New Books</a></li>
                    <li><a href="old_books.php">Old Books</a></li>
                    <li><a href="lost.php">Lost Books</a></li>
                    <li><a href="damage.php">Damage Books</a></li>
                    <li><a href="sub_rep.php">Subject for Replacement</a></li>
                </ul>

                <center class="title"><h1>Books List</h1></center>

                <table cellpadding="0" cellspacing="0" border="0" class="table table-bordered" id="example">
                    <div class="pull-right">
                        <a href="" onclick="window.print()" class="btn-default"> Print</a>
                    </div>
                    <p><a href="add_books.php" class="btn-default">&nbsp;Add Books</a></p>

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
// Prepared statement to avoid SQL injection
$stmt = $conn->prepare("
    SELECT * FROM book 
    WHERE status != 'Archive' 
    AND (book_title LIKE ? OR author LIKE ?)
");
$search_title  = "%$title%";
$search_author = "%$author%";
$stmt->bind_param("ss", $search_title, $search_author);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $id = $row['book_id'];  
    $cat_id = $row['category_id'];
    $book_copies = $row['book_copies'];

    // Count pending borrows
    $stmt_borrow = $conn->prepare("SELECT COUNT(*) as count FROM borrowdetails WHERE book_id = ? AND borrow_status = 'pending'");
    $stmt_borrow->bind_param("i", $id);
    $stmt_borrow->execute();
    $borrow_result = $stmt_borrow->get_result()->fetch_assoc();
    $pending_count = $borrow_result['count'];
    $total = $book_copies - $pending_count;

    // Get category
    $stmt_cat = $conn->prepare("SELECT classname FROM category WHERE category_id = ?");
    $stmt_cat->bind_param("i", $cat_id);
    $stmt_cat->execute();
    $cat_row = $stmt_cat->get_result()->fetch_assoc();
?>
<tr class="del<?php echo $id ?>">
    <td><?php echo $row['book_id']; ?></td>
    <td><?php echo $row['book_title']; ?></td>
    <td><?php echo $cat_row['classname']; ?></td>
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
        <a rel="tooltip" title="Delete" id="<?php echo $id; ?>" href="#delete_book<?php echo $id; ?>" data-toggle="modal" class="btn btn-danger">
            <i class="icon-trash icon-large"></i>
        </a>
        <?php include('delete_book_modal.php'); ?>
        <a rel="tooltip" title="Edit" id="e<?php echo $id; ?>" href="edit_book.php?id=<?php echo $id; ?>" class="btn btn-success">
            <i class="icon-pencil icon-large"></i>
        </a>
    </td>
</tr>
<?php
$stmt_borrow->close();
$stmt_cat->close();
}
$stmt->close();
?>
                    </tbody>
                </table>
            </div>        
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
