<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Dana Masuk </h1>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Dana Pemasukan</h6>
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

                                </tr>
                                <?php 
                            }
                            $data1 = mysqli_query($koneksi,"SELECT * FROM piutang where piutang_status = 'Belum'");
                            while($d = mysqli_fetch_array($data1)){
                                $arraymasuk1[] = $d['piutang_nominal'];
                                $jumlahmasuk1 = array_sum($arraymasuk1);
                            }
                            $data = mysqli_query($koneksi,"SELECT * FROM piutang where piutang_status = 'Lunas'");
                            while($d = mysqli_fetch_array($data)){
                                $arraymasuk[] = $d['piutang_nominal'];
                                $jumlahmasuk = array_sum($arraymasuk);
                            }
                            ?>
                            
                            </tbody>
                            <thfoot>
                                <th class ="text-center" colspan="3">Total Jumlah</th>
                                <th class ="text-center">Rp. <?=number_format($jumlahmasuk,2,',','.');?> ,-</th>
                                <th class ="text-center" bgcolor="red">Rp. <?=number_format($jumlahmasuk1,2,',','.');?> ,-</th>
                                <th style="background:#ddd"></th>
                            </thfoot>  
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
