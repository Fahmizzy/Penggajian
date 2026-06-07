<?php
require_once __DIR__ . "/../config/koneksi.php";

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM karyawan
     WHERE id_karyawan='$id'"
);

echo "
<script>
    alert('Data berhasil dihapus');
    window.location='index.php';
</script>
";
