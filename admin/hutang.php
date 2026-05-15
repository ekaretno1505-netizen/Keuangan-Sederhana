<?php include '../template/header1.php';?>
<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Hutang Hutang</h1>
                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#exampleModal">
                        <i class="fa fa-plus"></i> &nbsp Tambah Hutang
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
            <form action="hutang_act.php" method="post">
              <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Tambah Hutang</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" required="required" class="form-control" placeholder="Nama..">
                        <input type="hidden" name="status" class="form-control" value="Belum">
                      </div>

                      <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required="required">
                      </div>

                      <div class="form-group">
                        <label>Nominal</label>
                        <input type="number" name="nominal" class="form-control" placeholder="Masukkan Nominal.." required="required">
                      </div>

                      <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"></textarea>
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
            			
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Piutang</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%" class= "text-center">No</th>
                                    <th class= "text-center">Nama</th>
                                    <th class= "text-center" width="13%">Tanggal</th>
                                    <th class= "text-center">Nominal</th>
                                    <th class= "text-center">Keterangan</th>
                                    <th class= "text-center">Status</th>
                                    <th width="11.5%" class= "text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM hutang");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                                    <tr>
                                    <td class ="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo $d['hutang_nama']; ?></td>
                                    <td class ="text-center"><?php echo date('d-m-Y', strtotime($d['hutang_tanggal'])); ?></td>
                                    <td><?php echo "Rp. ".number_format($d['hutang_nominal'])." ,-"; ?></td>
                                    <td><?php echo $d['hutang_keterangan']; ?></td>
                                    <td class ="text-center"><?php echo $d['hutang_status']; ?></td>
                                    <td>
                                      <?php
                                        if($d['hutang_status'] == 'Belum'){
                                      ?>
                                        <a href="hutang_lunas.php?id=<?php echo $d['hutang_id'] ?>" class="btn btn-success btn-sm"><i class="fa fa-check"></i></a>
                                        <hr>
                                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_hutang_<?php echo $d['hutang_id'] ?>">
                                        <i class="fa fa-cog"></i>
                                        </button>
                                      <?php
                                        }
                                      ?>
                                        &nbsp
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_hutang_<?php echo $d['hutang_id'] ?>">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <form action="hutang_update.php" method="post">
                                            <div class="modal fade" id="edit_hutang_<?php echo $d['hutang_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                    <h4 class="modal-title" id="exampleModalLabel">Edit bank</h4>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                    </div>
                                                    <div class="modal-body">

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Nama</label>
                                                        <input type="hidden" name="id" required="required" class="form-control" value="<?php echo $d['hutang_id']; ?>">
                                                        <input type="text" name="nama" style="width:100%" required="required" class="form-control" placeholder="Masukkan nama.." value="<?php echo $d['hutang_nama']; ?>">
                                                        <input type="hidden" name="status" style="width:100%" class="form-control" value="<?php echo $d['hutang_status']; ?>">
                                                      </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Tanggal</label>
                                                        <input type="date" style="width:100%" name="tanggal" required="required" class="form-control datepicker2" value="<?php echo $d['hutang_tanggal'] ?>">
                                                    </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Nominal</label>
                                                        <input type="text" name="nominal" style="width:100%" class="form-control" placeholder="Masukkan nominal.." value="<?php echo $d['hutang_nominal']; ?>">
                                                    </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Keterangan</label>
                                                        <textarea name="keterangan" style="width:100%" class="form-control" rows="4"><?php echo $d['hutang_keterangan'] ?></textarea>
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
                                        <div class="modal fade" id="hapus_hutang_<?php echo $d['hutang_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                            

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                    <a href="hutang_hapus.php?id=<?php echo $d['hutang_id'] ?>" class="btn btn-primary">Hapus</a>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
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
