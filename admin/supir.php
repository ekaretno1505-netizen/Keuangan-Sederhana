<?php include '../template/header1.php';?>
<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Supir</h1>
                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#exampleModal">
                        <i class="fa fa-plus"></i> &nbsp Tambah Supir
                </button>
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
            <form action="supir_act.php" method="post">
              <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Tambah Supir</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">

                      <div class="form-group">
                        <label>Nomor Supir</label>
                        <input type="text" name="nomor" required="required" class="form-control" placeholder="Masukkan Nomor Supir..">
                      </div>

                      <div class="form-group">
                        <label>Nama Supir</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama supir..">
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                      <button type="submit" class="btn btn-primary"><i class="fas fa-fw fa-save"></i>&nbsp Simpan</button>
                    </div>
                  </div>
                </div>
              </div>
            </form>
            <div class="row">
                        <!-- Area Chart -->
                        <div class="col-xl-8 col-lg-7">
                        <div class="card shadow mb-4">
                            <!-- Card Header - Dropdown -->
                            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Data Supir</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%" class= "text-center">No</th>
                                    <th class= "text-center">Nomor Supir</th>
                                    <th class= "text-center">Nama Supir</th>
                                    <th class= "text-center" width="19%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM supir");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                                    <tr>
                                    <td class ="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo $d['supir_nomor']; ?></td>
                                    <td><?php echo $d['supir_nama']; ?></td>
                                    <td>
                                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_supir_<?php echo $d['supir_id'] ?>">
                                        <i class="fa fa-cog"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_supir_<?php echo $d['supir_id'] ?>">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#lihat_supir_<?php echo $d['supir_id'] ?>">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                        <form action="supir_update.php" method="post">
                                            <div class="modal fade" id="edit_supir_<?php echo $d['supir_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                    <h4 class="modal-title" id="exampleModalLabel">Edit supir</h4>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                    </div>
                                                    <div class="modal-body">

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Nomor Supir</label>
                                                        <input type="hidden" name="id" required="required" class="form-control" placeholder="Nama bank .." value="<?php echo $d['supir_id']; ?>">
                                                        <input type="text" name="nomor" style="width:100%" required="required" class="form-control" placeholder="Nama bank .." value="<?php echo $d['supir_nomor']; ?>">
                                                    </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Nama Supir</label>
                                                        <input type="text" name="nama" style="width:100%" class="form-control" placeholder="Nama pemiliki rekening bank .." value="<?php echo $d['supir_nama']; ?>">
                                                    </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-paper-plane"></i>&nbsp Keluar</button>
                                                    <button type="submit" class="btn btn-primary"><i class="fas fa-fw fa-pen"></i>&nbsp Ubah</button>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </form>
                                        <!-- modal hapus -->
                                        <div class="modal fade" id="hapus_supir_<?php echo $d['supir_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Peringatan!</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">

                                                    <p>Yakin ingin menghapus data ini ?</p>
                                                    <p>Semua data yang berhubungan dengan supir ini akan terhapus</p>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                    <a href="supir_hapus.php?id=<?php echo $d['supir_id'] ?>" class="btn btn-primary">Hapus</a>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                        <form action="supir_lihat.php" method="get">
                                            <div class="modal fade" id="lihat_supir_<?php echo $d['supir_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title" id="exampleModalLabel">Lihat Aktifitas</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                        </div>
                                                    <div class="modal-body">
                                                    <input type="hidden" name="id" required="required" class="form-control" value="<?php echo $d['supir_id']; ?>">
                                                                    <div class="row g-3 align-items-center">
                                                                        <div class="col-auto">
                                                                            <label class="col-form-label">Periode</label>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="dari" required>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            -
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="ke" required>
                                                                        </div>
                                                                    </div>
                                                                
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                                                                <button class="btn btn-primary" type="submit" id = "lihatpd"><i class="fas fa-fw fa-search"></i>Cari</button>
                                                            </div>
                                                     </div>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                    <?php 
                                    }
                                    ?>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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
