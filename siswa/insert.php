<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location:../login.php");
    exit();
}
include "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nis'])) {
        $nis = $_POST["nis"];
        $nama_siswa = $_POST["nama_siswa"];
        $jk = $_POST["jk"];
        $kelas = $_POST["kelas"];
        $ttl = $_POST["ttl"];

        $cek = mysqli_num_rows(mysqli_query
        ($koneksi,"SELECT * FROM tbl_student WHERE nis='$nis'"));
        if($cek > 0) {
            echo "<script>
            alert('Nis sudah ada!');
            window.location.href = 'create.php';
            </script>";

        } else {
            mysqli_query($koneksi, "INSERT INTO tbl_student (nis, nama_siswa, jk, kelas, ttl)
            VALUES ('$nis', '$nama_siswa', '$jk', '$kelas', '$ttl')");
            echo "<script>
            alert('berhasil ditambahkan!');
            window.location.href = 'student.php';
            </script>";
        }
    }
}
?>