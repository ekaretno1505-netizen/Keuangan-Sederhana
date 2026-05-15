<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Kas Bank</h1>
                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#exampleModal">
                        <i class="fa fa-plus"></i> &nbsp Tambah Bank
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
            <form action="bank_act.php" method="post">
              <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Tambah bank</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">

                      <div class="form-group">
                        <label>Nama bank</label>
                        <input type="hidden" name="id" required="required" class="form-control" placeholder="Masukkan Nama bank..">
                        <input type="text" name="nama" required="required" class="form-control" placeholder="Masukkan Nama bank..">
                      </div>

                      <div class="form-group">
                        <label>Nama Pemilik Rekening</label>
                        <input type="text" name="pemilik" class="form-control" placeholder="Masukkan Nama pemiliki rekening bank..">
                      </div>

                      <div class="form-group">
                        <label>Nomor Rekening</label>
                        <input type="text" name="nomor" class="form-control" placeholder="Masukkan Nomor rekening bank..">
                      </div>

                      <div class="form-group">
                        <label>Saldo Awal</label>
                        <input type="number" name="saldo" required="required" class="form-control" placeholder="Masukkan Saldo bank..">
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
                    <h6 class="m-0 font-weight-bold text-primary">Data Kas Bank</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered  table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%" class= "text-center">No</th>
                                    <th class= "text-center">Nama Bank</th>
                                    <th class= "text-center">Pemilik Rekening</th>
                                    <th class= "text-center">Nomor Rekening</th>
                                    <th class= "text-center">Saldo</th>
                                    <th width="8%" class= "text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM bank");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                                    <tr>
                                    <td class ="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo $d['bank_nama']; ?></td>
                                    <td><?php echo $d['bank_pemilik']; ?></td>
                                    <td><?php echo $d['bank_nomor']; ?></td>
                                    <td><?php echo "Rp. ".number_format($d['bank_saldo'],2,',','.')." ,-"; ?></td>
                                    <td>
                                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_bank_<?php echo $d['bank_id'] ?>">
                                        <i class="fa fa-cog"></i>
                                        </button>
                                        <?php
                                        if($d['bank_id'] > 12 ){
                                      ?>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_bank_<?php echo $d['bank_id'] ?>">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <?php
                                        }
                                        ?>
                                        <form action="bank_update.php" method="post">
                                            <div class="modal fade" id="edit_bank_<?php echo $d['bank_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                        <label>Nama bank</label>
                                                        <input type="hidden" name="id" required="required" class="form-control" placeholder="Nama bank .." value="<?php echo $d['bank_id']; ?>">
                                                        <input type="text" name="nama" style="width:100%" required="required" class="form-control" placeholder="Nama bank .." value="<?php echo $d['bank_nama']; ?>">
                                                    </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Nama Pemilik Rekening</label>
                                                        <input type="text" name="pemilik" style="width:100%" class="form-control" placeholder="Nama pemiliki rekening bank .." value="<?php echo $d['bank_pemilik']; ?>">
                                                    </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Nomor Rekening</label>
                                                        <input type="text" name="nomor" style="width:100%" class="form-control" placeholder="Nomor rekening bank .." value="<?php echo $d['bank_nomor']; ?>">
                                                    </div>

                                                    <div class="form-group" style="margin-bottom:15px;width: 100%">
                                                        <label>Saldo Awal</label>
                                                        <input type="number" name="saldo" style="width:100%" required="required" class="form-control" placeholder="Saldo bank .." value="<?php echo $d['bank_saldo']; ?>">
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
                                        <div class="modal fade" id="hapus_bank_<?php echo $d['bank_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                    <p>Semua data yang berhubungan dengan akun bank ini akan dipindah ke akun bank default.</p>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                    <a href="bank_hapus.php?id=<?php echo $d['bank_id'] ?>" class="btn btn-primary">Hapus</a>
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
