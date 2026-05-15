<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Edit Data Profile</h1>
            </div>
            <?php 
                if(isset($_GET['alert'])){
                  if($_GET['alert']=='gagal'){
                    ?>
                    <div class="alert alert-warning alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h6><i class="icon fa fa-exclamation-triangle		"></i> &nbsp Peringatan ! Gagal Disimpan !</h6>
                    </div>								
                    <?php
                  }elseif($_GET['alert']=="berhasil"){
                    ?>
                    <div class="alert alert-success alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h6><i class="icon fa fa-check"></i> &nbsp Success ! Berhasil Disimpan.. </h6>
                    </div> 		
                    <?php
                  }elseif($_GET['alert']=="berhasilhapus"){
                    ?>
                    <div class="alert alert-success alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h6><i class="icon fa fa-check"></i> &nbsp Success ! Berhasil Dihapus.. </h6>
                    </div> 														
                    <?php
                  }elseif($_GET['alert']=="berhasilupdate"){
                    ?>
                    <div class="alert alert-success alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h6><i class="icon fa fa-check"></i> &nbsp Success ! Berhasil Diubah.. </h6>
                    </div> 								
                    <?php
                  }
                }
              ?>
            <!-- Modal -->
            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    <div class="card shadow mb-4">
                            <!-- Card Header - Dropdown -->
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                          <h6 class="m-0 font-weight-bold text-primary">Profile</h6>
                        </div>
                        <?php
                         $profil = mysqli_query($koneksi,"select * from user where user_id='$id_user'");
                         while($d = mysqli_fetch_array($profil)){
                        ?>
                            <!-- Card Body -->
                            <div class="card-body">
                              <form action="../template/profile_edit.php" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                  <label>Nama</label>
                                  <input type="text" name="nama" required="required"  value="<?php echo $d['user_nama'] ?>" class="form-control" placeholder="Masukkan Nomor Referensi..">
                                  <input type="hidden" name="id" required="required"  value="<?php echo $d['user_id'] ?>" >
                                </div>
                                <div class="form-group">
                                  <label>Username</label>
                                  <input type="text" name="username" required="required"  value="<?php echo $d['user_username'] ?>" class="form-control" placeholder="Masukkan Nomor Referensi..">
                                </div>
                                <div class="form-group">
                                  <label>Password</label>
                                  <input type="password" name="password" class="form-control" value="<?php echo $d['user_pass'] ?>" placeholder="Masukkan Password Baru (Jika ingin Mengganti)..">
                                </div>
                                <div class="form-group">
                                  <label>Nomor Telepon</label>
                                  <input type="hidden" name="level" class="form-control" value="<?php echo $d['user_level'] ?>" >
                                  <input type="number" name="nomor" class="form-control" value="<?php echo $d['user_nomor'] ?>" >
                                </div>
                                <div class="form-group">
                                                <label>Upload File</label>
                                                <input type="file" name="trnfoto" class="form-control-file"><br>
                                                <!-- <small><?php echo $d['user_foto'] ?></small> -->
                                                <p class="help-block">File <?php echo "<a class='fancybox btn btn-xs btn-primary' target=_blank href='../gambar/user/$d[user_foto]'>$d[user_foto]</a>";?></p>
                                            </div>
                              
                            </div>
                            <div class="card-footer">
                            <button type="reset" class="btn btn-danger"><i class="fas fa-fw fa-spinner"></i>&nbsp Reset</button>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-fw fa-save"></i>&nbsp Ubah</button>
                            </div>
                            </form>
                            </div>
                            <?php
                         }
                        ?>
                        
                        </div>
                        </div>
                        </div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<!-- Footer -->
<?php include '../template/footer.php';?>

<!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->
<?php include '../template/topheader.php';?>
<!-- Scroll to Top Button-->
