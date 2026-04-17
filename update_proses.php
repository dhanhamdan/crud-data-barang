<?php 
include "koneksi.php";

$id = $_POST['id'];
$nama  = $_POST['nama_barang'];
$harga = $_POST['harga_barang'];
$stok  = $_POST['stok'];

mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', harga_barang='$harga', stok='$stok' WHERE id='$id'");
header("location: index.php");

?>