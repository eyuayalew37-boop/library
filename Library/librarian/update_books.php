<?php 
include('dbcon.php'); // Ensure $conn is your mysqli connection

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $book_title = $_POST['book_title'];
    $category_id = $_POST['category_id'];
    $author = $_POST['author'];
    $book_copies = $_POST['book_copies'];
    $book_pub = $_POST['book_pub'];
    $publisher_name = $_POST['publisher_name'];
    $isbn = $_POST['isbn'];
    $copyright_year = $_POST['copyright_year'];
    $status = $_POST['status'];

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("
        UPDATE book 
        SET book_title=?, category_id=?, author=?, book_copies=?, book_pub=?, publisher_name=?, isbn=?, copyright_year=?, status=? 
        WHERE book_id=?
    ");
    
    // Bind parameters: s=string, i=integer
    $stmt->bind_param(
        "sisisssssi", 
        $book_title, 
        $category_id, 
        $author, 
        $book_copies, 
        $book_pub, 
        $publisher_name, 
        $isbn, 
        $copyright_year, 
        $status, 
        $id
    );

    if ($stmt->execute()) {
        $stmt->close();
        header('Location: books.php');
        exit();
    } else {
        die("Error updating book: " . $stmt->error);
    }
}
?>
