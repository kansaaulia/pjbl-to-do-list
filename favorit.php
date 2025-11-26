<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM tasks WHERE favorit = 1 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Favorit</title>

    <!-- Bootstrap Offline -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

    <style>
        body { background-color: #f8f3e8; }
        .fav-star { font-size: 22px; color: gold; text-decoration: none; margin-right: 8px; }
    </style>
</head>

<body class="p-4">

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Tugas Favorit</h3>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="list-group">

        <?php while ($t = mysqli_fetch_assoc($data)) { ?>
            <div class="list-group-item d-flex justify-content-between align-items-center">

                <div>
                    <a class="fav-star" href="toggle_favorit.php?id=<?= $t['id'] ?>">★</a>

                    <span class="fw-semibold"><?= $t['nama'] ?></span>

                    <span class="badge bg-info ms-3">
                        <?= $t['status'] ?>
                    </span>
                </div>

                <div class="btn-group">
                    <a href="detail.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-secondary">Detail</a>
                    <a href="edit.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-warning text-white">Edit</a>
                    <a href="hapus.php?id=<?= $t['id'] ?>" onclick="return confirm('Hapus?')" class="btn btn-sm btn-danger">Hapus</a>
                </div>

            </div>
        <?php } ?>

    </div>

</div>

</body>
</html>
