<?php
include '../includes/koneksi.php';
if($_SESSION['role']!='user'){ header("Location: ../index.php"); exit(); }

$data=mysqli_query($conn,"SELECT * FROM products");
include '../includes/header.php';
?>

<h3>Katalog Produk</h3>
<div class="row">
<?php while($row=mysqli_fetch_assoc($data)): ?>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
            <img src="../uploads/<?= $row['gambar'] ?>" class="card-img-top" style="height:250px;object-fit:cover;">
            <div class="card-body text-center">
                <h5><?= $row['nama_produk'] ?></h5>
                <p class="text-danger fw-bold">Rp <?= number_format($row['harga'],0,',','.') ?></p>
                <a href="cart.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Tambah</a>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php include '../includes/footer.php'; ?>
