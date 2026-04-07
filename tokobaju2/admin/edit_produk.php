<?php
include '../includes/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$p = mysqli_fetch_assoc($data);

include '../includes/header.php';
?>

<h3>Edit Produk</h3>

<form method="POST" action="update_produk.php">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama" class="form-control" value="<?= $p['nama_produk'] ?>">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="<?= $p['harga'] ?>">
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" value="<?= $p['stok'] ?>">
    </div>

    <button class="btn btn-success">Update</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</form>

<?php include '../includes/footer.php'; ?>