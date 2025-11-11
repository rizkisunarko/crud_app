<?php
include 'db.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM books WHERE id=$id"));
if ($data && file_exists('uploads/' . $data['image'])) unlink('uploads/' . $data['image']);
mysqli_query($conn, "DELETE FROM books WHERE id=$id");
header("Location: index.php");
exit;
?>
