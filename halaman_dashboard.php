<?php
session_start();
require 'config/koneksi.php';

if(!isset($_SESSION['id_anggota'])) {
    header("Location: login.php");
    exit;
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
    <h1>Halaman Dashboard</h1>
    <p>Haloo, <b><?= $_SESSION['fullname'] ?></b></p>
    <br>
    <h3>Selamat Datang di Dashboard Siswa</h3>
    <br>
    <a href="siswa/student.php">Tambah Biodata Siswa</a>
    <br>
    <a href="logout.php" onclick="return confirm"('Yakin Logout')">Logout</a>
</body>
</html>