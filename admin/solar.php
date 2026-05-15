<?php include 'header.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Solar</h1>
                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#exampleModal">
                        <i class="fa fa-plus"></i> &nbsp Tambah Solar
                </button>
            </div>
            <?php 
            if(isset($_GET['alert'])){
                  if($_GET['alert']=='gagal'){
                    ?>
                    <div class="alert alert-warning alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h6><i class="icon fa fa-exclamation-triangle     "></i> &nbsp Peringatan ! Gagal Disimpan !</h6>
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
                ?>  <!-- Modal -->
                <form action="solar_act.php" method="post" enctype="multipart/form-data">
                  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h4 class="modal-title" id="exampleModalLabel">Tambah Transaksi</h4>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
    
                          <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" required="required" class="form-control datepicker2">
                          </div>
                          <div class="form-group">
                            <label>Solar</label>
                            <input type="number" name="liter" required="required" class="form-control" placeholder="Masukkan Jumlah Solar..">
                          </div>
                          <div class="form-group">
                            <label>Rekening Bank</label>
                            <select name="bank" class="form-control" required="required">
                              <option value="">- Pilih -</option>
                              <?php 
                              $bank = mysqli_query($koneksi,"SELECT * FROM bank");
                              while($b = mysqli_fetch_array($bank)){
                                ?>
                                <option value="<?php echo $b['bank_id']; ?>"><?php echo $b['bank_nama']; ?></option>
                                <?php 
                              }
                              ?>
                            </select>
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
                    <h6 class="m-0 font-weight-bold text-primary">Data Solar </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%">No</th>
                                    <th width="13%" class="text-center">Tanggal</th>
                                    <th class="text-center">Solar</th>
                                    <th class="text-center">Harga</th>
                                    <th width="11.5%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM solar");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                                    <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($d['solar_tanggal'])); ?></td>
                                    <td><?php echo $d['solar_liter']; ?></td>
                                    <td class="text-center">
                                        <?php
                                        echo "Rp. ".number_format($d['solar_harga'])." ,-";
                                        ?>
                                    </td>
                                    <td class="text-center"> 
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_transaksi_<?php echo $d['solar_id'] ?>">
                                    <i class="fa fa-cog"></i>
                                    </button>
                                    &nbsp
                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_transaksi_<?php echo $d['solar_id'] ?>">
                                    <i class="fa fa-trash"></i>
                                    </button>

                                    <form action="solar_update.php" method="post" enctype="multipart/form-data">
                                    <div class="modal fade" id="edit_transaksi_<?php echo $d['solar_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Edit transaksi</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                            <div class="modal-body">

                                            <div class="form-group">
                                                <label>Tanggal</label>
                                                <input type="hidden" name="id" value="<?php echo $d['solar_id'] ?>">
                                                <input type="text"   name="tanggal" required="required" class="form-control datepicker2" value="<?php echo $d['solar_tanggal'] ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Solar</label>
                                                <input type="number" name="liter" required="required" class="form-control" placeholder="Masukkan Jumlah Solar.." value="<?php echo $d['solar_liter'] ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Rekening Bank</label>
                                                <select name="bank" class="form-control" required="required" style="width:100%">
                                                <option value="">- Pilih -</option>
                                                <?php 
                                                $bank = mysqli_query($koneksi,"SELECT * FROM bank");
                                                while($b = mysqli_fetch_array($bank)){
                                                    ?>
                                                    <option <?php if($d['solar_bank'] == $b['bank_id']){echo "selected='selected'";} ?> value="<?php echo $b['bank_id']; ?>"><?php echo $b['bank_nama']; ?></option>
                                                    <?php 
                                                }
                                                ?>
                                                </select>
                                            </div>


                                            </div>
                                            <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                                            <button type="submit" class="btn btn-primary"><i class="fas fa-fw fa-save"></i>&nbsp Ubah</button>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                    </form>
                                    <!-- modal hapus -->
                                    <div class="modal fade" id="hapus_transaksi_<?php echo $d['solar_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Peringatan!</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">

                                            <p>Yakin ingin menghapus data ini ?</p>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                                            <a href="solar_hapus.php?id=<?php echo $d['solar_id'] ?>" class="btn btn-primary">Hapus</a>
                                        </div>
                                        </div>
                                    </div>
                                    </div>

                                </td>
                                </tr>
                                <?php 
                            }
                            ?>
                                    </td>   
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
