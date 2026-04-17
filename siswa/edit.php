<?php
session_start();
if(!isset($_SESSION["username"])) {
    header("Location:../login.php");
    exit();
}
include "../config/koneksi.php";

if (isset($_GET["nis"])) {
    $nis = $_GET['nis'];
    $sql = "SELECT * FROM tbl_student WHERE nis='$nis'";
    $result = $koneksi -> query($sql);
    $row = mysqli_fetch_object($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Update Siswa</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="nis" value=" <?= $row->nis; ?> ">
        
        <label for="nis">NIS:</label>
        <input type="number" name="nis" id="nis" value="<?= $row->nis; ?>" disabled>
        <br>

        <label for="nama_siswa">Nama Siswa:</label>
        <input type="text" name="nama_siswa" id="nama_siswa" value="<?= $row->nama_siswa; ?>" placeholder="Masukan Nama" required>
        <br>

        <label for="jk">Jenis Kelamin:</label>
        <select name="jk" id="jk" required>
            <option value="Laki-laki" <?= $row->jk == "Laki-laki" ?>> Laki-Laki</option>
            <option value="Perempuan" <?= $row->jk == "Perempuan" ?>> Perempuan</option>
        </select>
        <br>
        
        <label for="kelas">Kelas:</label>
        <input type="text" name="kelas" id="kelas" value="<?= $row->kelas ?>" placeholder="Masukan Kelas" required>
        <br>

        <label for="ttl">Tanggal Lahir:</label>
        <input type="date" name="ttl" id="ttl" value="<?= $row->ttl ?>" placeholder="Masukan Tanggal Lahir" required>
        <br>

        <input type="submit" value="Update Siswa">
        <br><br>
        <a href="student.php" class="aksi-button">Kembali</a>
    </form>
</body>
</html>