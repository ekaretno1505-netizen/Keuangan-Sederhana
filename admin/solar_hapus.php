<?php 
include '../koneksi.php';
$id  = $_GET['id'];


$transaksi = mysqli_query($koneksi,"select * from solar where solar_id='$id'");
$t = mysqli_fetch_assoc($transaksi);
$bank_lama = $t['solar_bank'];

$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank_lama'");
$r = mysqli_fetch_assoc($rekening);


if($t['solar_jenis'] == "Pemasukan"){

	$saldo_sekarang = $r['bank_saldo'];
	$total = $saldo_sekarang-$t['solar_harga'];
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank_lama'");

}elseif($t['solar_jenis'] == "Pengeluaran"){

	$saldo_sekarang = $r['bank_saldo'];
	$total = $saldo_sekarang+$t['solar_harga'];
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank_lama'");

}	
mysqli_query($koneksi, "delete from solar where solar_id='$id'");
header("location:solar.php?alert=berhasilhapus");