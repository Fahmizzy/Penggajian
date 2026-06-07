<?php
require_once __DIR__ . "/../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$data = mysqli_query($conn, "SELECT * FROM jabatan");
?>

<h2>Data Jabatan</h2>
<hr>

<a href="tambah.php" class="btn btn-primary mb-3">
    Tambah Jabatan
</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Jabatan</th>
            <th>Gaji Pokok</th>
            <th>Tunjangan Makan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($data)) :
        ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama_jabatan']; ?></td>
                <td>
                    Rp <?= number_format($row['gapok'], 0, ',', '.'); ?>
                </td>
                <td>
                    Rp <?= number_format($row['tunjangan_makan'], 0, ',', '.'); ?>
                </td>

                <td>
                    <a href="edit.php?id=<?= $row['id_jabatan']; ?>"
                        class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="hapus.php?id=<?= $row['id_jabatan']; ?>"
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