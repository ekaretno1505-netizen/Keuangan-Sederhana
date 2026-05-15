<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
<div class="container-fluid">
 <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Pendapatan dan Pengeluaran Supir</h1>
            </div>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Data Pendapatan dan Pengeluaran Supir </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="0.5%" rowspan="2">No</th>
                                    <th width="13%" rowspan="2" class="text-center">Tanggal</th>
                                    <th rowspan="2" class="text-center">Nama</th>
                                    <th rowspan="2" class="text-center">Gaji</th>
                                    <th rowspan="2" class="text-center">Keterangan</th>
                                    <th colspan="2" class="text-center">Jenis</th>
                                    <th rowspan="2" width="15%" class="text-center"></th>
                                </tr>
                                <tr>
                                    <th class="text-center">Pendapatan</th>
                                    <th class="text-center">Pengeluaran</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                
                                $no = 1;
                                $id  = $_GET['id'];
                                $data = mysqli_query($koneksi, "SELECT * FROM ppsupir, supir where ppsupir_supir=$id and supir_id = $id and ppsupir_tanggal BETWEEN '".$_GET['dari']."' and '".$_GET['ke']."'");
                                while ($d=mysqli_fetch_array($data)){
                            ?>
                                    <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($d['ppsupir_tanggal'])); ?></td>
                                    <td><?php echo $d['supir_nama']; ?></td>
                                    <td><?php echo "Rp. ".number_format($d['ppsupir_gaji'],2,',','.')." ,-"; ?></td>
                                    <td class="text-center"><?php echo $d['ppsupir_keterangan']; ?></td>
                                    <td class="text-center">
                                        <?php 
                                        if($d['ppsupir_jenis'] == "Pendapatan"){
                                        echo "Rp. ".number_format($d['ppsupir_nominal'],2,',','.')." ,-";
                                        }else{
                                        echo "-";
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                        if($d['ppsupir_jenis'] == "Pengeluaran"){
                                        echo "Rp. ".number_format($d['ppsupir_nominal'],2,',','.')." ,-";
                                        }else{
                                        echo "-";
                                        }
                                        ?>
                                    </td>
                                    <td> 
                                  <?php
                                  }
                                    $jumlahmasuk1=0;
                                    $jumlahmasuk=0;
                                    $total=0;
                                    $data = mysqli_query($koneksi,"SELECT * FROM ppsupir, supir where  ppsupir_jenis = 'Pendapatan' and ppsupir_supir=$id and supir_id = $id and ppsupir_tanggal BETWEEN '".$_GET['dari']."' and '".$_GET['ke']."'");
                                    while($d = mysqli_fetch_array($data)){
                                        $arraymasuk[] = $d['ppsupir_nominal'];
                                        $arraymasuk1[] = $d['ppsupir_gaji'];
                                        $jumlahmasuk = array_sum($arraymasuk);
                                        $jumlahmasuk1 = array_sum($arraymasuk1);
                                 }
                                    $jumlahkeluar=0;
                                    $data = mysqli_query($koneksi,"SELECT * FROM ppsupir, supir where  ppsupir_jenis = 'Pengeluaran' and ppsupir_supir=$id and supir_id = $id and ppsupir_tanggal BETWEEN '".$_GET['dari']."' and '".$_GET['ke']."'");
                                    while($d = mysqli_fetch_array($data)){
                                        $arraykeluar[] = $d['ppsupir_nominal'];
                                        $jumlahkeluar = array_sum($arraykeluar);
                                    }
                                    $total = $jumlahmasuk - $jumlahkeluar;
                                  ?>
                                    </td>   
                            </tbody>
                            <thfoot>
                                <th class ="text-center" colspan="3">Total Jumlah</th>
                                <th class ="text-center">Rp. <?=number_format($jumlahmasuk1,2,',','.');?> ,-</th>
                                <th class = ></th>
                                <th class ="text-center">Rp. <?=number_format($jumlahmasuk,2,',','.');?> ,-</th>
                                
                                <th class ="text-center">Rp. <?=number_format($jumlahkeluar ,2,',','.');?> ,-</th>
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
