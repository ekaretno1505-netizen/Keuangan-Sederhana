<?php
include '../koneksi.php';
date_default_timezone_set('Asia/Makassar');
if(isset($_GET['update_keranjang'])){
    $p_id = $_POST['p_id'];
    $p_jumlah = $_POST['p_jumlah'];
    $p_barang = $_POST['p_barang'];
    
    $transaksi = mysqli_query($koneksi,"select * from barang where barang_id='$p_barang'");
    $t = mysqli_fetch_assoc($transaksi);
    $stok= $t['barang_stok'];
        if ($stok < $p_jumlah) {
           header ("location:transaksi.php?alert=gagal");
        }else{
            $p_subtotal = $t['barang_harga'] * $p_jumlah;
            mysqli_query($koneksi, "update penjualan set p_jumlah='$p_jumlah', p_subtotal='$p_subtotal' where p_id='$p_id'") or die(mysqli_error($koneksi));
            header("location:transaksi.php?alert=berhasilupdate");
        }
  }
  
  
if(empty($_GET['update_nota_keranjang'] =='yes')){
    $p_nota = $_POST['p_nota'];
    $p_supir = $_POST['p_supir'];
    $p_total = $_POST['p_total'];
    $p_tgl    = date("Y-m-d H:i");

    mysqli_query($koneksi, "update penjualan SET p_nota='$p_nota',p_supir='$p_supir',p_total='$p_total', p_tgl='$p_tgl'") or die(mysqli_error($koneksi));
    header("location:transaksi.php?alert=berhasilupdate");
    }
?> 