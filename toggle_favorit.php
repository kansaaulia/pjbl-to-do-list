<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$cek = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT favorit FROM tasks WHERE id=$id"));

$baru = ($cek['favorit'] == 1) ? 0 : 1;

mysqli_query($koneksi, "UPDATE tasks SET favorit=$baru WHERE id=$id");
header("Location: index.php");
exit;
