<?php
include 'koneksi.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    // Cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($cek) > 0) {
        $message = "Username '$username' sudah dipakai! Coba nama lain.";
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO users(username, password) VALUES ('$username', '$password')");
        
        if ($insert) {
            $message = "Berhasil daftar! Kamu bisa lanjut buat user baru lagi.";
        } else {
            $message = "Error saat daftar: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register User Baru</h2>

<!-- Notifikasi -->
<?php if ($message != "") { ?>
    <p style="color:blue; font-weight:bold;"><?php echo $message; ?></p>
<?php } ?>

<form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Daftar</button>
</form>

<br>
<a href="login.php">Ke halaman login</a>

</body>
</html>
