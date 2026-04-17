<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location:../login.php");
    exit();
}
include "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["nis"])) {
        $nis = $_POST["nis"];
        $nama_siswa = $_POST["nama_siswa"];
        $jk = $_POST["jk"];
        $kelas = $_POST["kelas"];
        $ttl = $_POST["ttl"];

        $sql = "UPDATE tbl_student SET nama_siswa='$nama_siswa', jk='$jk', kelas='$kelas', ttl='$ttl' WHERE nis='$nis'";

        $result = mysqli_query($koneksi, $sql);
        if ($result) {
            echo "<script>
            alert('Update databerhasil!');
            window.location.href = 'student.php';
            </script>";
        } else {
            echo "<script>
            alert('Update data gagal!');
            window.location.href = 'edit.php';
            </script>";
        }
    }
}
?>