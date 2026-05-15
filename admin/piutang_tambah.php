<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$tambah = $_POST['tambah'];

$transaksi = mysqli_query($koneksi,"select * from piutang where piutang_id='$id'");
$t = mysqli_fetch_assoc($transaksi);
$hasil = $t['piutang_nominal'];

$nambah = $tambah + $hasil;

mysqli_query($koneksi, "update piutang set piutang_nominal='$nambah' where piutang_id='$id'") or die(mysqli_error($koneksi));
header("location:piutang.php?alert=berhasilupdate");