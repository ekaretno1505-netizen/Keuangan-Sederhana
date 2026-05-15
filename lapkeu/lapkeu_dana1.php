<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Dana Keluar</h1>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Dana Pengeluaran</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%">No</th>
                                    <th width="13%" class="text-center">No. Ref</th>
                                    <th width="13%" class="text-center">Tanggal</th>
                                    <th class="text-center">Jenis</th>
                                    <th class="text-center">Nominal</th>
                                    <th class="text-center">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $jumlahmasuk=0;
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM dana  WHERE dana_jenis='Pengeluaran'");
                                while($d = mysqli_fetch_array($data)){
                                    $arraymasuk[] = $d['dana_nominal'];
                                    $jumlahmasuk = array_sum($arraymasuk);
                                    ?>
                                    <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo $d['dana_ref'] ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($d['dana_tanggal'])); ?></td>
                                    <td class="text-center"><?php echo $d['dana_jenis'] ?></td>
                                    <td class="text-center"><?php echo "Rp. ".number_format($d['dana_nominal'],2,',','.')." ,-"?></td>
                                    <td class="text-center"><?php echo $d['dana_keterangan']; ?></td>
                                </tr>
                                <?php 
                            }
                            ?>
                                    </td>   
                            </tbody>
                            <thfoot>
                                <th class ="text-center" colspan="4">Total Jumlah</th>
                                <th class ="text-center">Rp. <?=number_format($jumlahmasuk,2,',','.');?> ,-</th>
                                <th class ="text-center"></th>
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
