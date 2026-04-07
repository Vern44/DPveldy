<?php
include '../includes/koneksi.php';

// proteksi admin
if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

// 🔥 INI YANG KURANG
$data = mysqli_query($conn, "SELECT * FROM products");

include '../includes/header.php';
?>

<h3>Dashboard Admin</h3>

<a href="tambah_produk.php" class="btn btn-primary mb-3">+ Tambah Produk</a>

<table class="table table-striped">
<tr>
    <th>Nama</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $row['nama_produk'] ?></td>
<td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
<td><?= $row['stok'] ?></td>
<td>
    <a href="edit_produk.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="hapus_produk.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin hapus?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>