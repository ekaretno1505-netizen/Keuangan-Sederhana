<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$nomor  = $_POST['nomor'];
$nama  = $_POST['nama'];

mysqli_query($koneksi, "update supir set supir_nomor='$nomor', supir_nama='$nama' where supir_id='$id'") or die(mysqli_error($koneksi));
header("location:supir.php?alert=berhasilupdate");