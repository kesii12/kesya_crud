<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['fullname'])) {
    header("Location: ../login.php");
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
    <a href="../halaman_dashboard.php"></a>
    <span>Manajemen data siswa</span>
    <span class="username">Hello, <?= $_SESSION['fullname'] ?></span>
    <a href="../logout.php">Logout</a>

    <h2>Data Siswa TB</h2>
    <a href="create.php">Tambah</a>

    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Jenis Kelamin</th>
                <th>Kelas</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $sql = "SELECT * FROM tbl_student";
            $result = mysqli_query($koneksi, $sql);
            while ($row = mysqli_fetch_object($result)) {
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row->nis ?></td>
                <td><?= $row->nama_siswa ?></td>
                <td><?= $row->jk ?></td>
                <td><?= $row->kelas ?></td>
                <td><?= $row->ttl ?></td>
                <td class="aksi-button">
                    <a href="edit.php"?nis=<?= $row->nis ?>" class="edit-btn">Edit</a>
                    <a href="delete.php"?nis=<?= $row->nis ?>" class="delete-btn"
                        onclick="return confirm('apakah yakin data di hapus?')">Delete</a>
                </td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
    <a href="../halaman_dashboard.php" class="aksi-button">Kembali</a>
</body>
</html>