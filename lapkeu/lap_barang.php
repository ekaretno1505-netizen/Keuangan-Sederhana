<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Barang</h1>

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
 
                <div class="clearfix"></div>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Jenis </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%">No</th>
                                    <th class= "text-center">ID Barang</th>
                                    <th class= "text-center">Kategori</th>
                                    <th class= "text-center">Nama Barang</th>
                                    <th class= "text-center">Satuan</th>
                                    <th class= "text-center">Stok</th>
                                    <th class= "text-center">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                              
                            <?php 
                                include '../koneksi.php';
                                $totalBeli = 0;
                                $totalJual = 0;
                                $totalStok = 0;
                                $no=1;
                                $data = mysqli_query($koneksi,"select barang.*, jenis.jenis_id, jenis.jenis_nama
                                from barang inner join jenis on barang.barang_jenis_id = jenis.jenis_id ");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                                    
                                <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo $d['barang_id']?></td>
                                    <td class="text-center"><?php echo $d['jenis_nama'];?></td>
                                    <td class="text-center"><?php echo $d['barang_nama']; ?></td>
                                    <td class="text-center"><?php echo $d['barang_satuan']; ?></td>
                                    <td class="text-center">
                                    <?php if($d['barang_stok'] == '0'){?>
                                    <button class="btn btn-danger btn-sm"> Habis</button>
                                    <?php }else{?>
                                    <?php echo $d['barang_stok'];?>
                                    <?php }?></td>
                                    <td class="text-center"><?php echo  "Rp. ".number_format($d['barang_harga'],2,',','.')." ,-"; ?></td>

                                </tr>
                            </tbody>
                            <?php
                                  $totalJual += $d['barang_harga'] * $d['barang_stok'];
                                  $totalStok += $d['barang_stok'];
                                  ?>
                                <?php 
                            }
                            ?>
                            <tfoot>
                              <tr>
                                  <th class="text-center" colspan="5">Total </td>
                                  <th class="text-center"><?php echo $totalStok;?></td>
                                  <th class="text-center">Rp.<?php echo number_format($totalJual,2,',','.');?>,-</td>
                              </tr>
                           </tfoot>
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
