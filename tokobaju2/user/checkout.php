<?php
include '../includes/koneksi.php';

$total = 0;

foreach($_SESSION['cart'] as $id) {
    $data = mysqli_query($conn, "SELECT harga FROM products WHERE id='$id'");
    $p = mysqli_fetch_assoc($data);
    $total += $p['harga'];
}

$user_id = $_SESSION['user_id'];

mysqli_query($conn, "INSERT INTO orders (user_id,total,alamat)
VALUES ('$user_id','$total','Alamat User')");

unset($_SESSION['cart']);

echo "Pesanan berhasil dibuat!";
?>
