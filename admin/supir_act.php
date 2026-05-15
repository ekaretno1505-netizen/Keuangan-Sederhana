<?php 
include '../koneksi.php';
$nomor  = $_POST['nomor'];
$nama  = $_POST['nama'];

$cekdulu= "select * from supir where supir_nomor='$_POST[nomor]'";
$prosescek= mysqli_query($koneksi, $cekdulu);
    if (mysqli_num_rows($prosescek)>0) { //proses mengingatkan data sudah ada
        echo "<script>alert('Nomor Supir Sudah Ada');history.go(-1) </script>";
    }
    else{
        mysqli_query($koneksi, "insert into supir values (NULL,'$nomor','$nama')");
        header("location:supir.php?alert=berhasil");
    }