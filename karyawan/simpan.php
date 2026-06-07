<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

$nik            = $_POST['nik'];
$nama_karyawan  = $_POST['nama_karyawan'];
$id_jabatan     = $_POST['id_jabatan'];
$tgl_masuk      = $_POST['tgl_masuk'];

$query = mysqli_query($conn, "

    INSERT INTO karyawan
    (
        nik,
        nama_karyawan,
        id_jabatan,
        tgl_masuk
    )

    VALUES
    (
        '$nik',
        '$nama_karyawan',
        '$id_jabatan',
        '$tgl_masuk'
    )

");

if ($query) {

    echo "
    <script>
        alert('Data berhasil disimpan');
        window.location='index.php';
    </script>
    ";
} else {

    echo "
    <script>
        alert('Data gagal disimpan');
        window.history.back();
    </script>
    ";
}
?>