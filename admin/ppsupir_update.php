<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$tanggal  = $_POST['tanggal'];
$nama  = $_POST['nama'];
$jenis  = $_POST['jenis'];
$nominal  = $_POST['nominal'];
$keterangan  = $_POST['keterangan'];
$data = "Supir";

$rand = rand();
$allowed =  array('jpg','jpeg','pdf');
$filename = $_FILES['trnfoto']['name'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);

$gaji=$nominal*0.25;
$hg=$nominal-$gaji;

if($filename == "" && $jenis == "Pendapatan"){
	if (($_POST['nominal']) == $nominal) {
		mysqli_query($koneksi, "update ppsupir set ppsupir_tanggal='$tanggal', ppsupir_jenis='$jenis', ppsupir_keterangan='$keterangan', ppsupir_supir='$nama' where ppsupir_id='$id'") or die(mysqli_error($koneksi));
		header("location:ppsupir.php?alert=berhasilupdate");
	}
	else{
		mysqli_query($koneksi, "update ppsupir set ppsupir_tanggal='$tanggal', ppsupir_jenis='$jenis', ppsupir_nominal='$hg', ppsupir_gaji='$gaji', ppsupir_keterangan='$keterangan', ppsupir_supir='$nama' where ppsupir_id='$id'") or die(mysqli_error($koneksi));
		header("location:ppsupir.php?alert=berhasilupdate");
	}
}elseif($filename == "" && $jenis == "Pengeluaran"){
	mysqli_query($koneksi, "update ppsupir set ppsupir_tanggal='$tanggal', ppsupir_jenis='$jenis', ppsupir_nominal='$nominal', ppsupir_gaji='', ppsupir_keterangan='$keterangan', ppsupir_supir='$nama' where ppsupir_id='$id'") or die(mysqli_error($koneksi));
	header("location:ppsupir.php?alert=berhasilupdate");
}
else{
	$ext = pathinfo($filename, PATHINFO_EXTENSION);

	if(!in_array($ext,$allowed) ) {
		header("location:ppsupir.php?alert=gagal");
	}else{
		move_uploaded_file($_FILES['trnfoto']['tmp_name'], '../gambar/bukti/'.$rand.'_'.$filename);
		$xgambar = $rand.'_'.$filename;
		mysqli_query($koneksi, "update ppsupir set ppsupir_tanggal='$tanggal', ppsupir_jenis='$jenis', ppsupir_nominal='$nominal', ppsupir_gaji='', ppsupir_keterangan='$keterangan', ppsupir_foto='$xgambar', ppsupir_supir='$nama' where ppsupir_id='$id'");
		header("location:ppsupir.php?alert=berhasilupdate");
	}
}