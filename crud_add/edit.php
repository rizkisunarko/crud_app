<?php
include 'db.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE id=$id"));
$pesan = "";

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $year = $_POST['year'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
        $sql = "UPDATE books SET title='$title',author='$author',publisher='$publisher',year='$year',image='$image' WHERE id=$id";
    } else {
        $sql = "UPDATE books SET title='$title',author='$author',publisher='$publisher',year='$year' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) $pesan = "<div class='alert alert-success'>Data berhasil diperbarui!</div>";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid justify-content-center">
            <a href="index.php" class="nav-link text-white mx-3">Daftar Buku</a>
            <a href="add.php" class="nav-link text-white mx-3">Tambah Buku</a>
        </div>
    </nav>
    <div class="container my-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="text-center mb-4">Edit Buku</h2>
                <?= $pesan ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3"><label>Judul Buku</label><input type="text" name="title" value="<?= $data['title'] ?>" class="form-control"></div>
                    <div class="mb-3"><label>Penulis</label><input type="text" name="author" value="<?= $data['author'] ?>" class="form-control"></div>
                    <div class="mb-3"><label>Penerbit</label><input type="text" name="publisher" value="<?= $data['publisher'] ?>" class="form-control"></div>
                    <div class="mb-3"><label>Tahun Terbit</label><input type="number" name="year" value="<?= $data['year'] ?>" class="form-control"></div>
                    <div class="mb-3">
                        <label>Sampul Sekarang</label><br>
                        <img src="uploads/<?= $data['image'] ?>" width="100" class="mb-2 rounded"><br>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button name="update" class="btn btn-warning w-100">Perbarui</button>
                </form>
                <a href="index.php" class="btn btn-secondary w-100 mt-3">Kembali</a>
            </div>
        </div>
    </div>
</body>

</html>