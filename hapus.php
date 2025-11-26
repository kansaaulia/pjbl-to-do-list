<?php
include "koneksi.php";

$id = $_GET['id'];

$sql = "DELETE FROM tasks WHERE id = '$id'";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location:index.php?hapus=berhasil");
} else {
    header("location:index.php?hapus=gagal");
}
