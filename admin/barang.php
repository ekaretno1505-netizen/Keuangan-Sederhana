<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Barang</h1>
                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#exampleModal">
                        <i class="fa fa-plus"></i> &nbsp Tambah Barang
                </button>
            </div>
            <?php 
            if(isset($_GET['alert'])){
                  if($_GET['alert']=='gagal'){
                    ?>
                    <div class="alert alert-warning alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h6><i class="icon fa fa-exclamation-triangle     "></i> &nbsp Peringatan ! Gagal Disimpan !</h6>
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
                 <!-- Modal -->
            <form action="barang_act.php" method="post">
              <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Tambah Barang</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <?php
                      $query = mysqli_query($koneksi, "SELECT max(barang_id) as kd FROM barang");
                      $data = mysqli_fetch_array($query);
                      $kodeBarang = $data['kd'];
                       
                      // mengambil angka dari kode barang terbesar, menggunakan fungsi substr
                      // dan diubah ke integer dengan (int)
                      $urutan = (int) substr($kodeBarang, 3, 3);
                       
                      // bilangan yang diambil ini ditambah 1 untuk menentukan nomor urut berikutnya
                      $urutan++;
                       
                      // membentuk kode barang baru
                      // perintah sprintf("%03s", $urutan); berguna untuk membuat string menjadi 3 karakter
                      // misalnya perintah sprintf("%03s", 15); maka akan menghasilkan '015'
                      // angka yang diambil tadi digabungkan dengan kode huruf yang kita inginkan, misalnya BRG 
                      $huruf = "BRG";
                      $kodeBarang = $huruf . sprintf("%03s", $urutan);
                      ?>
                      <div class="form-group">
                        <label>ID Barang</label>
                        <input type="text" name="barang_id" readonly="readonly" class="form-control" value = "<?php echo $kodeBarang;?>">
                      </div>
                      <div class="form-group">
                            <label>Jenis Barang</label>
                            <select name="jenis" class="form-control" required="required">
                              <option value="">- Pilih -</option>
                              <?php 
                              $j = mysqli_query($koneksi,"SELECT * FROM jenis");
                              while($b = mysqli_fetch_array($j)){
                                ?>
                                <option value="<?php echo $b['jenis_id']; ?>"><?php echo $b['jenis_nama']; ?></option>
                                <?php 
                              }
                              ?>
                            </select>
                          </div>

                      <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Barang. . . ">
                      </div>

                      <div class="form-group">
                      <label>Satuan</label>
                            <select name="satuan" class="form-control" required="required">
                              <option value="">- Pilih -</option>
                              <option value="Box">Box</option>
                              <option value="Liter">Liter</option>
                              <option value="PCS">PCS</option>
                              <option value="Set">Set</option>
                              <option value="Paket">Paket</option>
                            </select>
                      </div>
                      <div class="form-group">
                        <label>Stok Barang</label>
                        <input type="number" name="stok" class="form-control" placeholder="Masukkan Stok Barang. . . ">
                      </div>
                      <div class="form-group">
                        <label>Harga Barang</label>
                        <input type="number" name="harga" class="form-control" placeholder="Masukkan Harga Barang. . . ">
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                      <button type="submit" class="btn btn-primary"><i class="fas fa-fw fa-save"></i>&nbsp Simpan</button>
                    </div>
                  </div>
                </div>
              </div>
            </form>
            <?php 
			 $data = mysqli_query($koneksi,"SELECT * FROM barang where barang_stok <= 3");
             $r = mysqli_num_rows($data);
            while($d = mysqli_fetch_array($data)){
                if ($d['barang_stok']>0) { //proses mengingatkan data sudah ada
                  echo "
                  <div class='alert alert-warning'>
                    <span class='glyphicon glyphicon-info-sign'></span> Ada <span style='color:red'>$r</span> stok barang yang kurang dari 3 items. Silahkan pesan lagi !!
                  </div>
                  ";	
                }
            }
		?>
                <div class="clearfix"></div>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Jenis </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%">No</th>
                                    <th class= "text-center">ID Barang</th>
                                    <th class= "text-center">Kategori</th>
                                    <th class= "text-center">Nama Barang</th>
                                    <th class= "text-center">Satuan</th>
                                    <th class= "text-center">Stok</th>
                                    <th class= "text-center">Harga</th>
                                    <th width="8%" class= "text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                              
                            <?php 
                                include '../koneksi.php';
                                $totalBeli = 0;
                                $totalJual = 0;
                                $totalStok = 0;
                                $no=1;
                                $data = mysqli_query($koneksi,"select barang.*, jenis.jenis_id, jenis.jenis_nama
                                from barang inner join jenis on barang.barang_jenis_id = jenis.jenis_id ");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                                    
                                <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center"><?php echo $d['barang_id']?></td>
                                    <td class="text-center"><?php echo $d['jenis_nama'];?></td>
                                    <td class="text-center"><?php echo $d['barang_nama']; ?></td>
                                    <td class="text-center"><?php echo $d['barang_satuan']; ?></td>
                                    <td class="text-center">
                                    <?php if($d['barang_stok'] == '0'){?>
                                    <button class="btn btn-danger btn-sm"> Habis</button>
                                    <?php }else{?>
                                    <?php echo $d['barang_stok'];?>
                                    <?php }?></td>
                                    <td class="text-center"><?php echo  "Rp. ".number_format($d['barang_harga'],2,',','.')." ,-"; ?></td>
                                    <td> 
                                <?php
                                    if($d['barang_stok'] <= 3 ){
                                ?>
                                    <form method="POST" action="barang_restok.php">
                                        <input type="hidden" name="id" value="<?php echo $d['barang_id'];?>"class="form-control">
                                        <input type="text" name="restok" class="form-control" required>
                                        <button class="btn btn-primary btn-sm">
                                        <i class="fa fa-pen"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_transaksi_<?php echo $d['barang_id'] ?>">
                                        <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                        
                                    <?php } else {
                                    ?>
                                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_transaksi_<?php echo $d['barang_id'] ?>">
                                        <i class="fa fa-cog"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_transaksi_<?php echo $d['barang_id'] ?>">
                                        <i class="fa fa-trash"></i>
                                        </button>
                                    <?php } ?>

                                  <form action="barang_update.php" method="post" enctype="multipart/form-data">
                                    <div class="modal fade" id="edit_transaksi_<?php echo $d['barang_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Edit Barang</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                            <div class="modal-body">
                                            <div class="form-group">
                                                    <label>ID Barang</label>
                                                    <input type="text" name="barang_id" readonly="readonly" class="form-control" value = "<?php echo $d['barang_id']; ?>">
                                                  </div>
                                                  <div class="form-group">
                                                        <label>Jenis Barang</label>
                                                        <select name="jenis" class="form-control" required="required">
                                                          <option value="">- Pilih -</option>
                                                          <?php 
                                                            $brg = mysqli_query($koneksi,"SELECT * FROM jenis");
                                                            while($b = mysqli_fetch_array($brg)){
                                                                ?>
                                                                <option <?php if($d['barang_jenis_id'] == $b['jenis_id']){echo "selected='selected'";} ?> value="<?php echo $b['jenis_id']; ?>"><?php echo $b['jenis_nama']; ?></option>
                                                                <?php 
                                                            }
                                                            ?>
                                                        </select>
                                                      </div>

                                                  <div class="form-group">
                                                    <label>Nama Barang</label>
                                                    <input type="text" name="nama" class="form-control" placeholder="Nama Barang. . . " value="<?php echo $d['barang_nama']?>">
                                                  </div>
                                                  <?php 
                                                            $brg = mysqli_query($koneksi,"SELECT * FROM barang");

                                                          $b = mysqli_fetch_array($brg);
                                                                ?>
                                                  <div class="form-group">
                                                  <label>Satuan</label>
                                                        <select name="satuan" class="form-control" required="required">
                                                        
                                                                <option value="">- Pilih -</option>
                                                                <option value="Liter" <?php if($d['barang_satuan'] == 'Liter'){ echo 'selected'; } ?>>Liter</option>
                                                                <option value="Box" <?php if($d['barang_satuan'] == 'Box'){ echo 'selected'; } ?>>Box</option>
                                                                <option value="PCS" <?php if($d['barang_satuan'] == 'PCS'){ echo 'selected'; } ?>>PCS</option>
                                                                <option value="Set" <?php if($d['barang_satuan'] == 'Set'){ echo 'selected'; } ?>>Set</option>
                                                                <option value="Paket" <?php if($d['barang_satuan'] == 'Paket'){ echo 'selected'; } ?>>Paket</option>
                                                        </select>
                                                  </div>
                                                  <div class="form-group">
                                                    <label>Stok Barang</label>
                                                    <input type="number" name="stok" class="form-control" placeholder="Stok Barang. . . " value="<?php echo $d['barang_stok']?>">
                                                  </div>
                                                  <div class="form-group">
                                                    <label>Harga Barang</label>
                                                    <input type="number" name="harga" class="form-control" placeholder="Harga Barang. . . " value="<?php echo $d['barang_harga']?>">
                                                  </div>
                                                </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                                            <button type="submit" class="btn btn-primary"><i class="fas fa-fw fa-save"></i>&nbsp Ubah</button>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                    </form>
                                    <!-- modal hapus -->
                                    <div class="modal fade" id="hapus_transaksi_<?php echo $d['barang_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Peringatan!</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">

                                            <p>Yakin ingin menghapus data ini ?</p>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                                            <a href="barang_hapus.php?id=<?php echo $d['barang_id'] ?>" class="btn btn-primary">Hapus</a>
                                        </div>
                                        </div>
                                    </div>
                                    </div>

                                    </td>
                                </tr>
                                    </td>   
                            </tbody>
                            <?php
                                  $totalJual += $d['barang_harga'] * $d['barang_stok'];
                                  $totalStok += $d['barang_stok'];
                                  ?>
                                <?php 
                            }
                            ?>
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
