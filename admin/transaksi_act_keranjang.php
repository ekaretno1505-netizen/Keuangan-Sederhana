<?php
include '../koneksi.php';
date_default_timezone_set('Asia/Makassar');
if(isset($_GET['add_to_cart'])){
  $p_barang =$_POST['p_barang'];
  $p_harga = $_POST['p_harga'];
  $p_jumlah = 1;
  $tgl = date("j F Y, H:i");

  $hitung = mysqli_query($koneksi,"select * from barang where barang_id='$p_barang'");
  $r = mysqli_fetch_assoc($hitung);
  $harga = $r['barang_harga'];
	$subtotal = $p_jumlah*$harga;


  $select_cart = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE p_barang = '$p_barang'");

  if(mysqli_num_rows($select_cart) > 0){
    header("location:transaksi.php?alert=gagal");
  }else{
     $insert_product = mysqli_query($koneksi, "INSERT INTO penjualan VALUES (null, null,'$p_barang' , null,'$p_jumlah','$p_harga', '$subtotal',null,'$tgl')");
     header("location:transaksi.php?alert=berhasil");
  }
}