<?php 
include '../koneksi.php';
$id  = $_GET['id'];

mysqli_query($koneksi, "delete from penjualan where p_id='$id'");
header("location:transaksi.php?alert=berhasilhapus");