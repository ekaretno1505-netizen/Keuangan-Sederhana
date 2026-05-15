<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$nama = $_POST['nama'];
$tanggal  = $_POST['tanggal'];
$nominal  = $_POST['nominal'];
$keterangan  = $_POST['keterangan'];
$status  = $_POST['status'];

mysqli_query($koneksi, "update hutang set  hutang_nama='$nama',hutang_tanggal='$tanggal', hutang_nominal='$nominal', hutang_keterangan='$keterangan', hutang_status='$status' where hutang_id='$id'");
header("location:hutang.php?alert=berhasilupdate");