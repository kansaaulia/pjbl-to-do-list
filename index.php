<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM tasks ORDER BY favorit DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To Do List</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

    <style>
        body { background-color: #f8f3e8; }
        .fav-btn { font-size: 22px; color: gold; text-decoration: none; margin-right: 10px; }
        .fav-btn:hover { color: #c5a400; }
    </style>
</head>

<body class="p-4">
<div class="container">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">To Do List</h2>

        <div>
            <a href="tambah.php" class="btn btn-primary">Tambah Tugas</a>
            <a href="favorit.php" class="btn btn-warning">Lihat Favorit</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

    <!-- LIST TASKS -->
    <div class="list-group">
        <?php while ($t = mysqli_fetch_assoc($data)) { ?>
        
        <div class="list-group-item d-flex justify-content-between align-items-center">

            <div>
                <!-- FAVORIT -->
                <a class="fav-btn" href="toggle_favorit.php?id=<?= $t['id'] ?>">
                    <?= $t['favorit'] == 1 ? "★" : "☆" ?>
                </a>

                <!-- NAMA -->
                <a href="detail.php?id=<?= $t['id'] ?>" class="fw-semibold text-dark text-decoration-none">
                    <?= $t['nama'] ?>
                </a>

                <br>
                <span class="badge bg-info ms-3">
                    <?= $t['status'] ?>
                </span>
            </div>

            <div class="btn-group">
                <a href="detail.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-secondary">Detail</a>
                <a href="edit.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="hapus.php?id=<?= $t['id'] ?>" onclick="return confirm('Hapus?')" class="btn btn-sm btn-danger">Hapus</a>
            </div>

        </div>

        <?php } ?>
    </div>

</div>
</body>
</html>
