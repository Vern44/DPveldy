<?php
include '../includes/koneksi.php';
include '../includes/header.php';
?>

<h3>Tambah Produk</h3>

<form method="POST" action="proses_tambah.php" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control" required>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>

</form>

<?php include '../includes/footer.php'; ?>