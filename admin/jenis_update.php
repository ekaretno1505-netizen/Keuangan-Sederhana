<?php 
include '../koneksi.php';
date_default_timezone_set('Asia/Makassar');
$id  = $_POST['id'];
$jenis  = $_POST['jenis'];
$tgl    = date("Y-m-d");

mysqli_query($koneksi, "update jenis set jenis_nama='$jenis', jenis_tgl_input='$tgl' where jenis_id='$id'") or die(mysqli_error($koneksi));
header("location:jenis.php?alert=berhasilupdate");