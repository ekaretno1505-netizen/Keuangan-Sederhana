<div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Laporan Aktifitas</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th class ="text-center" width="1%">No </th>
                                    <th class ="text-center">No. Ref</th>
                                    <th class ="text-center" width="15%">Nama Bank</th>
                                    <th class ="text-center">Tanggal</th> 
                                    <th class ="text-center">Nominal</th> 
                                    <th class ="text-center">Jenis</th> 
                                    <th class ="text-center">Data</th>    
                                </tr>
                            </thead>
                           
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $aktifitas = 0;
                                $no = 1;
                                $data = mysqli_query($koneksi,"SELECT * FROM histori, bank  where  histori_tgl BETWEEN '".$_GET['dari5']."' and '".$_GET['ke5']."'");
                                while ($d=mysqli_fetch_array($data)){
                                    $arrayakti[] = $d['histori_nominal'];
                                    $aktifitas = array_sum($arrayakti);

                            ?>
                                    <tr>
                                    <td class ="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo $d['histori_ref']; ?></td>   
                                    <td><?php echo $d['bank_nama']; ?></td>
                                    <td><?php echo $d['histori_tgl']; ?></td>
                                    <td><?php echo "Rp. ".number_format($d['histori_nominal'],2,',','.')." ,-";?></td>
                                    <td><?php echo $d['histori_jenis']; ?></td>
                                    <td><?php echo $d['histori_data']; ?></td>
                                    </tr>  
                            </tbody>
                            <?php } ?>
                            <thfoot>
                                <th class ="text-center"></th>
                                <th class ="text-center"></th>
                                <th class ="text-center"></th>
                                <th class ="text-center">Total Jumlah</th>
                                <th class ="text-center">Rp. <?=number_format($aktifitas,2,',','.');?> ,-</th>    
                                <th class ="text-center"></th>
                                <th class ="text-center"></th>
                                
                            </thfoot>
                            
                        </table>
                    </div>
                </div>
            </div>