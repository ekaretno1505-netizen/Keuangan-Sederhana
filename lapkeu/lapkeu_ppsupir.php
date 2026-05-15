<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Pendapatan Supir  </h1>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Pendapatan Supir</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="0.5%">No</th>
                                    <th width="13%" class="text-center">Tanggal</th>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Jenis</th>
                                    <th class="text-center">Nominal</th>
                                    <th class="text-center">Gaji</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM ppsupir, supir where ppsupir_supir=supir_id and  ppsupir_jenis = 'Pendapatan' ");
                                while($d = mysqli_fetch_array($data)){
                                    $arraymasuk[] = $d['ppsupir_nominal'];
                                    $arraymasuk1[] = $d['ppsupir_gaji'];
                                    $jumlahmasuk = array_sum($arraymasuk);
                                    $jumlahmasuk1 = array_sum($arraymasuk1);
                                    $total = $jumlahmasuk + $jumlahmasuk1;
                                    ?>
                                    <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($d['ppsupir_tanggal'])); ?></td>
                                    <td><?php echo $d['supir_nama']; ?></td>
                                    <td><?php echo $d['ppsupir_jenis']; ?></td>
                                    <td><?php echo"Rp. ".number_format($d['ppsupir_nominal'],2,',','.')." ,-"; ?></td>
                                    <td><?php echo "Rp. ".number_format($d['ppsupir_gaji'],2,',','.')." ,-"; ?></td>    

                                </tr>
                                <?php 
                            }
                            ?>
                            
                            </tbody>
                            <thfoot>
                                <th class ="text-center" colspan="4">Total Jumlah</th>
                                <th class ="text-center">Rp. <?=number_format($jumlahmasuk,2,',','.');?> ,-</th>
                                <th class ="text-center">Rp. <?=number_format($jumlahmasuk1,2,',','.');?> ,-</th>
                                <th class ="text-center" bgcolor="red">Rp. <?=number_format($total,2,',','.');?> ,-</th>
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
