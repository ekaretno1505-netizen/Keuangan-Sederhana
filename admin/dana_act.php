<?php 
include '../koneksi.php';
$tanggal  = $_POST['tanggal'];
$jenis  = $_POST['jenis'];
$nominal  = $_POST['nominal'];
$keterangan  = $_POST['keterangan'];
$bank  = $_POST['bank'];
$ref = $_POST['ref'];
$data = "Dana";

$rand = rand();
$allowed =  array('jpg','jpeg','pdf');
$filename = $_FILES['trnfoto']['name'];

$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank'");
$r = mysqli_fetch_assoc($rekening);
$norek = $r['bank_nomor'];

if($jenis == "Pemasukan"){

	$saldo_sekarang = $r['bank_saldo'];
	$total = $saldo_sekarang+$nominal;
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank'");

}elseif($jenis == "Pengeluaran"){

	$saldo_sekarang = $r['bank_saldo'];
	$total = $saldo_sekarang-$nominal;
	mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank'");

}

if($filename == ""){
	mysqli_query($koneksi, "insert into dana values (NULL,'$ref','$tanggal','$jenis','$nominal','$keterangan','','$bank')")or die(mysqli_error($koneksi));
	mysqli_query($koneksi, "insert into histori values (NULL,'$norek','$tanggal','$nominal','$jenis','$data', '$ref')")or die(mysqli_error($koneksi));
	header("location:dana.php?alert=berhasil");
}else{
	$ext = pathinfo($filename, PATHINFO_EXTENSION);

	if(!in_array($ext,$allowed) ) {
		header("location:dana.php?alert=gagal");
	}else{
		move_uploaded_file($_FILES['trnfoto']['tmp_name'], '../gambar/bukti/'.$rand.'_'.$filename);
		$file_gambar = $rand.'_'.$filename;
		mysqli_query($koneksi, "insert into dana values (NULL,'$ref','$tanggal','$jenis','$nominal','$keterangan','$file_gambar','$bank')");
		mysqli_query($koneksi, "insert into histori values (NULL,'$norek','$tanggal','$nominal','$jenis','$data', '$ref')")or die(mysqli_error($koneksi));
		header("location:dana.php?alert=berhasil");
	}
}

// mysqli_query($koneksi, "insert into dana values (NULL,'$tanggal','$jenis','$nominal','$keterangan','$bank')")or die(mysqli_error($koneksi));
// header("location:dana.php");