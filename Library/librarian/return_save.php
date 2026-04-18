<?php 
include('dbcon.php'); // Make sure $conn is your mysqli connection

if (isset($_GET['id']) && isset($_GET['book_id'])) {
    $id = $_GET['id'];
    $book_id = $_GET['book_id'];

    // Use prepared statement for safety
    $stmt = $conn->prepare("
        UPDATE borrow 
        LEFT JOIN borrowdetails ON borrow.borrow_id = borrowdetails.borrow_id
        SET borrow_status = 'returned', date_return = NOW()
        WHERE borrow.borrow_id = ? AND borrowdetails.book_id = ?
    ");
    $stmt->bind_param("ii", $id, $book_id);

    if ($stmt->execute()) {
        $stmt->close();
        header('Location: view_borrow.php');
        exit();
    } else {
        die("Error updating return status: " . $stmt->error);
    }
} else {
    die("Missing borrow ID or book ID.");
}
?>
