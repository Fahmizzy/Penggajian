<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

$id_karyawan        = $_POST['id_karyawan'];

$bulan_tahun        = $_POST['bulan_tahun'];

$potongan_pinjaman  =
    $_POST['potongan_pinjaman'];

$gaji_bersih        =
    $_POST['gaji_bersih'];


$query = mysqli_query($conn, "

    INSERT INTO penggajian
    (
        id_karyawan,
        bulan_tahun,
        potongan_pinjaman,
        gaji_bersih
    )

    VALUES
    (
        '$id_karyawan',
        '$bulan_tahun',
        '$potongan_pinjaman',
        '$gaji_bersih'
    )

");

if ($query) {

    echo "
    <script>
        alert('Data penggajian berhasil disimpan');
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