<?php 
include '../koneksi.php';
$id  = $_GET['id'];

$transaksi = mysqli_query($koneksi,"select * from dana where dana_id='$id'");
$t = mysqli_fetch_assoc($transaksi);
$bank_lama = $t['dana_bank'];

$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank_lama'");
$r = mysqli_fetch_assoc($rekening);

$jenis = $t['dana_jenis'];
$nominal = $t['dana_nominal'];
$ref = $t['dana_ref'];

if($jenis == "Pemasukan"){

	$saldo_sekarang = $r['bank_saldo'];
	$total = $saldo_sekarang-$nominal;
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank_lama'");

}elseif($jenis == "Pengeluaran"){

	$saldo_sekarang = $r['bank_saldo'];
	$total = $saldo_sekarang+$nominal;
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank_lama'");

}	


unlink("../gambar/bukti".$t['dana_foto']);
	
mysqli_query($koneksi, "delete from histori where histori_ref='$ref'");
mysqli_query($koneksi, "delete from dana where dana_id='$id'");
header("location:dana.php?alert=gagalhapus");
?>