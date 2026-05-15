<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Piutang</h1>
                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#exampleModal">
                        <i class="fa fa-plus"></i> &nbsp Tambah piutang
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
            <form action="piutang_act.php" method="post">
              <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Tambah piutang</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" required="required" class="form-control" placeholder="Masukkan Nama..">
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
                                    <th width="16%" class= "text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM piutang");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                                    <tr>
                                    <td class ="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo $d['piutang_nama']; ?></td>
                                    <td class ="text-center"><?php echo date('d-m-Y', strtotime($d['piutang_tanggal'])); ?></td>
                                    <td><?php echo "Rp. ".number_format($d['piutang_nominal'],2,',','.')." ,-"; ?></td>
                                    <td><?php echo $d['piutang_keterangan']; ?></td>
                                    <td class ="text-center"><?php echo $d['piutang_status']; ?></td>
                                    <td>
                                      <?php
                                        if($d['piutang_status'] == 'Belum'){
                                      ?>
                                        <a href="piutang_lunas.php?id=<?php echo $d['piutang_id'] ?>" class="btn btn-success btn-sm"><i class="fa fa-check"></i></a>
                                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_piutang_<?php echo $d['piutang_id'] ?>">
                                        <i class="fa fa-cog"></i>
                                        </button>
                                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#edit_tambah_<?php echo $d['piutang_id'] ?>">
                                        <i class="fa fa-plus"></i>
                                        </button>
                                      <?php
                                        }
                                      ?>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_piutang_<?php echo $d['piutang_id'] ?>">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <form action="piutang_update.php" method="post">
                                            <div class="modal fade" id="edit_piutang_<?php echo $d['piutang_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                    <h4 class="modal-title" id="exampleModalLabel">Edit Piutang</h4>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                    </div>
                                                    <div class="modal-body">

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Nama</label>
                                                        <input type="hidden" name="id" required="required" class="form-control" value="<?php echo $d['piutang_id']; ?>">
                                                        <input type="text" name="nama" style="width:100%" required="required" class="form-control" placeholder="Masukkan Nama.." value="<?php echo $d['piutang_nama']; ?>">
                                                        <input type="hidden" name="status" style="width:100%" class="form-control" value="<?php echo $d['piutang_status']; ?>">
                                                      </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Tanggal</label>
                                                        <input type="date" style="width:100%" name="tanggal" required="required" class="form-control datepicker2" value="<?php echo $d['piutang_tanggal'] ?>">
                                                    </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Nominal</label>
                                                        <input type="number" name="nominal" style="width:100%" class="form-control" placeholder="Masukkan Nominal.." value="<?php echo $d['piutang_nominal']; ?>">
                                                    </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Keterangan</label>
                                                        <textarea name="keterangan" style="width:100%" class="form-control" rows="4"><?php echo $d['piutang_keterangan'] ?></textarea>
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
                                        <form action="piutang_tambah.php" method="post">
                                            <div class="modal fade" id="edit_tambah_<?php echo $d['piutang_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                    <h4 class="modal-title" id="exampleModalLabel">Tambah Nominal Piutang</h4>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                    </div>
                                                    <div class="modal-body">

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Nominal</label>
                                                        <input type="hidden" name="id" required="required" class="form-control" value="<?php echo $d['piutang_id']; ?>">
                                                        <input type="number" name="tambah" style="width:100%" class="form-control" placeholder="Masukkan Nominal..">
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
                                        <div class="modal fade" id="hapus_piutang_<?php echo $d['piutang_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                    <a href="piutang_hapus.php?id=<?php echo $d['piutang_id'] ?>" class="btn btn-primary">Hapus</a>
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
