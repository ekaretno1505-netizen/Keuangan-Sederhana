<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$tanggal  = $_POST['tanggal'];
$jenis  = $_POST['jenis'];
$nominal  = $_POST['nominal'];
$keterangan  = $_POST['keterangan'];
$bank  = $_POST['bank'];
$ref = $_POST['ref'];
$data = "Dana";

$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank'");
$r = mysqli_fetch_assoc($rekening);
$norek = $r['bank_nomor'];

$rand = rand();
$allowed =  array('jpg','jpeg','pdf');
$filename = $_FILES['trnfoto']['name'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);

$transaksi = mysqli_query($koneksi,"select * from dana where dana_id='$id'");
$t = mysqli_fetch_assoc($transaksi);
$bank_lama = $t['dana_bank'];

$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank'");
$r = mysqli_fetch_assoc($rekening);
$norek = $r['bank_nomor'];


$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank_lama'");
$r = mysqli_fetch_assoc($rekening);

$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank_lama'");
$r = mysqli_fetch_assoc($rekening);
// Kembalikan nominal ke saldo bank lama

if($t['dana_jenis'] == "Pemasukan"){
	$kembalikan = $r['bank_saldo'] - $t['dana_nominal'];
	mysqli_query($koneksi,"update bank set bank_saldo='$kembalikan' where bank_id='$bank_lama'");

}else if($t['dana_jenis'] == "Pengeluaran"){
	$kembalikan = $r['bank_saldo'] + $t['dana_nominal'];
	mysqli_query($koneksi,"update bank set bank_saldo='$kembalikan' where bank_id='$bank_lama'");

}


if($jenis == "Pemasukan"){

	$rekening2 = mysqli_query($koneksi,"select * from bank where bank_id='$bank'");
	$rr = mysqli_fetch_assoc($rekening2);
	$saldo_sekarang = $rr['bank_saldo'];
	$total = $saldo_sekarang+$nominal;
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank'");

}elseif($jenis == "Pengeluaran"){

	$rekening2 = mysqli_query($koneksi,"select * from bank where bank_id='$bank'");
	$rr = mysqli_fetch_assoc($rekening2);
	$saldo_sekarang = $rr['bank_saldo'];
	$total = $saldo_sekarang-$nominal;
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank'");

}	


if($filename == ""){
	mysqli_query($koneksi, "update dana set dana_ref='$ref', dana_tanggal='$tanggal', dana_jenis='$jenis', dana_nominal='$nominal', dana_keterangan='$keterangan', dana_bank='$bank' where dana_id='$id'") or die(mysqli_error($koneksi));
	mysqli_query($koneksi, "update histori set histori_bank='$norek', histori_tgl='$tanggal',histori_nominal='$nominal', histori_jenis='$jenis',  histori_data='$data' where histori_ref='$ref'") or die(mysqli_error($koneksi));
	header("location:dana.php?alert=berhasilupdate");
}else{
	$ext = pathinfo($filename, PATHINFO_EXTENSION);

	if(!in_array($ext,$allowed) ) {
		header("location:dana.php?alert=gagal");
	}else{
		move_uploaded_file($_FILES['trnfoto']['tmp_name'], '../gambar/bukti/'.$rand.'_'.$filename);
		$xgambar = $rand.'_'.$filename;
		mysqli_query($koneksi, "update histori set histori_bank='$norek', histori_tgl='$tanggal',histori_nominal='$nominal', histori_jenis='$jenis',  histori_data='$data', histori_foto='$xgambar' where histori_ref='$ref'")or die(mysqli_error($koneksi));
		mysqli_query($koneksi, "update dana set dana_ref='$ref', dana_tanggal='$tanggal', dana_jenis='$jenis', dana_nominal='$nominal', dana_keterangan='$keterangan', dana_foto='$xgambar', dana_bank='$bank' where dana_id='$id'");
		header("location:dana.php?alert=berhasilupdate");
	}
}

//mysqli_query($koneksi, "update dana set dana_tanggal='$tanggal', dana_jenis='$jenis', dana_kategori='$kategori', dana_nominal='$nominal', dana_keterangan='$keterangan','dana_foto='$xgambar', dana_bank='$bank' where dana_id='$id'");
//header("location:dana.php?alert=berhasilupdate");