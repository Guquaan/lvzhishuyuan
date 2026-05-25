<?php
include 'includes/header.php';
if (isset($_GET['record_id'])) {
    $id = (int)$_GET['record_id'];
    $conn->query("UPDATE borrow_records SET status='returned', return_date=CURDATE() WHERE id=$id");
    $book = $conn->query("SELECT book_id FROM borrow_records WHERE id=$id")->fetch_assoc();
    $conn->query("UPDATE books SET available = available + 1 WHERE id=".$book['book_id']);
    echo "<div class='alert alert-success'>归还成功！</div>";
}
header("Location: borrow.php");
?>