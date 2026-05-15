<?php 
include '../koneksi.php';
$id  = $_POST['id'];
$nama  = $_POST['nama'];
$username  = $_POST['username'];
$password  = $_POST['password'];
$pass  = $_POST['password'];
$nomor  = $_POST['nomor'];
$level  = $_POST['level'];
$password1 = password_hash($password, PASSWORD_DEFAULT);

$rand = rand();
$allowed =  array('jpg','jpeg','pdf');
$filename = $_FILES['trnfoto']['name'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);

if($level  =="administrator"){
    if($filename == ""){
        mysqli_query($koneksi, "update user set user_nama='$nama', user_username='$username', user_password='$password1', user_pass = '$pass', user_nomor='$nomor', user_level='$level' where user_id='$id'") or die(mysqli_error($koneksi));
        header("location:../admin/index.php?alert=berhasilupdate");
    }else if($filename == "filename"){
        mysqli_query($koneksi, "update user set user_nama='$nama', user_username='$username', user_password='$password1', user_pass = '$pass', user_nomor='$nomor', user_level='$level' where user_id='$id'") or die(mysqli_error($koneksi));
        header("location:../admin/index.php?alert=berhasilupdate");
    }
    else{
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if(!in_array($ext,$allowed) ) {
            header("location:../admin/index.php?alert=gagal");
        }else{
            move_uploaded_file($_FILES['trnfoto']['tmp_name'], '../gambar/user/'.$rand.'_'.$filename);
            $xgambar = $rand.'_'.$filename;
            mysqli_query($koneksi, "update user set user_nama='$nama', user_username='$username', user_password='$password1', user_pass = '$pass', user_nomor='$nomor', user_level='$level', user_foto='$xgambar' where user_id='$id'");
            header("location:../admin/index.php?alert=berhasilupdate");
        }
    }
} elseif ($level  =="direktur"){
    if($filename == ""){
        mysqli_query($koneksi, "update user set user_nama='$nama', user_username='$username', user_password='$password1', user_pass = '$pass', user_nomor='$nomor', user_level='$level' where user_id='$id'") or die(mysqli_error($koneksi));
        header("location:../direktur/index.php?alert=berhasilupdate");
    }else if($filename == "filename"){
            mysqli_query($koneksi, "update user set user_nama='$nama', user_username='$username', user_password='$password1', user_pass = '$pass', user_nomor='$nomor', user_level='$level' where user_id='$id'") or die(mysqli_error($koneksi));
            header("location:../direktur/index.php?alert=berhasilupdate");
    }else{
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if(!in_array($ext,$allowed) ) {
            header("location:../direktur/index.php?alert=gagal");
        }else{
            move_uploaded_file($_FILES['trnfoto']['tmp_name'], '../gambar/user/'.$rand.'_'.$filename);
            $xgambar = $rand.'_'.$filename;
            mysqli_query($koneksi, "update user set user_nama='$nama', user_username='$username', user_password='$password1', user_pass = '$pass', user_nomor='$nomor', user_level='$level', user_foto='$xgambar' where user_id='$id'");
            header("location:../direktur/index.php?alert=berhasilupdate");
        }
    }
}