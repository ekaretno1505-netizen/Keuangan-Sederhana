<?php
session_start();
include ('koneksi.php');
$base_url= ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$base_url.= "://".$_SERVER['HTTP_HOST'];
$base_url.= str_replace(basename($_SERVER['SCRIPT_NAME']),"",$_SERVER['SCRIPT_NAME']);

if(isset($_POST['cek_login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) && empty($password)){
        $error = 'Harap isi username dan password';
    }elseif(empty($username)){
        $error = 'Harap isi username';
    }
    elseif(empty($password)){
        $error = 'Harap isi password';
    }else{
        $user = mysqli_query($koneksi,"SELECT * FROM user WHERE user_username='$username'") or die(mysqli_error($koneksi));
        if(mysqli_num_rows($user)!=0){
            $data = mysqli_fetch_array($user);
                if(password_verify($password,$data['user_password'])){
                    $_SESSION['id'] = $data['user_id'];
                    $_SESSION['nama'] = $data['user_nama'];
                    $_SESSION['username'] = $data['user_username'];
                    $_SESSION['level'] = $data['user_level'];
                    $_SESSION['user_foto'] = $data['user_foto'];
                    $_SESSION['timestamp'] = time();
                    
                    if($data['user_level'] == "administrator"){
                        $_SESSION['status'] = "administrator_logedin";
                        header("location:admin/index.php");
                    }else if($data['user_level'] == "direktur"){
                        $_SESSION['status'] = "direktur_logedin";
                        header("location:direktur/index.php");
                    }else{
                        header("location:index.php?alert=gagal");
                    }
                }else{
                    $error = 'Password anda salah';
                }
        }else{
            $error= 'Username tidak terdaftar';
        }
    }
    $_SESSION['error'] = $error;
}

include ('koneksi.php');
if (isset($_POST['submit-otp'])) {
    $nomor = mysqli_escape_string($koneksi, $_POST['nomor']);
    if ($nomor) {
        $user_waktu=time();
        $curl = curl_init();
        $otp = rand(100000, 999999);
        
        mysqli_query($koneksi, "update user set user_token='$otp', user_waktu='$user_waktu' where user_nomor = '$nomor'");
        $data = [
            'target' => $nomor,
            'message' => 
            "Kode OTP : " . $otp 
        ];

        curl_setopt(
            $curl,
            CURLOPT_HTTPHEADER,
            array(
                "Authorization: SKQ5qaSw4WUm4ERrhDau",
            )
        );
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($curl, CURLOPT_URL, "https://api.fonnte.com/send");
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        $result = curl_exec($curl);
        curl_close($curl);
    }
} elseif (isset($_POST['submit-login'])) {
    $otp = mysqli_escape_string($koneksi, $_POST['otp']);
    $nomor = mysqli_escape_string($koneksi, $_POST['nomor']);
    $q = mysqli_query($koneksi, "SELECT * FROM user WHERE user_nomor = $nomor AND user_token = $otp");
    $row = mysqli_num_rows($q);
    $r = mysqli_fetch_array($q);
    if ($row) {
        if (time() - $r['user_waktu'] < 300) {
            $_SESSION['id'] = $r['user_id'];
            $_SESSION['nomor'] = $r['user_nomor'];
            $_SESSION['nama'] = $r['user_nama'];
            header("location:ganti_pwd.php?alert=success");
        } else {
            header("location:index.php?alert=gagal");
            $error= 'OTP expired';
        }
    } else {
        header("location:index.php?alert=gagal");
        $error= 'OTP Salah';
    }
    $_SESSION['error'] = $error;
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
                                <?php
                                if(isset($_GET['alert'])){
                                    if($_GET['alert']=='berhasil'){
                                        ?>
                                       <div class="flash-data-berhasil" data-berhasil="Logout Berhasil"></div>                           
                                        <?php
                                    }
                                }
                                ?>
                                    <?php if(isset($_SESSION['success'])):?>
                                    <div class="flash-data-berhasil" data-berhasil="<?= $_SESSION['success']; ?>"></div>
                                    <?php endif; unset($_SESSION['success']);?>
                                    <?php if(isset($_SESSION['error'])):?>
                                    <div class="flash-data-gagal" data-gagal="<?= $_SESSION['error']; ?>"></div>
                                    <?php endif; unset($_SESSION['error']);?>
                                    <div>
                                        <h2>Selamat Datang</h2>
                                        <h6 class="h4 text-gray-900 mb-4">Cv. Valen</h6>
                                    </br>
                                    </div>
                                    <form method="post" action="">
                                        <div class="form-group">
                                            <label>Username</label>
                                            <input type="text" name="username" class="form-control form-control-user"
                                                placeholder="Masukkan username">
                                        </div>
                                        <div class="form-group">
                                            <label>Password</label>
                                            <input type="password" name="password"
                                                class="form-control form-control-user" placeholder="Masukkan password">
                                        </div>
                                    </br>
                                        <hr>
                                        <button type="submit" class="btn btn-primary btn-user btn-block"
                                            name="cek_login">Login</button>
                                    </form>
                                    <hr>
                                    <br>
                                    <p><button type="button" class="btn btn-sm" data-toggle="modal" data-target="#exampleModal" style="color: #3498DB">
                                        &nbsp Lupa Password?</a> 
                                    </button></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <form action="" method="post">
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
                    <?php echo isset($_POST['submit-otp']) ?? "none" ?>
                      <div class="form-group">
                        <label>Nomor</label>
                        <input name="nomor" type="text" id="nomor" class="form-control" placeholder="Masukkan nomor.."  <?php 
                        if (isset($_POST['submit-otp'])) {
                            echo "value='$nomor' hidden";}?>/>
                      <?php
                    if (isset($_POST['submit-otp'])) { ?>
                            <label for="otp">OTP</label> 
                            <input placeholder="xxxxxx" name="otp" type="text" id="otp" class="form-control" />
                        </div>
                        <?php } ?>
                    </div>
                    <div class="modal-footer">
                     <?php
                        if (!isset($_POST['submit-otp'])) { ?>  
                            <button type="submit" id="btn-otp" name="submit-otp" class="btn btn-primary"><i class="fas fa-fw fa-save"></i>&nbsp Simpan</button>
                        <?php }
                        if (isset($_POST['submit-otp'])) { ?>
                            <button type="submit" id="btn-login" name="submit-login" class="btn btn-primary"><i class="fas fa-fw fa-save"></i></button>
                        <?php }  ?>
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
