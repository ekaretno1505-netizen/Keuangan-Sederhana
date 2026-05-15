<?php
session_start();

if(isset($_SESSION['username'])){
    header("location:index.php?alert=berhasil");
session_unset();
session_destroy();
}
else{
    header("location:index.php?alert=gagal");
}
?>
