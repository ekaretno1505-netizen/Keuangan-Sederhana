<?php 
include '../koneksi.php';
$id  = $_GET['id'];

mysqli_query($koneksi, "delete from ppsupir where ppsupir_supir='$id'");
mysqli_query($koneksi, "delete from supir where supir_id='$id'");
header("location:bank.php?alert=berhasilhapus");