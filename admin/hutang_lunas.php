<?php 
include '../koneksi.php';
$id  = $_GET['id'];
$status  = 'Lunas';

mysqli_query($koneksi, "update hutang set hutang_status='$status' where hutang_id='$id'");
header("location:hutang.php?alert=berhasilupdate");