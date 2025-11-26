<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";

$id = intval($_GET['id']);
$data = mysqli_query($koneksi, "SELECT * FROM tasks WHERE id=$id");
$t = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Tugas</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body class="p-5">

<div class="container">
    <h3>Edit Tugas</h3>
    <form action="proses_edit.php" method="POST">

        <input type="hidden" name="id" value="<?= $t['id'] ?>">

        <label>Nama Tugas</label>
        <input type="text" name="nama" value="<?= $t['nama'] ?>" class="form-control mb-3" required>

        <label>Status</label>
        <select name="status" class="form-select mb-3">
         <option value="Belum" <?= $t['status'] == 'Belum' ? "selected" : "" ?>>Belum</option>
<option value="Sudah" <?= $t['status'] == 'Sudah' ? "selected" : "" ?>>Sudah</option>

        </select>

        <button class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>
