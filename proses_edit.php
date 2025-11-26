<?php
session_start();
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$status = $_POST['status'];

mysqli_query($koneksi, "UPDATE tasks SET nama='$nama', status='$status' WHERE id=$id");

header("Location: index.php?id=$id");
exit();
