<?php
require_once __DIR__ . "/../config/koneksi.php";

$nama_jabatan = $_POST['nama_jabatan'];
$gapok = $_POST['gapok'];
$tunjangan = $_POST['tunjangan'];

// validasi angka tidak boleh minus
if ($gapok < 0 || $tunjangan < 0) {

    echo "
        <script>
            alert('Gaji dan tunjangan tidak boleh minus!');
            window.history.back();
        </script>
    ";

    exit;
}

// simpan data
$query = mysqli_query(
    $conn,
    "INSERT INTO jabatan
    (nama_jabatan, gapok, tunjangan)
    VALUES
    ('$nama_jabatan','$gapok','$tunjangan')"
);

if ($query) {

    echo "
        <script>
            alert('Data jabatan berhasil disimpan');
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