<?php 
include '../koneksi.php';
$nama = $_POST['nama'];
$tanggal  = $_POST['tanggal'];
$nominal  = $_POST['nominal'];
$keterangan  = $_POST['keterangan'];
$status  = $_POST['status'];

mysqli_query($koneksi, "insert into hutang values (NULL,'$nama','$tanggal','$nominal','$keterangan', '$status')");
header("location:hutang.php?alert=berhasil");