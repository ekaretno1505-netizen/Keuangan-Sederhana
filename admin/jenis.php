<?php include '../template/header1.php';?>
<!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Jenis Barang</h1>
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
                ?> 
                <form method="POST" action="jenis_act.php">
                    <table>
                        <tr>
                            <td style="width:25pc;"><input type="text" class="form-control" required name="jenis"
                                    placeholder="Masukkan Jenis Barang Baru"></td>
                            <td style="padding-left:10px;"><button id="tombol-simpan" class="btn btn-info"><i class="fa fa-plus"></i>
                                    Tambah Data</button></td>
                        </tr>
                    </table>
                </form>
                <br />
                <div class="row">
                        <!-- Area Chart -->
                        <div class="col-xl-8 col-lg-7">
                        <div class="card shadow mb-4">
                            <!-- Card Header - Dropdown -->
                            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Data Jenis </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%">No</th>
                                    <th class="text-center" width="25%">Jenis</th>
                                    <th class="text-center" width="25%">Tanggal Input</th>
                                    <th width="6%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM jenis");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                                    <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo $d['jenis_nama']?></td>
                                    <td class="text-center"><?php echo $d['jenis_tgl_input']; ?></td>
                                    <td> 
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_transaksi_<?php echo $d['jenis_id'] ?>">
                                    <i class="fa fa-cog"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_transaksi_<?php echo $d['jenis_id'] ?>">
                                    <i class="fa fa-trash"></i>
                                    </button>

                                <form action="jenis_update.php" method="post" enctype="multipart/form-data">
                                    <div class="modal fade" id="edit_transaksi_<?php echo $d['jenis_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Edit Jenis</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Jenis</label>
                                                    <input type="hidden" name="id" value="<?php echo $d['jenis_id'] ?>">
                                                    <input type="text"   name="jenis" required="required" class="form-control datepicker2" value="<?php echo $d['jenis_nama'] ?>">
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
                                    <div class="modal fade" id="hapus_transaksi_<?php echo $d['jenis_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                            <a href="jenis_hapus.php?id=<?php echo $d['jenis_id'] ?>" class="btn btn-primary">Hapus</a>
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
