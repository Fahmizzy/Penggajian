<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

include "../template/header.php";
include "../template/sidebar.php";

$jabatan = mysqli_query(
    $conn,
    "SELECT * FROM jabatan"
);
?>

<h2>Tambah Karyawan</h2>
<hr>

<form action="simpan.php" method="POST">

    <div class="mb-3">

        <label>NIK</label>

        <input type="text"
            name="nik"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label>Nama Karyawan</label>

        <input type="text"
            name="nama_karyawan"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label>Jabatan</label>

        <select name="id_jabatan"
            class="form-control"
            required>

            <option value="">
                -- Pilih Jabatan --
            </option>

            <?php while ($j = mysqli_fetch_assoc($jabatan)) : ?>

                <option value="<?= $j['id_jabatan']; ?>">

                    <?= $j['nama_jabatan']; ?>

                </option>

            <?php endwhile; ?>

        </select>

    </div>

    <div class="mb-3">

        <label>Tanggal Masuk</label>

        <input type="date"
            name="tgl_masuk"
            class="form-control"
            required>

    </div>

    <button type="submit"
        class="btn btn-success">

        Simpan

    </button>

    <a href="index.php"
        class="btn btn-secondary">

        Kembali

    </a>

</form>

<?php
include "../template/footer.php";
?>