<?php

date_default_timezone_set('Asia/Makassar');
include '../koneksi.php';
session_start();  
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Cv. Valen</title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
  <?php 
  if($_SESSION['level']== ""){
    header("location:../index.php?alert=gagal");
    $error= 'Anda harus login!';
    $_SESSION['error'] = $error;
    }   
    elseif(time() - $_SESSION['timestamp'] > 1800) { //subtract new timestamp from the old one    
        unset($_SESSION['username'], $_SESSION['password'], $_SESSION['timestamp']);
        $_SESSION['logged_in'] = false;
        header("location:../index.php?alert=gagal");
        $error1= '30 menit telah berakhir! Anda harus login kembali!';
         $_SESSION['error'] = $error1;
        exit;
    } else {
        $_SESSION['timestamp'] = time(); //set new timestamp
    }
?>
    <script type="text/javascript">
        window.onload = function() { jam(); }
       
        function jam() {
            var e = document.getElementById('jam'),
            d = new Date(), h, m, s;
            h = d.getHours();
            m = set(d.getMinutes());
            s = set(d.getSeconds());
       
            e.innerHTML = h +':'+ m +':'+ s;
       
            setTimeout('jam()', 1000);
        }
       
        function set(e) {
            e = e < 10 ? '0'+ e : e;
            return e;
        }
</script>
<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <?php 
        
        if($_SESSION['level']=="administrator"){
            $_SESSION['status'] = "administrator_logedin";
        
        ?>
                <!-- Sidebar -->
                <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

                    <!-- Sidebar - Brand -->
                    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../admin/index.php">
                        <div class="sidebar-brand-icon rotate-n-15">
                            <i class="fas fa-laugh-wink"></i>
                        </div>
                        <div class="sidebar-brand-text mx-3">CV. <sup>Valen</sup></div>
                    </a>

                    <!-- Divider -->
                    <hr class="sidebar-divider my-0">

                    <!-- Nav Item - Dashboard -->
                    <li class="nav-item active">
                        <a class="nav-link" href="../admin/index.php">
                            <i class="fas fa-fw fa-tachometer-alt"></i>
                            <span>Dashboard</span></a>
                    </li>

                    <!-- Divider -->
                    <hr class="sidebar-divider">

                    <!-- Heading -->
                    <div class="sidebar-heading">
                        Transaksi
                    </div>

                    <!-- Nav Item - Pages Collapse Menu -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="../admin/dana.php">
                            <i class="fas fa-fw fa-balance-scale"></i>
                            <span>Data Dana</span>
                        </a>
                    </li>

                    <!-- Nav Item - Utilities Collapse Menu -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                        aria-expanded="true" aria-controls="collapseTwo">
                            <i class="fas fa-fw fa-industry"></i>
                            <span>Data Penjualan</span>
                        </a>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                            <div class="bg-white py-2 collapse-inner rounded">
                                <a class="collapse-item" href="../admin/jenis.php">Jenis</a>
                                <a class="collapse-item" href="../admin/barang.php">Barang</a>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="../admin/transaksi.php">
                            <i class="fas fa-fw fa-desktop"></i>
                            <span>Transaksi</span>
                        </a>
                    </li>

                    <!-- Divider -->
                    <hr class="sidebar-divider">

                    <!-- Heading -->
                    <div class="sidebar-heading">
                        Karyawan
                    </div>

                    <!-- Nav Item - Pages Collapse Menu -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                            aria-expanded="true" aria-controls="collapseUtilities">
                            <i class="fas fa-fw fa-users"></i>
                            <span>Data Supir</span>
                        </a>
                        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                        data-parent="#accordionSidebar">
                            <div class="bg-white py-2 collapse-inner rounded">
                                <a class="collapse-item" href="../admin/supir.php">Supir</a>
                                <a class="collapse-item" href="../admin/ppsupir.php">Pendapatan/Pengeluaran</a>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="../admin/piutang.php">
                            <i class="fas fa-fw fa-book"></i>
                            <span>Piutang</span>
                        </a>
                    </li>
                    <!-- Nav Item - Charts -->
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/bank.php">
                            <i class="fas fa-fw fa-fax"></i>
                            <span>Kas Bank</span></a>   
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../admin/laporan.php">
                            <i class="fas fa-fw fa-copy"></i>
                            <span>Laporan</span>
                        </a>
                    </li>

                    <!-- Divider -->
                    <hr class="sidebar-divider d-none d-md-block">

                    <!-- Sidebar Toggler (Sidebar) -->
                    <div class="text-center d-none d-md-inline">
                        <button class="rounded-circle border-0" id="sidebarToggle"></button>
                    </div>

                    </ul>
                    <!-- End of Sidebar -->
        <?php
        } elseif ($_SESSION['level']=="direktur"){
            $_SESSION['status'] = "direktur_logedin";
        ?>
                <!-- Sidebar -->
                <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Sidebar - Brand -->
<a class="sidebar-brand d-flex align-items-center justify-content-center" href="../admin/index.php">
    <div class="sidebar-brand-icon rotate-n-15">
        <i class="fas fa-laugh-wink"></i>
    </div>
    <div class="sidebar-brand-text mx-3">CV. <sup>Valen</sup></div>
</a>

<!-- Divider -->
<hr class="sidebar-divider my-0">

<!-- Nav Item - Dashboard -->
<li class="nav-item active">
    <a class="nav-link" href="../direktur/index.php">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span></a>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<li class="nav-item">
    <a class="nav-link" href="../direktur/laporan.php">
        <i class="fas fa-fw fa-copy"></i>
        <span>Laporan</span>
    </a>
</li>

<!-- Divider -->
<hr class="sidebar-divider d-none d-md-block">

<!-- Sidebar Toggler (Sidebar) -->
<div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
</div>

</ul>
<!-- End of Sidebar -->
    <?php
    } ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                <div class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item d-none d-sm-inline-block">
                            <a href = "" class="nav-link">
                                <?php
                                    function tanggal($format,$nilai="now"){
                                        $en=array("Sun","Mon","Tue","Wed","Thu","Fri","Sat","Jan","Feb",
                                        "Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
                                        $id=array("Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu",
                                        "Jan","Feb","Maret","April","Mei","Juni","Juli","Agustus","September",
                                        "Oktober","November","Desember");
                                        return str_replace($en,$id,date($format,strtotime($nilai)));
                                    }

                                    date_default_timezone_set('Asia/Jakarta');
                                    echo tanggal("D, j M Y ");
                                ?>
                            </a>
                            </li>
                            <li class="nav-item d-none d-sm-inline-block">
                                <a href="#" class="nav-link"> <span id="jam"> </span></a>
                            </li>
                        </ul>
                    </div>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>
                        
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $_SESSION['nama']; ?></span>
                                <?php 
                                $id_user = $_SESSION['id'];
                                $profil = mysqli_query($koneksi,"select * from user where user_id='$id_user'");
                                $profil = mysqli_fetch_assoc($profil);
                                if($profil['user_foto'] == ""){ 
                                ?>
                                <img class="img-profile rounded-circle" src="../gambar/sistem/user.png">
                                <?php } else { ?>
                                <img class="img-profile rounded-circle" src="../gambar/user/<?php echo $profil['user_foto'] ?>">
                                <?php } ?>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="profile.php?<?php echo $profil['user_id'] ?>">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="../lapkeu/lap_aktifitas.php">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->
