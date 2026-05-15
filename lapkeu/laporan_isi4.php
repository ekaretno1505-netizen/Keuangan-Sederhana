                <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Laporan Transaksi</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th class ="text-center" width="1%">No </th>
                                    <th class ="text-center" width="15%">Tanggal</th>
                                    <th class ="text-center">Nota</th> 
                                    <th class ="text-center">Nama Supir</th> 
                                    <th class ="text-center">Nama Barang</th> 
                                    <th class ="text-center">SubTotal</th>    
                                    <th class ="text-center">Status</th>
                                </tr>
                            </thead>
                           
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $jumlahkeluar=0;
                                $no = 1;
                                $data = mysqli_query($koneksi, "SELECT * FROM barang, supir, nota where n_supir= supir_id and n_barang = barang_id  and n_tgl BETWEEN '".$_GET['dari4']."' and '".$_GET['ke4']."'");
                                while ($d=mysqli_fetch_array($data)){
                                    $arraykeluar[] = $d['n_subtotal'];
                                    $jumlahkeluar = array_sum($arraykeluar);
                            ?>
                                    <tr>
                                    <td class ="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo $d['n_tgl']; ?></td>
                                    <td><?php echo $d['n_nota']; ?></td>
                                    <td><?php echo $d['supir_nama']; ?></td>
                                    <td><?php echo $d['barang_nama']; ?></td>
                                    <td><?php echo "Rp. ".number_format($d['n_subtotal'],2,',','.')." ,-";?></td>
                                    <td><?php echo $d['n_status']; ?></td>
                                    </tr>  
                            </tbody>
                            <?php } ?>
                            <thfoot>
                            <th class ="text-center"></th>
                            <th class ="text-center"></th>
                            <th class ="text-center"></th>
                            <th class ="text-center"></th>
                                <th class ="text-center">Total Jumlah</th>
                                <th class ="text-center">Rp. <?=number_format($jumlahkeluar,2,',','.');?> ,-</th>    
                                <th class ="text-center"></th>
                            </thfoot>
                            
                        </table>
                    </div>
                </div>
            </div>