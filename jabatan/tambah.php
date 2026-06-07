<?php
include "../template/header.php";
include "../template/sidebar.php";
?>

<h2>Tambah Jabatan</h2>
<hr>

<form action="simpan.php" method="POST">

    <div class="mb-3">
        <label>Nama Jabatan</label>

        <input type="text"
               name="nama_jabatan"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label>Gaji Pokok</label>

        <input type="number"
               name="gapok"
               class="form-control"
               min="0"
               required>
    </div>

    <div class="mb-3">
        <label>Tunjangan</label>

        <input type="number"
               name="tunjangan"
               class="form-control"
               min="0"
               required>
    </div>

    <button type="submit" class="btn btn-success">
        Simpan
    </button>

    <a href="index.php" class="btn btn-secondary">
        Kembali
    </a>

</form>

<?php
include "../template/footer.php";
?>