<?php 
include '../koneksi.php';
$id  = $_GET['id'];


$transaksi = mysqli_query($koneksi,"select * from ppsupir where ppsupir_id='$id'");
$t = mysqli_fetch_assoc($transaksi);
$bank_lama = $t['ppsupir_bank'];
$ref = $t['ppsupir_ref'];

$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank_lama'");
$r = mysqli_fetch_assoc($rekening);
$id_bank = $t['bank_id'];


if($t['ppsupir_jenis'] == "Pendapatan"){

	$saldo_sekarang = $r['bank_saldo'];
	$total = $saldo_sekarang-$t['ppsupir_nominal'];
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank_lama'");

}elseif($t['ppsupir_jenis'] == "Pengeluaran"){

	$saldo_sekarang = $r['bank_saldo'];
	$total = $saldo_sekarang+$t['ppsupir_nominal'];
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank_lama'");

}	
unlink("../gambar/bukti".$t['dana_foto']);
	
mysqli_query($koneksi, "delete from ppsupir where ppsupir_id='$id'");
	
mysqli_query($koneksi, "delete from histori where histori_ref='$ref'");
header("location:ppsupir.php?alert=berhasilhapus");