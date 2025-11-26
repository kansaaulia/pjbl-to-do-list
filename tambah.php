<?php
session_start();

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];

    mysqli_query($koneksi, "INSERT INTO tasks(nama) VALUES('$nama')");
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Tugas</title>

    
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background: #f7f5ef;
        }
        .card-custom {
            max-width: 450px;
            margin: 50px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background: white;
        }
    </style>
</head>
<body>

<div class="card card-custom">

    <h3 class="fw-bold mb-3">Tambah Tugas</h3>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Tugas</label>
            <input 
                type="text" 
                name="nama" 
                class="form-control"
                placeholder="Masukkan nama tugas"
                required
            >
        </div>

        <button name="simpan" class="btn btn-primary w-100">Simpan</button>

    </form>

    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-secondary w-100">Kembali</a>
    </div>

</div>

</body>
</html>
