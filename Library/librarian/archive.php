<?php 
include('header.php');
include('session.php');
include('navbar_archive.php');
include('dbcon.php'); // Make sure $conn is defined
?>

<div class="container">
    <div class="margin-top">
        <div class="row">    
            <div class="span12">    

                <ul class="nav nav-pills">
                    <li class="active"><a href="archive.php">Archive</a></li>
                </ul>

                <center class="title">
                    <h1>Books List</h1>
                </center>

                <div class="pull-right mb-2">
                    <a href="#" onclick="window.print()" class="btn btn-info"><i class="icon-print icon-large"></i> Print</a>
                </div>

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
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all archived books with category name using JOIN
                        $user_query = mysqli_query($conn, "
                            SELECT book.*, category.classname 
                            FROM book 
                            LEFT JOIN category ON book.category_id = category.category_id 
                            WHERE book.status = 'Archive'
                        ") or die(mysqli_error($conn));

                        while($row = mysqli_fetch_assoc($user_query)) {
                            $id = $row['book_id'];
                        ?>
                            <tr class="del<?php echo $id; ?>">
                                <td><?php echo $row['book_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                <td><?php echo htmlspecialchars($row['classname']); ?></td>
                                <td><?php echo htmlspecialchars($row['author']); ?></td> 
                                <td class="action"><?php echo $row['book_copies']; ?></td>
                                <td><?php echo htmlspecialchars($row['book_pub']); ?></td>
                                <td><?php echo htmlspecialchars($row['publisher_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                                <td><?php echo htmlspecialchars($row['copyright_year']); ?></td>    
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            </div>        
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
