<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
<div class="container-fluid">
 <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Pendapatan dan Pengeluaran Supir</h1>
                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#exampleModal">
                        <i class="fa fa-plus"></i> &nbsp Tambah PPS
                </button>
            </div>
            <?php 
                if(isset($_GET['alert'])){
                  if($_GET['alert']=='gagal'){
                    ?>
                    <div class="alert alert-warning alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                      <h6><i class="icon fa fa-exclamation-triangle		"></i> &nbsp Peringatan ! Gagal Disimpan !</h6>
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
                ?>	<!-- Modal -->
                <form action="ppsupir_act.php" method="post" enctype="multipart/form-data">
                  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h4 class="modal-title" id="exampleModalLabel">Tambah Pendapatan/Pengeluaran</h4>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <div class="form-group">
                            <label>Tanggal</label>
                            <input type="datetime-local" name="tanggal" required="required" class="form-control datepicker2">
                          </div>
    
                          <div class="form-group">
                            <label>Nama Supir</label>
                            <select name="nama" class="form-control" required="required" id="id">
                              <option value="">- Pilih -</option>
                              <?php 
                                $supir = mysqli_query($koneksi,"SELECT * FROM supir ORDER BY supir_nama ASC");
                                while($k = mysqli_fetch_array($supir)){
                              ?>
                                <option value="<?php echo $k['supir_id']; ?>"><?php echo $k['supir_nama']; ?></option>
                              <?php 
                                }
                              ?>
                            </select>
                          </div>
                          <div class="form-group">
                            <label>Jenis</label>
                            <select name="jenis" class="form-control" required="required">
                              <option value="">- Pilih -</option>
                              <option value="Pendapatan">Pendapatan</option>
                              <option value="Pengeluaran">Pengeluaran</option>
                            </select>
                          </div>
                          
                          <div class="form-group">
                            <label>Nominal</label>
                            <input type="number" name="nominal" required="required" class="form-control" placeholder="Masukkan Nominal ..">
                          </div>
                            <div class="form-group">
                              <label> Ambil Solar</label>
                              <input type="checkbox" id="ambilBarang" name="ambil_barang" value="1" onchange="toggleNominal()">
                            </div>
                            <div id="nominalField" class="form-group">
                              <label for="nominal1">Jumlah Solar</label>
                              <input class="form-control" type="number" id="nominal1" name="nominal1" placeholder="Masukkan Jumlah .."> 
                            </div>
                          <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"></textarea>
                          </div>  
                          <div class="form-group">
                            <label  for="exampleFormControlFile1">Upload File</label>
                            <input type="file" name="trnfoto" class="form-control-file" id="exampleFormControlFile1">
                            <small>File yang di perbolehkan *PDF | *JPG | *jpeg </small>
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
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Data Pendapatan dan Pengeluaran Supir</h6>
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
                                    <th rowspan="2" width="8%" class="text-center">Aksi</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Pendapatan</th>
                                    <th class="text-center">Pengeluaran</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                include '../koneksi.php';
                                $no=1;
                                $data = mysqli_query($koneksi,"SELECT * FROM ppsupir, supir where ppsupir_supir=supir_id");
                                while($d = mysqli_fetch_array($data)){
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
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_ppsupir_<?php echo $d['ppsupir_id'] ?>">
                                    <i class="fa fa-cog"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_ppsupir_<?php echo $d['ppsupir_id'] ?>">
                                    <i class="fa fa-trash"></i>
                                    </button>
                                    <?php if(($d['ppsupir_jenis'] == "Pengeluaran") && ($d['ppsupir_foto'] > 1)){ ?>
                                    <hr>
                                    
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#lihat_ppsupir_<?php echo $d['ppsupir_id'] ?>">
                                    <i class="fa fa-eye"></i>
                                    <?php } ?>
                                    </button>

                                    <form action="ppsupir_update.php" method="post" enctype="multipart/form-data">
                                    <div class="modal fade" id="edit_ppsupir_<?php echo $d['ppsupir_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Edit PPS</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                            <div class="modal-body">
                                            <div class="form-group" style="width:100%;margin-bottom:20px">
                                                <label>Tanggal</label>
                                                <input type="hidden" name="id" value="<?php echo $d['ppsupir_id'] ?>">
                                                <input type="date" style="width:100%" name="tanggal" required="required" class="form-control datepicker2" value="<?php echo $d['ppsupir_tanggal'];?>">
                                            </div>
                                            <div class="form-group" style="width:100%;margin-bottom:20px">
                                                <label>Supir</label>
                                                <select name="nama" class="form-control" required="required" style="width:100%">
                                                <option value="">- Pilih -</option>
                                                <?php 
                                                $supir = mysqli_query($koneksi,"SELECT * FROM supir");
                                                while($s = mysqli_fetch_array($supir)){
                                                    ?>
                                                    <option <?php if($d['ppsupir_supir'] == $s['supir_id']){echo "selected='selected'";} ?> value="<?php echo $s['supir_id']; ?>"><?php echo $s['supir_nama']; ?></option>
                                                    <?php 
                                                }
                                                ?>
                                                </select>
                                            </div>
                                            <div class="form-group" style="width:100%;margin-bottom:20px">
                                                <label>Jenis</label>
                                                <select name="jenis" style="width:100%" class="form-control" required="required">
                                                <option value="">- Pilih -</option>
                                                <option <?php if($d['ppsupir_jenis'] == "Pendapatan"){echo "selected='selected'";} ?> value="Pendapatan">Pendapatan</option>
                                                <option <?php if($d['ppsupir_jenis'] == "Pengeluaran"){echo "selected='selected'";} ?> value="Pengeluaran">Pengeluaran</option>
                                                </select>
                                            </div>
                                            <div class="form-group" style="width:100%;margin-bottom:20px">
                                                <label>Nominal</label>
                                                <input type="number" style="width:100%" name="nominal" required="required" class="form-control" placeholder="Masukkan Nominal .." value="<?php echo $d['ppsupir_nominal'] ?>">
                                            </div>
                                            <div class="form-group" style="width:100%;margin-bottom:20px">
                                                <label>Keterangan</label>
                                                <textarea name="keterangan" style="width:100%" class="form-control" rows="4"><?php echo $d['ppsupir_keterangan'] ?></textarea>
                                            </div>

                                            <div class="form-group" style="width:100%;margin-bottom:20px">
                                                <label>Upload File</label>
                                                <input type="file" name="trnfoto" class="form-control"><br>
                                                <!-- <small><?php echo $d['ppsupir_foto'] ?></small> -->
                                                <p class="help-block">Bila File <?php echo "<a class='fancybox btn btn-xs btn-primary' target=_blank href='../gambar/bukti/$d[ppsupir_foto]'>$d[ppsupir_foto]</a>";?> tidak dirubah kosongkan saja</p>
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

                                    <div class="modal fade" id="lihat_ppsupir_<?php echo $d['ppsupir_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel">Lihat Bukti Upload</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                            <div class="modal-body">
                                            <embed src="../gambar/bukti/<?php echo $d['ppsupir_foto']; ?>" type="application/pdf" width="100%" height="400px" />
                                            </div>
                                            <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-fw fa-sign-out-alt"></i>&nbsp Keluar</button>
                                            </div>
                                        </div>
                                        </div>
                                    </div>

                                    <!-- modal hapus -->
                                    <div class="modal fade" id="hapus_ppsupir_<?php echo $d['ppsupir_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                            <a href="ppsupir_hapus.php?id=<?php echo $d['ppsupir_id'] ?>" class="btn btn-primary">Hapus</a>
                                        </div>
                                        </div>
                                    </div>
                                    </div>

                                </td>
                                </tr>
                                <?php 
                            }
                            $pemasukan=mysqli_query($koneksi,"SELECT SUM(ppsupir_nominal) from ppsupir where ppsupir_jenis = 'Pendapatan'");
                            while ($masuk=mysqli_fetch_array($pemasukan)){
                            $arraymasuk[] = $masuk['SUM(ppsupir_nominal)'];
                            $jumlahmasuk = array_sum($arraymasuk);
                            }
                            $pengeluaran=mysqli_query($koneksi,"SELECT SUM(ppsupir_nominal) from ppsupir where ppsupir_jenis = 'Pengeluaran' ");
                            while ($keluar=mysqli_fetch_array($pengeluaran)){
                              $arraykeluar[] = $keluar['SUM(ppsupir_nominal)'];
                              $jumlahkeluar = array_sum($arraykeluar);
                              }
                          ?>
                                    </td>   
                            </tbody>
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

<script>
  function toggleNominal() {
    const checkbox = document.getElementById('ambilBarang');
    const nominalField = document.getElementById('nominalField');
    nominalField.style.display = checkbox.checked ? 'block' : 'none';
  }
</script>
