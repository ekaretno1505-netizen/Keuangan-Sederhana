<?php 
include '../koneksi.php';
$barang_id = $_POST['barang_id'];
$jenis  = $_POST['jenis'];
$nama  = $_POST['nama'];
$harga  = $_POST['harga'];
$satuan  = $_POST['satuan'];
$stok   = $_POST['stok'];
$tgl    = date("Y-m-d H:i");

mysqli_query($koneksi, "update barang set barang_jenis_id='$jenis', barang_nama='$nama', barang_harga='$harga', barang_satuan='$satuan', barang_stok='$stok', barang_tgl_update='$tgl' where barang_id='$barang_id'") or die(mysqli_error($koneksi));
header("location:barang.php?alert=berhasilupdate");