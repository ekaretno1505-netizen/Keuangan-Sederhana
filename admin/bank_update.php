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

    mysqli_query($koneksi, "update bank set bank_nama='$nama', bank_pemilik='$pemilik', bank_nomor='$nomor', bank_saldo='$saldo' where bank_id='$id'") or die(mysqli_error($koneksi));
    mysqli_query($koneksi, "delete from histori where histori_jenis='$jenis'");
    mysqli_query($koneksi, "insert into histori values (NULL,'$nomor','$tgl_buat','$saldo','$jenis','$data','')")or die(mysqli_error($koneksi));

    header("location:bank.php?alert=berhasilupdate");

?>