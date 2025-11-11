<?php
include 'db.php';
$pesan = "";

if (isset($_POST['simpan'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $publisher = trim($_POST['publisher']);
    $year = trim($_POST['year']);
    $image = $_FILES['image']['name'];

    if ($title && $author && $publisher && $year && $image) {
        $folder = __DIR__ . '/uploads/';
        if (!file_exists($folder)) mkdir($folder, 0777, true);
        $target = $folder . basename($image);

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $sql = "INSERT INTO books (title, author, publisher, year, image) VALUES ('$title','$author','$publisher','$year','$image')";
            if (mysqli_query($conn, $sql)) $pesan = "<div class='alert alert-success'>Data berhasil disimpan!</div>";
        } else $pesan = "<div class='alert alert-danger'>Gagal upload file!</div>";
    } else $pesan = "<div class='alert alert-warning'>Semua field wajib diisi!</div>";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid justify-content-center">
            <a href="index.php" class="nav-link text-white mx-3">Daftar Buku</a>
            <a href="add.php" class="nav-link text-white mx-3 fw-bold">Tambah Buku</a>
        </div>
    </nav>
    <div class="container my-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="text-center mb-4">Tambah Buku Baru</h2>
                <?= $pesan ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3"><label>Judul Buku</label><input type="text" name="title" class="form-control"></div>
                    <div class="mb-3"><label>Penulis</label><input type="text" name="author" class="form-control"></div>
                    <div class="mb-3"><label>Penerbit</label><input type="text" name="publisher" class="form-control"></div>
                    <div class="mb-3"><label>Tahun Terbit</label><input type="number" name="year" class="form-control"></div>
                    <div class="mb-3"><label>Sampul Buku</label><input type="file" name="image" class="form-control"></div>
                    <button name="simpan" class="btn btn-success w-100">Simpan</button>
                </form>
                <a href="index.php" class="btn btn-secondary w-100 mt-3">Kembali</a>
            </div>
        </div>
    </div>
</body>

</html>