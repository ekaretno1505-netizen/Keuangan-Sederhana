<?php 
include '../koneksi.php';
$id  = $_GET['id'];

mysqli_query($koneksi, "delete from histori where histori_bank='$id'");

mysqli_query($koneksi, "delete from bank where bank_id='$id'");
header("location:bank.php?alert=berhasilhapus");