<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location:../login");
    exit();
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
    <h2>Tambah Siswa</h2>
    <form action="insert.php" method="POST">
        <label for="nis">NIS:</label>
        <input type="number" name="nis" id="nis" placeholder="Masukan NIS" required>
        <br>

        <label for="nama_siswa">Nama Siswa:</label>
        <input type="text" name="nama_siswa" id="nama_siswa" placeholder="Masukan Nama" required>
        <br>

        <label for="jk">Jenis Kelamin:</label>
        <select name="jk" id="jk">
            <option value="Laki-laki">Laki-Laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
        <br>

        <label for="kelas">Kelas:</label>
        <input type="text" name="kelas" id="kelas" placeholder="Masukan Kelas" required>
        <br>

        <label for="ttl">Tanggal Lahir:</label>
        <input type="date" name="ttl" id="ttl" placeholder="Masukan Tanggal Lahir" required>
        <br>

        <input type="submit" value="Tambah Siswa">
        <br><br>
        <a href="student.php" class="aksi-button">Kembali</a>
    </form>
</body>
</html>