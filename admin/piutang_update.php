<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$nama = $_POST['nama'];
$tanggal  = $_POST['tanggal'];
$nominal  = $_POST['nominal'];
$keterangan  = $_POST['keterangan'];
$status  = $_POST['status'];

mysqli_query($koneksi, "update piutang set  piutang_nama='$nama',piutang_tanggal='$tanggal', piutang_nominal='$nominal', piutang_keterangan='$keterangan', piutang_status='$status' where piutang_id='$id'");
header("location:piutang.php?alert=berhasilupdate");