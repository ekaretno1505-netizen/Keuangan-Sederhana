<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$judul  = $_POST['judul'];
$isi = $_POST['isi'];
$tgl_buat  = date('Y-m-d h:s');

        mysqli_query($koneksi, "update catatan set catatan_tanggal='$tgl_buat', catatan_judul='$judul', catatan_isi - '$isi' where catatan_id='$id'")or die(mysqli_error($koneksi));
        header("location:ppsupir.php?alert=berhasil");