<?php 
include '../koneksi.php';
date_default_timezone_set('Asia/Makassar');
$barang_id = $_POST['barang_id'];
$jenis  = $_POST['jenis'];
$nama  = $_POST['nama'];
$harga  = $_POST['harga'];
$satuan  = $_POST['satuan'];
$stok   = $_POST['stok'];
$tgl    = date("Y-m-d H:i");

$cekdulu= "select * from barang where barang_nama='$_POST[nama]'";
$prosescek= mysqli_query($koneksi, $cekdulu);
    if (mysqli_num_rows($prosescek)>0) { //proses mengingatkan data sudah ada
        $transaksi = mysqli_query($koneksi,"select * from barang where barang_nama='$nama'");
        $t = mysqli_fetch_assoc($transaksi);
        $hasil = $t['barang_stok'];

        $restok = $stok + $hasil;

        mysqli_query($koneksi, "update barang set barang_stok='$restok' where barang_nama='$nama'") or die(mysqli_error($koneksi));
        header("location:barang.php?alert=berhasilupdate");
    }
    else{
        mysqli_query($koneksi, "insert into barang values ('$barang_id','$jenis','$nama', '$harga', '$satuan', '$stok', '$tgl', NULL)")or die(mysqli_error($koneksi));
        header("location:barang.php?alert=berhasil");
    }