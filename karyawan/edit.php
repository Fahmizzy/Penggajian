<?php

require_once __DIR__ . "/../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM karyawan
     WHERE id_karyawan='$id'"
);

$d = mysqli_fetch_assoc($data);

$jabatan = mysqli_query(
    $conn,
    "SELECT * FROM jabatan"
);
