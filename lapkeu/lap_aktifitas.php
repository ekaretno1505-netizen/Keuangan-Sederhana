<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Kegiatan Keluar Masuk Dana</h1>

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
                    <h6 class="m-0 font-weight-bold text-primary">Data Aktifitas </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%">No</th>
                                    <th class= "text-center">Tanggal</th>
                                    <th class= "text-center">Nomor Bank</th>
                                    <th class= "text-center">Nama</th>
                                    <th class= "text-center">Nominal</th>
                                    <th class= "text-center">Jenis</th>
                                    <th class= "text-center">No. Ref</th>
                                </tr>
                            </thead>
                            <tbody>
                              
                            <?php 
                                include '../koneksi.php';
                                $totalBeli = 0;
                                $totalJual = 0;
                                $totalStok = 0;
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM histori, bank");
                                $data1 = mysqli_query($koneksi,"SELECT * FROM histori where histori_jenis = 'Pemasukan'");
                                while($e = mysqli_fetch_array($data1)){
                                  $arraymasuk1[] = $e['histori_nominal'];
                                  $jumlahmasuk1 = array_sum($arraymasuk1);
                                }
                                $data2 = mysqli_query($koneksi,"SELECT * FROM histori where histori_jenis = 'Pengeluaran'");
                                while($e = mysqli_fetch_array($data2)){
                                  $arraykeluar1[] = $e['histori_nominal'];
                                  $jumlahkeluar1 = array_sum($arraykeluar1);
                                }
                                $sisa = $jumlahmasuk1-$jumlahkeluar1;
                                while($d = mysqli_fetch_array($data)){
                                    
                                    ?>
                                    
                                <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo $d['histori_tgl']?></td>
                                    <td class="text-center"><?php echo $d['histori_bank']?></td>
                                    <td class="text-center"><?php echo $d['bank_pemilik'];?></td>
                                    <td class="text-center">Rp.<?php echo number_format($d['histori_nominal'],2,',','.'); ?>,-</td>
                                    <td class="text-center"><?php echo $d['histori_jenis']; ?></td>
                                    <td class="text-center"><?php echo $d['histori_ref']; ?></td>
                                </tr>
                            </tbody>
                            <?php
                            }
                            
                            ?>
                            <tfoot>
                              <tr>
                                
                                  <th class="text-center" colspan="2">Total Masuk</td>
                                  <th class="text-center">Rp.<?php echo number_format($jumlahmasuk1,2,',','.');?>,-</td>
                                  <th class="text-center" colspan="1">Total keluar</td>
                                  <th class="text-center">Rp.<?php echo number_format($jumlahkeluar1,2,',','.');?>,-</td>
                                  <th class="text-center">Sisa</td>
                                  <th class="text-center">Rp.<?php echo number_format($sisa,2,',','.');?>,-</td>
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
