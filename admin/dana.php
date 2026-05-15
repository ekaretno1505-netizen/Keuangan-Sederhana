<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Dana Pemasukan dan Pengeluaran</h1>
                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#exampleModal">
                        <i class="fa fa-plus"></i> &nbsp Tambah Dana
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
                ?>	<!-- Modal -->
                <form action="dana_act.php" method="post" enctype="multipart/form-data">
                  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h4 class="modal-title" id="exampleModalLabel">Tambah Dana</h4>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                        <div class="form-group">
                            <label>No. Ref</label>
                            <input type="number" name="ref" required="required" class="form-control" placeholder="Masukkan Nomor Referensi..">
                          </div>
                          <div class="form-group">
                            <label>Tanggal</label>
                            <input type="datetime-local" name="tanggal" required="required" class="form-control datepicker2">
                          </div>
    
                          <div class="form-group">
                            <label>Jenis</label>
                            <select name="jenis" class="form-control" required="required">
                              <option value="">- Pilih -</option>
                              <option value="Pemasukan">Pemasukan</option>
                              <option value="Pengeluaran">Pengeluaran</option>
                            </select>
                          </div>
                          <div class="form-group">
                            <label>Nominal</label>
                            <input type="number" name="nominal" required="required" class="form-control" placeholder="Masukkan Nominal ..">
                          </div>
    
                          <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"></textarea>
                          </div>
    
                          <div class="form-group">
                            <label  for="exampleFormControlFile1">Upload File</label>
                            <input type="file" name="trnfoto" class="form-control-file" id="exampleFormControlFile1" required>
                            <small>File yang di perbolehkan *PDF | *JPG | *jpeg </small>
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
                    <h6 class="m-0 font-weight-bold text-primary">Data Dana Pemasukan dan Pengeluaran</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%" rowspan="2">No</th>
                                    <th width="13%" rowspan="2" class="text-center">No. Ref</th>
                                    <th width="13%" rowspan="2" class="text-center">Tanggal</th>
                                    <th colspan="2" class="text-center">Jenis</th>
                                    <th rowspan="2" class="text-center">Keterangan</th>
                                    <th rowspan="2" width="12%" class="text-center">Aksi</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Pemasukkan</th>
                                    <th class="text-center">Pengeluaran</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM dana ORDER BY dana_tanggal desc");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                                    <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo $d['dana_ref'] ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($d['dana_tanggal'])); ?></td>
                                    <td class="text-center">
                                        <?php 
                                        if($d['dana_jenis'] == "Pemasukan"){
                                        echo "Rp. ".number_format($d['dana_nominal'],2,',','.')." ,-";
                                        }else{
                                        echo "-";
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                        if($d['dana_jenis'] == "Pengeluaran"){
                                        echo "Rp. ".number_format($d['dana_nominal'])." ,-";
                                        }else{
                                        echo "-";
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center"><?php echo $d['dana_keterangan']; ?></td>
                                    <td> 
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_transaksi_<?php echo $d['dana_id'] ?>">
                                    <i class="fa fa-cog"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_transaksi_<?php echo $d['dana_id'] ?>">
                                    <i class="fa fa-trash"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#lihat_transaksi_<?php echo $d['dana_id'] ?>">
                                    <i class="fa fa-eye"></i>
                                    </button>

                                    <form action="dana_update.php" method="post" enctype="multipart/form-data">
                                    <div class="modal fade" id="edit_transaksi_<?php echo $d['dana_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Edit Dana</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                          <div class="modal-body">
                                            <div class="form-group">
                                              <label>No. Ref</label>
                                              <input type="number" name="ref" required="required"  value="<?php echo $d['dana_ref'] ?>" class="form-control" placeholder="Masukkan Nomor Referensi..">
                                            </div>
                                            <div class="form-group">
                                                <label>Tanggal</label>
                                                <input type="hidden" name="id" value="<?php echo $d['dana_id'] ?>">
                                                <input type="datetime-local" name="tanggal" required="required" class="form-control datepicker2" value="<?php echo $d['dana_tanggal'] ?>">
                                            </div>

                                            <div class="form-group">
                                                <label>Jenis</label>
                                                <select name="jenis" class="form-control" required="required">
                                                <option value="">- Pilih -</option>
                                                <option <?php if($d['dana_jenis'] == "Pemasukan"){echo "selected='selected'";} ?> value="Pemasukan">Pemasukan</option>
                                                <option <?php if($d['dana_jenis'] == "Pengeluaran"){echo "selected='selected'";} ?> value="Pengeluaran">Pengeluaran</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Nominal</label>
                                                <input type="number" name="nominal" required="required" class="form-control" placeholder="Masukkan Nominal .." value="<?php echo $d['dana_nominal'] ?>">
                                            </div>

                                            <div class="form-group">
                                                <label>Keterangan</label>
                                                <textarea name="keterangan" class="form-control" rows="4"><?php echo $d['dana_keterangan'] ?></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label>Upload File</label>
                                                <input type="file" name="trnfoto" class="form-control-file"><br>
                                                <!-- <small><?php echo $d['dana_foto'] ?></small> -->
                                                <p class="help-block">File <?php echo "<a class='fancybox btn btn-xs btn-primary' target=_blank href='../gambar/bukti/$d[dana_foto]'>$d[dana_foto]</a>";?></p>
                                            </div>

                                            <div class="form-group">
                                                <label>Rekening Bank</label>
                                                <select name="bank" class="form-control" required="required" style="width:100%">
                                                <option value="">- Pilih -</option>
                                                <?php 
                                                $bank = mysqli_query($koneksi,"SELECT * FROM bank");
                                                while($b = mysqli_fetch_array($bank)){
                                                    ?>
                                                    <option <?php if($d['dana_bank'] == $b['bank_id']){echo "selected='selected'";} ?> value="<?php echo $b['bank_id']; ?>"><?php echo $b['bank_nama']; ?></option>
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

                                    <div class="modal fade" id="lihat_transaksi_<?php echo $d['dana_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Lihat Bukti Upload</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                            <div class="modal-body">
                                            <embed src="../gambar/bukti/<?php echo $d['dana_foto']; ?>" type="application/pdf" width="100%" height="400px" />
                                            </div>
                                            <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                                            </div>
                                        </div>
                                        </div>
                                    </div>

                                    <!-- modal hapus -->
                                    <div class="modal fade" id="hapus_transaksi_<?php echo $d['dana_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                            <a href="dana_hapus.php?id=<?php echo $d['dana_id'] ?>" class="btn btn-primary">Hapus</a>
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
