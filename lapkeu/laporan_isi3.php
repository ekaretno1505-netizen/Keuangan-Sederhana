                <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Laporan Pengeluaran Supir</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th class ="text-center" width="1%">No </th>
                                    <th class ="text-center" width="15%">Tanggal</th>
                                    <th class ="text-center">Nama</th> 
                                    <th class ="text-center">Jumlah</th>    
                                    <th class ="text-center">Keterangan</th>
                                </tr>
                            </thead>
                           
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $jumlahkeluar=0;
                                $no = 1;
                                $data = mysqli_query($koneksi, "SELECT * FROM ppsupir, supir where supir_id=ppsupir_supir and ppsupir_jenis = 'Pengeluaran' and ppsupir_tanggal BETWEEN '".$_GET['dari3']."' and '".$_GET['ke3']."'");
                                while ($d=mysqli_fetch_array($data)){
                                    $arraykeluar[] = $d['ppsupir_nominal'];
                                    $jumlahkeluar = array_sum($arraykeluar);

                            ?>
                                    <tr>
                                    <td class ="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo $d['ppsupir_tanggal']; ?></td>
                                    <td><?php echo $d['supir_nama']; ?></td>
                                    <td><?php echo "Rp. ".number_format($d['ppsupir_nominal'],2,',','.')." ,-";?></td>
                                    <td><?php echo $d['ppsupir_keterangan']?></td>
                                    </tr>  
                            <?php } ?>
                            </tbody>
                            <thfoot>
                                <th class ="text-center" colspan="3">Total Jumlah</th>
                                <th class ="text-center">Rp. <?=number_format($jumlahkeluar,2,',','.');?> ,-</th>    
                                <th class ="text-center" colspan="3"></th>
                            </thfoot>
                           
                        </table>
                    </div>
                </div>
            </div>