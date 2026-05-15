<?php
include '../koneksi.php';
date_default_timezone_set('Asia/Makassar');
if(isset($_GET['add_to_cart'])){
  $p_barang =$_POST['p_barang'];
  $p_harga = $_POST['p_harga'];
  $p_jumlah = 1;
  $p_status ='Belum Lunas';
  $tanggal =date("Y-m-d h:i:s");

  $stoke = mysqli_query($koneksi,"select * from barang where barang_id='$p_barang'");
  $r = mysqli_fetch_assoc($stoke);
  
  $select_cart = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE p_barang = '$p_barang'");

  if(mysqli_num_rows($select_cart) > 0){
    header("location:transaksi.php?alert=gagal");
  }else{
   $insert_product = mysqli_query($koneksi, "INSERT INTO penjualan VALUES(null,'$p_barang', null ,'$p_jumlah','$p_harga','$p_status','$tanggal')");
   header("location:transaksi.php?alert=berhasi");
  }

}
?>