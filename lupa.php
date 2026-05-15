<?php
session_start();
include ('koneksi.php');
$base_url= ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$base_url.= "://".$_SERVER['HTTP_HOST'];
$base_url.= str_replace(basename($_SERVER['SCRIPT_NAME']),"",$_SERVER['SCRIPT_NAME']);

$user = mysqli_query($koneksi,"SELECT * FROM user") or die(mysqli_error($koneksi));
if (isset($_POST['cek_otp'])) {
    $data = mysqli_fetch_array($user);
    $otp = mysqli_escape_string($koneksi, $_POST['otp']);
    $q = mysqli_query($koneksi, "SELECT * FROM user WHERE user_token = $otp");
    $row = mysqli_num_rows($q);
    $r = mysqli_fetch_array($q);
    if ($row) {
        if (time() - $r['user_waktu'] < 300) {
            $_SESSION['id'] = $data['user_id'];
            $_SESSION['nomor'] = $data['user_nomor'];
            $_SESSION['username'] = $data['user_username'];
            $success = 'Otp benar';
            header("location:ganti_pwd.php?alert=success");
        } else {
            $error = 'Otp expired';
            header("location:index.php?alert=gagal");
        }
    } else {
        $error = 'Otp salah';
        header("location:index.php?alert=gagal");
    }
    $_SESSION['error'] = $error;
$_SESSION['success'] = $success;
}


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
    <link href="<?=$base_url;?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?=$base_url;?>assets/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-dark">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-sm-4">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col">
                                <div class="p-4">
                                    <?php if(isset($_SESSION['success'])):?>
                                    <div class="flash-data-berhasil" data-berhasil="<?= $_SESSION['success']; ?>"></div>
                                    <?php endif; unset($_SESSION['success']);?>
                                    <?php if(isset($_SESSION['error'])):?>
                                    <div class="flash-data-gagal" data-gagal="<?= $_SESSION['error']; ?>"></div>
                                    <?php endif; unset($_SESSION['error']);?>
                                    <div>
                                        <h2>Lupa Password</h2>
                                        <h2>OTP</h2>
                                    </br>
                                    </div>
                                    <form method="post" action="">
                                        <div class="form-group">
                                            <label>Kode OTP</label>
                                            <input name="otp" type="text" id="otp"
                                                class="form-control form-control-user" placeholder="Masukkan password">
                                        </div>
                                    </br>
                                        <hr>
                                        <button type="submit" class="btn btn-primary btn-user btn-block"
                                            name="cek_otp">Cek</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <form action="lupa.php" method="post">
              <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Lupa Password</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <div class="form-group">
                        <label>Nomor</label>
                        <input type="text" name="nomor" class="form-control" placeholder="Masukkan nomor..">
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                      <button type="submit" name ="nomor" class="btn btn-primary"><i class="fas fa-fw fa-save"></i>&nbsp Simpan</button>
                    </div>
                  </div>
                </div>
              </div>
            </form>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?=$base_url;?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?=$base_url;?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?=$base_url;?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="<?=$base_url;?>assets/vendor/sweet-alert/sweetalert2.all.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?=$base_url;?>assets/js/sb-admin-2.min.js"></script>
    <script src="<?=$base_url;?>assets/js/demo/sweet-alert.js"></script>

</body>

</html>
