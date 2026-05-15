<?php 
include '../koneksi.php';
$id  = $_GET['id'];
$status  = 'Lunas';

mysqli_query($koneksi, "update piutang set piutang_status='$status' where piutang_id='$id'");
header("location:piutang.php?alert=berhasilupdate");