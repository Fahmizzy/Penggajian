<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once "config/koneksi.php";

include "template/header.php";
include "template/sidebar.php";


// =============================
// TOTAL JABATAN
// =============================

$q_jabatan = mysqli_query(
    $conn,
    "SELECT * FROM jabatan"
);

$total_jabatan =
    mysqli_num_rows($q_jabatan);


// =============================
// TOTAL KARYAWAN
// =============================

$q_karyawan = mysqli_query(
    $conn,
    "SELECT * FROM karyawan"
);

$total_karyawan =
    mysqli_num_rows($q_karyawan);


// =============================
// TOTAL PINJAMAN AKTIF
// =============================

$q_pinjaman = mysqli_query(
    $conn,
    "SELECT * FROM pinjaman
     WHERE status='Aktif'"
);

$total_pinjaman =
    mysqli_num_rows($q_pinjaman);

// =============================
// TOTAL PENGGAJIAN
// =============================

$q_penggajian = mysqli_query(
    $conn,
    "SELECT * FROM penggajian"
);

$total_penggajian =
    mysqli_num_rows($q_penggajian);
?>

<div class="container-fluid">
    <h2 class="mb-4">
        Dashboard Penggajian
    </h2>

    <div class="row">

        <!-- TOTAL JABATAN -->
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h5>Total Jabatan</h5>
                    <h2>
                        <?= $total_jabatan; ?>
                    </h2>
                </div>
            </div>
        </div>


        <!-- TOTAL KARYAWAN -->
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h5>Total Karyawan</h5>
                    <h2>
                        <?= $total_karyawan; ?>
                    </h2>
                </div>
            </div>
        </div>


        <!-- TOTAL PINJAMAN -->
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h5>Pinjaman Aktif</h5>
                    <h2>
                        <?= $total_pinjaman; ?>
                    </h2>
                </div>
            </div>
        </div>

        <!-- TOTAL PENGGAJIAN -->
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h5>Total Penggajian</h5>
                    <h2>
                        <?= $total_penggajian; ?>
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL DATA KARYAWAN TERBARU -->

    <div class="card shadow mt-4">
        <div class="card-header">
            Data Karyawan Terbaru
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Tanggal Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $no = 1;
                    $data = mysqli_query($conn, "

                    SELECT
                        karyawan.*,
                        jabatan.nama_jabatan

                    FROM karyawan

                    JOIN jabatan
                    ON karyawan.id_jabatan =
                       jabatan.id_jabatan

                    ORDER BY id_karyawan DESC
                    LIMIT 5
                ");

                    while ($d = mysqli_fetch_assoc($data)) :
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['nik']; ?></td>
                            <td><?= $d['nama_karyawan']; ?></td>
                            <td><?= $d['nama_jabatan']; ?></td>
                            <td><?= $d['tgl_masuk']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include "template/footer.php";
?>