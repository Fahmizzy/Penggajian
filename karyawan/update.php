
<?php

require_once __DIR__ . "/../config/koneksi.php";

$id             = $_POST['id_karyawan'];
$nik            = $_POST['nik'];
$nama_karyawan  = $_POST['nama_karyawan'];
$id_jabatan     = $_POST['id_jabatan'];
$tgl_masuk      = $_POST['tgl_masuk'];

mysqli_query($conn, "

    UPDATE karyawan SET

    nik='$nik',
    nama_karyawan='$nama_karyawan',
    id_jabatan='$id_jabatan',
    tgl_masuk='$tgl_masuk'

    WHERE id_karyawan='$id'

");

echo "
<script>
    alert('Data berhasil diupdate');
    window.location='index.php';
</script>
";
?>