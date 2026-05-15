<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$tanggal  = $_POST['tanggal'];
$liter  = $_POST['liter'];
$jenis = $_POST['jenis'];
$bank  = $_POST['bank'];
$jenis = 'Pengeluaran';
$harga = $liter*10000;

$transaksi = mysqli_query($koneksi,"select * from solar where solar_id='$id'");
$t = mysqli_fetch_assoc($transaksi);
$bank_lama = $t['solar_bank'];

$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank_lama'");
$r = mysqli_fetch_assoc($rekening);

// Kembalikan nominal ke saldo bank lama

if($t['solar_jenis'] == "Pemasukan"){
	$kembalikan = $r['bank_saldo'] - $t['solar_harga'];
	mysqli_query($koneksi,"update bank set bank_saldo='$kembalikan' where bank_id='$bank_lama'");

}else if($t['solar_jenis'] == "Pengeluaran"){
	$kembalikan = $r['bank_saldo'] + $t['solar_harga'];
	mysqli_query($koneksi,"update bank set bank_saldo='$kembalikan' where bank_id='$bank_lama'");

}


if($jenis == "Pemasukan"){

	$rekening2 = mysqli_query($koneksi,"select * from bank where bank_id='$bank'");
	$rr = mysqli_fetch_assoc($rekening2);
	$saldo_sekarang = $rr['bank_saldo'];
	$total = $saldo_sekarang+$harga;
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank'");

}elseif($jenis == "Pengeluaran"){

	$rekening2 = mysqli_query($koneksi,"select * from bank where bank_id='$bank'");
	$rr = mysqli_fetch_assoc($rekening2);
	$saldo_sekarang = $rr['bank_saldo'];
	$total = $saldo_sekarang-$harga;
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank'");

}	
	mysqli_query($koneksi, "update solar set solar_tanggal='$tanggal', solar_liter='$liter', solar_harga='$harga', solar_jenis='$jenis', solar_bank='$bank' where solar_id='$id'");
	header("location:solar.php?alert=berhasilupdate");
