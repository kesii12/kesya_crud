<?php
session_start();
require 'config/koneksi.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['fullname'])) {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $username = $_POST['username'];
        $password = $_POST['password'];
$cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_user
WHERE fullname='$fullname' OR username='$username'"));
    if($cek > 0) {
        echo"<script>
        alert('Nama Sudah Terdaftar!');
        window.location.href = 'register.php';
        </script>";
    }else{
    mysqli_query($koneksi, "INSERT INTO tbl_user (fullname, email, username, password)
    VALUES ('$fullname', '$email', '$username', '$password')");
        echo"<script>
        alert('Data berhasil terdaftar!');
        window.location.href = 'login.php';
        </script>"; 
    }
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
    <h1>Pendaftaran User</h1>
    <p>Silahkan di isi dengan benar</p>

    <form action="" method="POST">
        <label for="fullname">Nama Lengkap :</label>
        <input type="text" name="fullname" id="fullname" 
               placeholder="Masukkan Nama Lengkap" required>
        <br>
        <label for="email">Email :</label>
        <input type="text" name="email" id="email" 
               placeholder="Masukkan Email" required>
        <br>
        <label for="username">Username :</label>
        <input type="text" name="username" id="username" 
               placeholder="Masukkan Username" required>
        <br>
        <label for="password">Password :</label>
        <input type="password" name="password" id="password" 
               placeholder="Masukkan Password" required>
        <br>
        <input type="submit" value="Daftar" class="submit-button">
    </form>
    <p>Sudah memiliki akun?</p>
    <br>
    <a href="login.php" class="daftar-akun-button">Masuk</a>
</body>
</html~