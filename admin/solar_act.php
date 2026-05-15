<?php 
include '../koneksi.php';
$tanggal  = $_POST['tanggal'];
$liter  = $_POST['liter'];
$bank  = $_POST['bank'];
$jenis = 'Pengeluaran';

$harga = $liter*10000;
$rekening = mysqli_query($koneksi,"select * from bank where bank_id='$bank'");
$r = mysqli_fetch_assoc($rekening);
        if ($r['bank_saldo'] > $harga) {
			$saldo_sekarang = $r['bank_saldo'];
			$total = $saldo_sekarang-$harga;
			mysqli_query($koneksi,"update bank set bank_saldo='$total' where bank_id='$bank'");
			mysqli_query($koneksi, "insert into solar values (NULL,'$tanggal', '$liter', '$jenis','$harga','$bank')");
			header("location:solar.php?alert=berhasil");
        } else {
			echo "<script>alert('Saldo Tidak Cukup');history.go(-1) </script>";
        }