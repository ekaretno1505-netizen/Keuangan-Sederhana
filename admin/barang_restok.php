<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$restok  = $_POST['restok'];

$transaksi = mysqli_query($koneksi,"select * from barang where barang_id='$id'");
$t = mysqli_fetch_assoc($transaksi);
$hasil = $t['barang_stok'];

$stok = $restok + $hasil;

mysqli_query($koneksi, "update barang set barang_stok='$stok' where barang_id='$id'") or die(mysqli_error($koneksi));
header("location:barang.php?alert=berhasilupdate");