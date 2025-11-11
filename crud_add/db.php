<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_crud_example'; // ganti sesuai database kamu

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
