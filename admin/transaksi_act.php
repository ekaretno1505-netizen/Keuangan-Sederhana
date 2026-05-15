<?php
include '../koneksi.php';
date_default_timezone_set('Asia/Makassar');


if(isset($_POST['order_btn'])){
   $today = date("Ymd");
   $p_barang = $_POST['p_barang'];
   $p_supir = $_POST['p_supir'];
   $p_jumlah = $_POST['p_jumlah'];
   $p_total = $_POST['p_total'];
   $p_status = $_POST['p_status'];
   $tgl = date("j F Y, H:i");

    $query = "SELECT max(n_nota) AS last FROM nota WHERE n_nota LIKE '$today%'";
    $hasil = mysql_query($query);
    $data  = mysql_fetch_array($hasil);
    $lastNoTransaksi = $data['last'];
    
    // baca nomor urut transaksi dari id transaksi terakhir 
    $lastNoUrut = substr($lastNoTransaksi, 8, 4); 
    
    // nomor urut ditambah 1
    $nextNoUrut = $lastNoUrut + 1;
    
    // membuat format nomor transaksi berikutnya
    $nextNoTransaksi = $today.sprintf('%04s', $nextNoUrut);

   $total_product = implode(', ',$product_name);
   $detail_query2 = mysqli_query($koneksi,"update barang set barang_stok='$product_stok' where barang_id='$p_barang'") or die('query failed');
   $detail_query = mysqli_query($koneksi, "INSERT INTO nota (n_nota, n_barang, n_supir, n_jumlah, n_total, n_status, tgl) VALUES('$nextNoTransaksi','$p_barang','$p_supir','$p_jumlah','$price_total','$p_status','$p_tgl')") or die('query failed');
   header("location:transaksi.php?alert=berhasil");

}

?>