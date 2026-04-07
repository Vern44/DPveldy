<?php
$conn = mysqli_connect("localhost", "root", "", "db_jualbaju");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

session_start();
?>
