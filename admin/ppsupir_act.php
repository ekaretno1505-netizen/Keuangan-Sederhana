<?php 
include '../koneksi.php';
$tanggal  = $_POST['tanggal'];
$jenis  = $_POST['jenis'];
$nama  = $_POST['nama'];
$nominal  = $_POST['nominal'];
$keterangan  = $_POST['keterangan'];
$ambil_barang = $_POST['ambil_barang'];
$nominal1 = $_POST['nominal1'];

$rand = rand();
$allowed =  array('jpg','jpeg','pdf');
$filename = $_FILES['trnfoto']['name'];

$nota = mysqli_query($koneksi,"select * from nota where n_supir='$nama'");
$n = mysqli_fetch_assoc($nota);



if($filename == "" && $jenis == "Pendapatan"){
	if (isset($_POST['ambil_barang']) && $_POST['ambil_barang'] == '1') {
	$bersih=$nominal-$nominal1;
	$hg=$bersih*0.25;
	$sisa=$bersih-$hg;

	mysqli_query($koneksi, "insert into ppsupir values (NULL, '$tanggal','$keterangan','$jenis','$sisa','$hg','','$nama')")or die(mysqli_error($koneksi));
	header("location:ppsupir.php?alert=berhasil");
	} else {
		$gaji=$nominal*0.25;
		$hg=$nominal-$gaji;
	mysqli_query($koneksi, "insert into ppsupir values (NULL, '$tanggal','$keterangan','$jenis','$hg','$gaji','','$nama')")or die(mysqli_error($koneksi));
	header("location:ppsupir.php?alert=berhasil");
	}
}elseif($filename == "" && $jenis == "Pengeluaran"){
		mysqli_query($koneksi, "insert into ppsupir values (NULL,'$tanggal','$keterangan','$jenis','$nominal','', '','$nama')")or die(mysqli_error($koneksi));
		header("location:ppsupir.php?alert=berhasil");
}
else{
		$ext = pathinfo($filename, PATHINFO_EXTENSION);
	
		if(!in_array($ext,$allowed) ) {
			header("location:dana.php?alert=gagal");
		}else{
			move_uploaded_file($_FILES['trnfoto']['tmp_name'], '../gambar/bukti/'.$rand.'_'.$filename);
			$file_gambar = $rand.'_'.$filename;
			mysqli_query($koneksi, "insert into ppsupir values (NULL,'$tanggal','$keterangan','$jenis','$nominal','', '$file_gambar','$nama')")or die(mysqli_error($koneksi));
		header("location:ppsupir.php?alert=berhasil");
		}
	}
//mysqli_query($koneksi, "insert into ppsupir values (NULL,'$tanggal','$keterangan','$jenis','$file_gambar','$nominal','$gaji','$nama','$bank')");
//header("location:ppsupir.php?alert=berhasil");