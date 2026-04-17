<?php
session_start();
require 'config/koneksi.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $quary = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username='$username'");
    $data = mysqli_fetch_assoc($quary);

    if($data) {
        if ($password === $data['password']) {
            $_SESSION['id_anggota'] = $data['id'];
            $_SESSION['fullname'] = $data['fullname'];
            $_SESSION['username'] = $data['username'];

            $id = $data['id'];
        mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_anggota, aktivitas)
        VALUES ($id, 'Melakukan Login')");

        echo"<script>
        alert('Login berhasil! Selamat datang {$data['fullname']}')
        window.location.href = 'halaman_dashboard.php';
        </script>";
        exit;

        } else {
            echo"<script>
            alert('Password salah!');
            window.location.href = 'login.php'
        </script>";
        exit;
        }

        } else {
        echo"<script>
            alert('Username salah!');
            window.location.href = 'login.php'
        </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Masuk User</h1>
    <p>Masukkan username dan password dengan benar</p>

    <form action="" method="POST">
        <label for="username">Username :</label>
        <input type="text" name="username" id="username" 
               placeholder="Masukkan Username" required>
        <br>
        <label for="password">Password :</label>
        <input type="password" name="password" id="password" 
               placeholder="Masukkan Password" required>
        <br>
        <input type="submit" name="login" value="masuk">
    </form>
    <p>Belum memiliki akun?</p>
    <br>
    <a href="register.php" class="daftar-akun-button">Daftar Akun</a>
</body>
</html>