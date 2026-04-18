<?php
include('dbcon.php'); // Make sure this file defines $mysqli as MySQLi connection

// Get form data
$id = isset($_POST['selector']) ? $_POST['selector'] : [];
$member_id = $_POST['member_id'];
$due_date = $_POST['due_date'];

// Check if any book is selected
if (empty($id)) {
    header("Location: borrow.php");
    exit();
}

// Insert into borrow table
$stmt = $conn->prepare("INSERT INTO borrow (member_id, date_borrow, due_date) VALUES (?, NOW(), ?)");
$stmt->bind_param("is", $member_id, $due_date);
if (!$stmt->execute()) {
    die("Error inserting borrow: " . $stmt->error);
}
$borrow_id = $stmt->insert_id; // Get the last inserted borrow_id

// Insert into borrowdetails table
$detail_stmt = $conn->prepare("INSERT INTO borrowdetails (book_id, borrow_id, borrow_status) VALUES (?, ?, 'pending')");

foreach ($id as $book_id) {
    $detail_stmt->bind_param("ii", $book_id, $borrow_id);
    if (!$detail_stmt->execute()) {
        die("Error inserting borrow details: " . $detail_stmt->error);
    }
}

// Redirect after successful insertion
header("Location: borrow.php");
exit();
?>
