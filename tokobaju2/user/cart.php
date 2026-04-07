<?php
include '../includes/koneksi.php';
if(isset($_GET['id'])) $_SESSION['cart'][]=$_GET['id'];

include '../includes/header.php';

$total=0;
?>

<h3>Keranjang</h3>
<table class="table table-bordered">
<tr><th>Produk</th><th>Harga</th></tr>

<?php
if(!empty($_SESSION['cart'])){
foreach($_SESSION['cart'] as $id){
$data=mysqli_query($conn,"SELECT * FROM products WHERE id='$id'");
$p=mysqli_fetch_assoc($data);
$total+=$p['harga'];
?>
<tr>
<td><?= $p['nama_produk'] ?></td>
<td>Rp <?= number_format($p['harga'],0,',','.') ?></td>
</tr>
<?php }} ?>
</table>

<h4>Total: Rp <?= number_format($total,0,',','.') ?></h4>
<a href="checkout.php" class="btn btn-success">Checkout</a>

<?php include '../includes/footer.php'; ?>
