<div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Laporan Dana Keluar</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%" class= "text-center">No</th>
                                    <th class= "text-center">No. Ref</th>
                                    <th class= "text-center" width="13%">Tanggal</th>
                                    <th class= "text-center">Nominal</th>
                                    <th class="text-center">Bukti</th>
                                    <th class= "text-center">Keterangan</th>
                                    <th class= "text-center">Bank</th>
                                </tr>
                            </thead>
                           
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $jumlahkeluar=0;
                                $no = 1;
                                $data=mysqli_query($koneksi,"SELECT * FROM dana, bank WHERE dana_jenis='Pengeluaran' and dana_tanggal BETWEEN '".$_GET['dari1']."' and '".$_GET['ke1']."'");
                                while ($d=mysqli_fetch_array($data)){
                                    $arraykeluar[] = $d['dana_nominal'];
                                    $jumlahkeluar = array_sum($arraykeluar);                                
                            ?>
                                    <tr>
                                    <td class ="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo $d['dana_ref']; ?></td>
                                    <td class ="text-center"><?php echo date('d-m-Y', strtotime($d['dana_tanggal'])); ?></td>
                                    <td><?php echo "Rp. ".number_format($d['dana_nominal'],2,',','.')." ,-"; ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#lihat_transaksi_<?php echo $d['dana_id'] ?>">
                                        <i class="fa fa-eye"></i>
                                        </button>
                                        <div class="modal fade" id="lihat_transaksi_<?php echo $d['dana_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Lihat Bukti Upload</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                            <div class="modal-body">
                                            <embed src="../gambar/bukti/<?php echo $d['dana_foto']; ?>" type="application/pdf" width="100%" height="400px" />
                                            </div>
                                            <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                    </td>
                                    <td><?php echo $d['dana_keterangan']; ?></td>
                                    <td class ="text-center"><?php echo $d['bank_pemilik'], $d['bank_nama']; ?></td>
                                    </tr>  
                            </tbody>
                            <?php } ?>
                            
                            <thfoot>
                                <th class ="text-center"></th>
                                <th class ="text-center">Total Jumlah</th>    
                                <th class ="text-center"></th>
                                <th class ="text-center">Rp. <?=number_format($jumlahkeluar,2,',','.');?> ,-</th>
                                <th class ="text-center"></th>    
                                <th class ="text-center"></th>
                                <th class ="text-center"></th>
                            </thfoot>
                        </table>
                    </div>
                </div>
            </div>