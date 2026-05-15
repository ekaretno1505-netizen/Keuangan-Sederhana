<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Transaksi Barang Keluar</h1>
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
            			
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Transaksi Barang Keluar</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-bordered  table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                      <thead>
                        <tr>
                          <th width="1%">No</th>
                          <th class="text-center">Tanggal</th>
                          <th class="text-center">Nota</th>
                          <th class="text-center">Nama Barang</th>
                          <th class="text-center">Nama Supir</th>
                          <th class="text-center">Harga</th>
                          <th class="text-center">Jumlah</th>
                          <th class="text-center">Subtotal</th>
                       </tr>
                      </thead>
                      <tbody>
                            <?php 
                                  include '../koneksi.php';
                                  $no=1;
                                  $data = mysqli_query($koneksi,"SELECT * FROM nota, barang where n_barang=barang_id");
                                  while($d = mysqli_fetch_array($data)){
                                    ?>
                                  <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($d['n_tgl'])); ?></td>
                                    <td><?php echo $d['n_nota']; ?></td>
                                    <td><?php echo $d['barang_nama']; ?></td>
                                    <td><?php echo $d['n_supir']; ?></td>
                                    <td><?php echo "Rp. ".number_format($d['n_harga'],2,',','.')." ,-"; ?></td>
                                    <td><?php echo $d['n_jumlah']; ?></td>
                                    <td><?php echo "Rp. ".number_format($d['n_subtotal'],2,',','.')." ,-"; ?></td>
                                  </tr>
                                   
                            <?php
                                  }
                                  $pemasukan=mysqli_query($koneksi,"SELECT * FROM nota ");
                                    while ($masuk=mysqli_fetch_array($pemasukan)){
                                    $arraymasuk[] = $masuk['n_subtotal'];
                                    $jumlahmasuk = array_sum($arraymasuk);
                                  }
                                  ?>
                            <tfoot>
                              <tr>
                                  <th class="text-center" colspan="7">Total </td>
                                  <th class="text-center">Rp.<?php echo number_format($jumlahmasuk,2,',','.');?>,-</td>
                              </tr>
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
