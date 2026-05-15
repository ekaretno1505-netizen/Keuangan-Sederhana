<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$nama  = $_POST['nama'];
$pemilik  = $_POST['pemilik'];
$nomor  = $_POST['nomor'];
$saldo  = $_POST['saldo'];
$tgl_buat  = date('Y-m-d h:s');
$jenis = "Saldo Awal";
$data = "Bank";

$cekdulu= "select * from bank where bank_nomor='$_POST[nomor]'";
$prosescek= mysqli_query($koneksi, $cekdulu);
    if (mysqli_num_rows($prosescek)>0) { //proses mengingatkan data sudah ada
        header("location:bank.php?alert=gagal");
    }
    else{
        mysqli_query($koneksi, "insert into bank values (NULL,'$nama','$pemilik','$nomor','$saldo', '$tgl_buat')");
        mysqli_query($koneksi, "insert into histori values (NULL,'$nomor','$tgl_buat','$saldo','$jenis','$data','')")or die(mysqli_error($koneksi));
        header("location:bank.php?alert=berhasil");
    }