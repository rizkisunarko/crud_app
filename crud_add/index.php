<?php
include 'db.php';

// filter pencarian
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$tahun_min = isset($_GET['tahun_min']) ? $_GET['tahun_min'] : '';
$tahun_max = isset($_GET['tahun_max']) ? $_GET['tahun_max'] : '';

$where = "WHERE 1=1";
if ($cari != '') $where .= " AND title LIKE '%$cari%'";
if ($tahun_min != '') $where .= " AND year >= '$tahun_min'";
if ($tahun_max != '') $where .= " AND year <= '$tahun_max'";

// pagination
$batas = 5;
$halaman = isset($_GET['halaman']) ? $_GET['halaman'] : 1;
$mulai = ($halaman - 1) * $batas;

$totalSql = "SELECT COUNT(*) as total FROM books $where";
$totalResult = mysqli_query($conn, $totalSql);
$totalRow = mysqli_fetch_assoc($totalResult);
$total = $totalRow['total'];
$jmlHalaman = ceil($total / $batas);

$sql = "SELECT * FROM books $where ORDER BY id DESC LIMIT $mulai, $batas";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid justify-content-center">
            <a href="index.php" class="nav-link text-white mx-3 fw-bold">Daftar Buku</a>
            <a href="add.php" class="nav-link text-white mx-3">Tambah Buku</a>
        </div>
    </nav>

    <div class="container my-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="text-center mb-4">📚 Data Buku</h2>

                <form class="row g-2 justify-content-center mb-3" method="GET">
                    <div class="col-md-4">
                        <input type="text" name="cari" class="form-control" placeholder="Cari judul..." value="<?= htmlspecialchars($cari) ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="tahun_min" class="form-control" placeholder="Tahun min" value="<?= htmlspecialchars($tahun_min) ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="tahun_max" class="form-control" placeholder="Tahun max" value="<?= htmlspecialchars($tahun_max) ?>">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Cari</button>
                    </div>
                    <div class="col-md-2">
                        <a href="add.php" class="btn btn-success w-100">+ Tambah Buku</a>
                    </div>
                </form>

                <table class="table table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Sampul</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                    <td><?= htmlspecialchars($row['author']) ?></td>
                                    <td><?= htmlspecialchars($row['publisher']) ?></td>
                                    <td><?= $row['year'] ?></td>
                                    <td><img src="uploads/<?= $row['image'] ?>" width="70" class="rounded"></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus buku ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-muted">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="text-center">
                    <?php for ($i = 1; $i <= $jmlHalaman; $i++): ?>
                        <a href="?halaman=<?= $i ?>&cari=<?= $cari ?>&tahun_min=<?= $tahun_min ?>&tahun_max=<?= $tahun_max ?>" class="btn btn-outline-primary btn-sm <?= ($i == $halaman) ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>

</body>

</html>