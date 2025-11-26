<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']);
$data = mysqli_query($koneksi, "SELECT * FROM tasks WHERE id=$id");
$t = mysqli_fetch_assoc($data);

if (!$t) {
    echo "Tugas tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail Tugas</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <style>
        body { background: #f7f5ef; padding: 30px; }
        .card-custom {
            background: white; max-width: 450px; margin: auto;
            padding: 25px; border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .fav-btn { font-size: 26px; color: gold; float: right; text-decoration: none; }
    </style>
</head>

<body>
<div class="card card-custom">

    <a class="fav-btn" href="toggle_favorit.php?id=<?= $t['id'] ?>">
        <?= $t['favorit'] == 1 ? "★" : "☆" ?>
    </a>

    <h3 class="fw-bold"><?= $t['nama'] ?></h3>
    <hr>

    <p><strong>Status:</strong> <?= $t['status'] ?></p>

    <p><strong>Status Favorit:</strong>
        <?= $t['favorit'] == 1 ? "Favorit ★" : "Tidak Favorit ☆" ?>
    </p>

    <div class="mt-4 d-flex justify-content-between">
        <a href="index.php" class="btn btn-secondary">Kembali</a>
        <a href="edit.php?id=<?= $t['id'] ?>" class="btn btn-warning">Edit</a>
        <a href="hapus.php?id=<?= $t['id'] ?>" onclick="return confirm('Hapus?')" class="btn btn-danger">Hapus</a>
    </div>

</div>
</body>
</html>
