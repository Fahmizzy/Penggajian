<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

include "../template/header.php";
include "../template/sidebar.php";

$query = mysqli_query($conn, "

    SELECT
        karyawan.*,
        jabatan.nama_jabatan

    FROM karyawan

    JOIN jabatan
    ON karyawan.id_jabatan =
       jabatan.id_jabatan

");

?>

<h2>Data Karyawan</h2>
<hr>

<a href="tambah.php"
    class="btn btn-primary mb-3">

    Tambah Karyawan

</a>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>NIK</th>
            <th>Nama Karyawan</th>
            <th>Jabatan</th>
            <th>Tanggal Masuk</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

        <?php
        $no = 1;

        while ($row = mysqli_fetch_assoc($query)) :
        ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= $row['nik']; ?></td>

                <td><?= $row['nama_karyawan']; ?></td>

                <td><?= $row['nama_jabatan']; ?></td>

                <td><?= $row['tgl_masuk']; ?></td>

                <td>

                    <a href="edit.php?id=<?= $row['id_karyawan']; ?>"
                        class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <a href="hapus.php?id=<?= $row['id_karyawan']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data?')">

                        Hapus

                    </a>

                </td>

            </tr>

        <?php endwhile; ?>

    </tbody>

</table>

<?php
include "../template/footer.php";
?>