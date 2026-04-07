<?php
include '../includes/koneksi.php';

$nama  = $_POST['nama'];
$harga = $_POST['harga'];
$stok  = $_POST['stok'];

// upload gambar
$gambar = $_FILES['gambar']['name'];
$tmp    = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp, "../uploads/" . $gambar);

// simpan ke database
mysqli_query($conn, "INSERT INTO products 
(nama_produk, harga, stok, gambar) 
VALUES ('$nama','$harga','$stok','$gambar')");

header("Location: dashboard.php");
exit();
?>