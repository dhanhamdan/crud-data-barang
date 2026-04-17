<?php 
include "koneksi.php";

$nama = $_POST['nama_barang'];
$harga = $_POST['harga_barang'];
$stok = $_POST['stok'];

mysqli_query($koneksi, "INSERT INTO barang VALUES('','$nama','$harga','$stok')");
header("location: index.php");



?>