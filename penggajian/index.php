<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

include "../template/header.php";
include "../template/sidebar.php";

$karyawan = mysqli_query($conn, "

    SELECT
        karyawan.*,
        jabatan.nama_jabatan,
        jabatan.gapok,
        jabatan.tunjangan_makan

    FROM karyawan

    JOIN jabatan
    ON karyawan.id_jabatan =
       jabatan.id_jabatan

");

?>

<h2>Transaksi Penggajian</h2>
<hr>

<form action="simpan.php" method="POST">

    <!-- KARYAWAN -->
    <div class="mb-3">

        <label>Karyawan</label>

        <select name="id_karyawan"
            id="id_karyawan"
            class="form-control"
            required>

            <option value="">
                -- Pilih Karyawan --
            </option>

            <?php while ($k = mysqli_fetch_assoc($karyawan)) : ?>

                <option
                    value="<?= $k['id_karyawan']; ?>"

                    data-gapok="<?= $k['gapok']; ?>"

                    data-tunjangan="<?= $k['tunjangan_makan']; ?>">

                    <?= $k['nama_karyawan']; ?>

                </option>

            <?php endwhile; ?>

        </select>

    </div>


    <!-- BULAN TAHUN -->
    <div class="mb-3">

        <label>Bulan Tahun</label>

        <input type="text"
            name="bulan_tahun"
            class="form-control"
            placeholder="Contoh : Mei 2026"
            required>

    </div>


    <!-- GAJI POKOK -->
    <div class="mb-3">

        <label>Gaji Pokok</label>

        <input type="number"
            id="gapok"
            class="form-control"
            readonly>

    </div>


    <!-- TUNJANGAN -->
    <div class="mb-3">

        <label>Tunjangan Makan</label>

        <input type="number"
            id="tunjangan"
            class="form-control"
            readonly>

    </div>


    <!-- POTONGAN -->
    <div class="mb-3">

        <label>Potongan Pinjaman</label>

        <input type="number"
            name="potongan_pinjaman"
            class="form-control"
            value="0"
            required>

    </div>


    <!-- GAJI BERSIH -->
    <div class="mb-3">

        <label>Gaji Bersih</label>

        <input type="number"
            name="gaji_bersih"
            id="gaji_bersih"
            class="form-control"
            readonly>

    </div>


    <button type="submit"
        class="btn btn-success">

        Simpan

    </button>

</form>


<script>
    const karyawan =
        document.getElementById('id_karyawan');

    const gapok =
        document.getElementById('gapok');

    const tunjangan =
        document.getElementById('tunjangan');

    const potongan =
        document.querySelector(
            'input[name="potongan_pinjaman"]'
        );

    const gajiBersih =
        document.getElementById('gaji_bersih');

    function hitungGaji() {

        let g =
            parseInt(gapok.value || 0);

        let t =
            parseInt(tunjangan.value || 0);

        let p =
            parseInt(potongan.value || 0);

        gajiBersih.value =
            (g + t) - p;
    }

    karyawan.addEventListener('change', function() {

        let selected =
            this.options[this.selectedIndex];

        gapok.value =
            selected.getAttribute('data-gapok');

        tunjangan.value =
            selected.getAttribute('data-tunjangan');

        hitungGaji();
    });

    potongan.addEventListener(
        'input',
        hitungGaji
    );
</script>

<?php
include "../template/footer.php";
?>