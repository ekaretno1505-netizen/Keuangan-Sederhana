<?php 
include '../koneksi.php';
date_default_timezone_set('Asia/Makassar');
$jenis  = $_POST['jenis'];
$tgl    = date("Y-m-d");


$cekdulu= "select * from jenis where jenis_nama='$_POST[jenis]'";
$prosescek= mysqli_query($koneksi, $cekdulu);
    if (mysqli_num_rows($prosescek)>0) { //proses mengingatkan data sudah ada
        header("location:jenis.php?alert=gagal");
    }
    else{
        mysqli_query($koneksi, "insert into jenis values (NULL,'$jenis','$tgl')");
        header("location:jenis.php?alert=berhasil");
    }