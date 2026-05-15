                <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Laporan Piutang
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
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
                                $jumlahutang=0;
                                $no = 1;
                                $piutang=mysqli_query($koneksi,"SELECT * FROM piutang WHERE piutang_tanggal BETWEEN '".$_GET['dari6']."' and '".$_GET['ke6']."'");
                                while ($utang=mysqli_fetch_array($piutang)){
                                $arrayutang[] = $utang['piutang_nominal'];
                                $jumlahutang = array_sum($arrayutang);
                            ?>
                                    <tr>
                                    <td class ="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo $utang['piutang_nama']; ?></td>
                                    <td class ="text-center"><?php echo date('d-m-Y', strtotime($utang['piutang_tanggal'])); ?></td>
                                    <td><?php echo "Rp. ".number_format($utang['piutang_nominal'],2,',','.')." ,-"; ?></td>
                                    <td><?php echo $utang['piutang_keterangan']; ?></td>
                                    <td class ="text-center"><?php echo $utang['piutang_status']; ?></td>
                                    </tr>  
                            <?php } ?>
                            </tbody>
                            
                            
                            <thfoot>
                                <th class ="text-center"></th>
                                <th class ="text-center">Total Jumlah</th>    
                                <th class ="text-center"></th>
                                <th class ="text-center">Rp. <?=number_format($jumlahutang,2,',','.');?> ,-</th>
                                <th class ="text-center"></th>    
                                <th class ="text-center"></th>
                            </thfoot>
                        </table>
                    </div>
                </div>
            </div>