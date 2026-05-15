<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Laporan</h1>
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
                    <h6 class="m-0 font-weight-bold text-primary">Laporan</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                            <tr>
                                <th  width="13%" class= "text-center">Nama</th>
                                <th  width="13%" class= "text-center">Jumlah Transaksi </th>
                                <th  width="13%" class= "text-center">Jumlah Total Uang</th>
                                <th width="13%" class= "text-center">Aksi</th></tr>
                      
                            </thead>
                            <tbody>
                            <?php 
                                $jumlahmasuk = 0;
                                $pemasukan=mysqli_query($koneksi,"SELECT * FROM dana where dana_jenis = 'Pemasukan'");
                                while ($masuk=mysqli_fetch_array($pemasukan)){
                                $arraymasuk[] = $masuk['dana_nominal'];
                                $jumlahmasuk = array_sum($arraymasuk);
                                }
                                
                                $jumlahkeluar=0;
                                $pengeluaran=mysqli_query($koneksi,"SELECT * FROM dana where dana_jenis = 'Pengeluaran'");
                                while ($keluar=mysqli_fetch_array($pengeluaran)){
                                $arraykeluar[] = $keluar['dana_nominal'];
                                $jumlahkeluar = array_sum($arraykeluar);
                                }
                               
                                $jumlahmasuk1 = 0;
                                $pendapatan=mysqli_query($koneksi,"SELECT * FROM ppsupir where ppsupir_jenis = 'Pendapatan'");
                                while ($masuk1=mysqli_fetch_array($pendapatan)){
                                $arraymasuk1[] = $masuk1['ppsupir_nominal'];
                                $jumlahmasuk1 = array_sum($arraymasuk1);
                                }
                                
                                $jumlahkeluar1 = 0;
                                $pengeluaran1=mysqli_query($koneksi,"SELECT * FROM ppsupir where ppsupir_jenis = 'Pengeluaran'");
                                while ($keluar1=mysqli_fetch_array($pengeluaran1)){
                                $arraykeluar1[] = $keluar1['ppsupir_nominal'];
                                $jumlahkeluar1 = array_sum($arraykeluar1);
                                }
                                
                                $jumlahmasuk2 = 0;
                                $pengeluaran2=mysqli_query($koneksi,"SELECT * FROM nota");
                                while ($keluar2=mysqli_fetch_array($pengeluaran2)){
                                $arraykeluar2[] = $keluar2['n_total'];
                                $jumlahmasuk2 = array_sum($arraykeluar2);
                                }

                                $aktifitas = 0;
                

                                $jumlahutang=0;
                                $piutang=mysqli_query($koneksi,"SELECT * FROM piutang");
                                while ($utang=mysqli_fetch_array($piutang)){
                                $arrayutang[] = $utang['piutang_nominal'];
                                $jumlahutang = array_sum($arrayutang);
                                }

                                $totalJual=0;
                                $barang=mysqli_query($koneksi,"SELECT * FROM barang");
                                while ($brg=mysqli_fetch_array($barang)){

                                $totalJual += $brg['barang_harga'] * $brg['barang_stok'];
                                }


                                $query1 = mysqli_query($koneksi,"SELECT dana_id FROM dana where dana_jenis = 'Pemasukan'");
                                $query1 = mysqli_num_rows($query1);

                                $query2 = mysqli_query($koneksi,"SELECT dana_id FROM dana  where dana_jenis = 'Pengeluaran'");
                                $query2 = mysqli_num_rows($query2);

                                $query3 = mysqli_query($koneksi,"SELECT ppsupir_id FROM ppsupir  where ppsupir_jenis = 'Pendapatan'");
                                $query3 = mysqli_num_rows($query3);

                                $query4 = mysqli_query($koneksi,"SELECT ppsupir_id FROM ppsupir  where ppsupir_jenis = 'Pengeluaran'");
                                $query4 = mysqli_num_rows($query4);

                                $query5 = mysqli_query($koneksi,"SELECT n_id FROM nota");
                                $query5 = mysqli_num_rows($query5);

                                $query6 = mysqli_query($koneksi,"SELECT histori_id FROM histori");
                                $query6 = mysqli_num_rows($query6);
                                
                                $query7 = mysqli_query($koneksi,"SELECT piutang_id FROM piutang");
                                $query7 = mysqli_num_rows($query7);

                                $query8 = mysqli_query($koneksi,"SELECT barang_id FROM barang");
                                $query8 = mysqli_num_rows($query8);
                                $no = 1;
                                ?>
                                <tr>
                                    <td>Pemasukan Dana</td>
                                    <td><?=$query1?></td>
                                    <td>Rp. <?=number_format($jumlahmasuk,2,',','.');?> ,-</td>
                                    <td>
                                        <a href="../lapkeu/lapkeu_dana.php" type="button" class="btn btn-success btn-md"><i class="fa fa-archive"></i></a>
                                        <button type="button" class="btn btn-primary btn-md" data-toggle="modal" data-target="#lihat_PD"><i class="fa fa-eye"></i></button>
                                        <form action="../lapkeu/laporan_lihat.php" method="get">
                                            <div class="modal fade" id="lihat_PD" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="exampleModalLabel">Lihat Pemasukan Dana</h4>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            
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
                                </tr>

                                <tr>
                                    <td>Pengeluaran Dana</td>
                                    <td><?=$query2?></td>
                                    <td>Rp. <?=number_format($jumlahkeluar,2,',','.');?> ,-</td>
                                    <td>
                                        <a href="../lapkeu/lapkeu_dana1.php" type="button" class="btn btn-success btn-md"><i class="fa fa-archive"></i></a>
                                        <button type="button" class="btn btn-primary btn-md" data-toggle="modal" data-target="#lihat_PD1"><i class="fa fa-eye"></i></button>
                                        <form action="../lapkeu/laporan_lihat.php" method="get">
                                            <div class="modal fade" id="lihat_PD1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title" id="exampleModalLabel">Lihat Pengeluaran Dana</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                        </div>
                                                        <div class="modal-body">
                                                                
                                                                    <div class="row g-3 align-items-center">
                                                                        <div class="col-auto">
                                                                            <label class="col-form-label">Periode</label>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="dari1" required>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            -
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="ke1" required>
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
                                </tr>    
                                
                                 <tr>
                                    <td>Pendapatan Supir</td>
                                    <td><?=$query3?></td>
                                    <td>Rp. <?=number_format($jumlahmasuk1,2,',','.');?> ,-</td>
                                    <td>
                                        <a href="../lapkeu/lapkeu_ppsupir.php"  type="button" class="btn btn-success btn-md"><i class="fa fa-archive"></i></a>
                                        <button type="button" class="btn btn-primary btn-md" data-toggle="modal" data-target="#lihat_PS"><i class="fa fa-eye"></i></button>
                                        <form action="../lapkeu/laporan_lihat.php" method="get">
                                            <div class="modal fade" id="lihat_PS" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title" id="exampleModalLabel">Lihat Pendapatan Supir</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                        </div>
                                                        <div class="modal-body">
                                                                
                                                                    <div class="row g-3 align-items-center">
                                                                        <div class="col-auto">
                                                                            <label class="col-form-label">Periode</label>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="dari2" required>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            -
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="ke2" required>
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
                                </tr> 

                                <tr>
                                    <td>Pengeluaran Supir</td>
                                    <td><?=$query4?></td>
                                    <td>Rp. <?=number_format($jumlahkeluar1,2,',','.');?>,-</td>
                                    <td>
                                        <a href="../lapkeu/lapkeu_ppsupir1.php"  type="button" class="btn btn-success btn-md"><i class="fa fa-archive"></i></a>
                                        <button type="button" class="btn btn-primary btn-md" data-toggle="modal" data-target="#lihat_PS1"><i class="fa fa-eye"></i></button>
                                        <form action="../lapkeu/laporan_lihat.php" method="get">
                                            <div class="modal fade" id="lihat_PS1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title" id="exampleModalLabel">Lihat Pengeluaran Supir</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                        </div>
                                                        <div class="modal-body">
                                                                
                                                                <div class="row g-3 align-items-center">
                                                                    <div class="col-auto">
                                                                        <label class="col-form-label">Periode</label>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <input type="date" class="form-control" name="dari3" required>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        -
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <input type="date" class="form-control" name="ke3" required>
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
                                </tr> 

                                <tr>
                                    <td>Transaksi Barang Keluar</td>
                                    <td><?=$query5?></td>
                                    <td>Rp. <?=number_format($jumlahmasuk2,2,',','.');?> ,-</td>
                                    <td>
                                        <a href="../lapkeu/lapkeu_jual.php" type="button" class="btn btn-success btn-md"><i class="fa fa-archive"></i></a>
                                        <button type="button" class="btn btn-primary btn-md" data-toggle="modal" data-target="#lihat_transaksi"><i class="fa fa-eye"></i></button>
                                        <form action="../lapkeu/laporan_lihat.php" method="get">
                                            <div class="modal fade" id="lihat_transaksi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title" id="exampleModalLabel">Lihat transaksi</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                        </div>
                                                    <div class="modal-body">
                                                                
                                                                    <div class="row g-3 align-items-center">
                                                                        <div class="col-auto">
                                                                            <label class="col-form-label">Periode</label>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="dari4" required>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            -
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="ke4" required>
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
                                </tr> 
                                <tr>
                                    <td>Histori</td>
                                    <td><?=$query6?></td>
                                    <td>Rp. <?=number_format($aktifitas,2,',','.');?> ,-</td>
                                    <td>
                                        <a href="../lapkeu/lap_aktifitas.php" type="button" class="btn btn-success btn-md"><i class="fa fa-archive"></i></a>
                                        <button type="button" class="btn btn-primary btn-md" data-toggle="modal" data-target="#lihat_aktifi"><i class="fa fa-eye"></i></button>
                                        <form action="../lapkeu/laporan_lihat.php" method="get">
                                            <div class="modal fade" id="lihat_aktifi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title" id="exampleModalLabel">Lihat Aktifitas</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                        </div>
                                                    <div class="modal-body">
                                                                
                                                                    <div class="row g-3 align-items-center">
                                                                        <div class="col-auto">
                                                                            <label class="col-form-label">Periode</label>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="dari5" required>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            -
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="ke5" required>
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
                                </tr> 
                                <tr>
                                    <td>Piutang</td>
                                    <td><?=$query7?></td>
                                    <td>Rp. <?=number_format($jumlahutang,2,',','.');?> ,-</td>
                                    <td>
                                        <a href="../lapkeu/lapkeu_piutang.php" type="button" class="btn btn-success btn-md"><i class="fa fa-archive"></i></a>
                                        <button type="button" class="btn btn-primary btn-md" data-toggle="modal" data-target="#lihat_utang"><i class="fa fa-eye"></i></button>
                                        <form action="../lapkeu/laporan_lihat.php" method="get">
                                            <div class="modal fade" id="lihat_utang" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title" id="exampleModalLabel">Lihat Piutang</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                        </div>
                                                    <div class="modal-body">
                                                                
                                                                    <div class="row g-3 align-items-center">
                                                                        <div class="col-auto">
                                                                            <label class="col-form-label">Periode</label>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="dari6" required>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            -
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <input type="date" class="form-control" name="ke6" required>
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
                                </tr> 
                                <tr>
                                    <td>Barang</td>
                                    <td><?=$query7?></td>
                                    <td>Rp. <?=number_format($totalJual,2,',','.');?> ,-</td>
                                    <td>
                                        <a href="../lapkeu/lap_barang.php" type="button" class="btn btn-success btn-md"><i class="fa fa-archive"></i></a>
                                    </td>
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
