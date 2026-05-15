<?php
include '../koneksi.php';
date_default_timezone_set('Asia/Makassar');
$barang=mysqli_query($koneksi, "SELECT * FROM barang");
$jsArray = "var barang_harga = new Array();";
$jsArray1 = "var barang_nama = new Array();"; 
if(isset($_GET['hapus_semua'])){
  mysqli_query($koneksi, "DELETE FROM penjualan");
  header('location:transaksi.php');
}
?>
<?php include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800"> Transaksi</h1>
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
                if(isset($message)){
                  foreach($message as $message){
                     echo '<div class="message"><span>'.$message.'</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
                  };
               };
               
                ?>
              <div class="row">
                <div class="col-sm-4">
                  <div class="card card-primary mb-3">
                    <div class="card-header bg-primary text-white">
                      <h6><i class="fa fa-search"></i> Cari Barang</h6>
                    </div>
                    <div class="card-body">
                      <form acrion="" method ="POST">
                        <div class="form-group">
                          <div class="input-group">
                            <input type="text" id="cari" class="form-control bg-light border-0 small" name="cari" placeholder="Masukan : Kode / Nama Barang  [ENTER]" >

                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit" name="search">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                          </div>
                        </div>
                       </div>
                    </form>
                  </div>
                </div>
                </div>
                <div class="col-sm-8" >
                  <div class="card card-primary mb-3">
                    <div class="card-header bg-primary text-white">
                      <h6><i class="fa fa-list"></i> Hasil Pencarian</h6>
                    </div>
                    <div class="card-body">
                      <div class="table-responsive">
                            <table class="table table-stripped" width="100%" id="example2">
                            <tr>
                                    <th class="text-center">ID Barang</th>
                                    <th class="text-center">Nama Barang</th>
                                    <th class="text-center">Harga Jual</th>
                                    <th class="text-center">Aksi</th>
                                  </tr>
                          <?php
                            if(isset($_POST['search'])){
                              if($_POST['cari'] == ''){?>
                                 <div class="alert alert-warning alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                    <h6><i class="icon fa fa-exclamation-triangle"></i> &nbsp Peringatan ! Tidak ada kata kunci, masukkan kata kunci !</h6>
                                  </div> 
                              <?php
                              }else{
                              $cari = $_POST['cari'];
                              $data =  mysqli_query($koneksi,"select barang.*, jenis.jenis_id, jenis.jenis_nama
                              from barang inner join jenis on barang.barang_jenis_id = jenis.jenis_id
                              where barang.barang_id like '%$cari%' or barang.barang_nama like '%$cari%'");
                              while($d = mysqli_fetch_array($data)){
                                if($d['barang_stok'] > 0){
                                ?>
                                  <tr>
                                    <td class="text-center"><?php echo $d['barang_id'];?></td>
                                    <td class="text-center"><?php echo $d['barang_nama'];?></td>
                                    <td class="text-center"><?php echo $d['barang_harga'];?></td>
                                    <td class="text-center">
                                      <form action="transaksi_act_keranjang.php?add_to_cart" method="post">
                                        <div class="box">
                                            <input type="hidden" name="p_barang" value="<?php echo $d['barang_id']; ?>">
                                            <input type="hidden" name="p_harga" value="<?php echo $d['barang_harga']; ?>">
                                            <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-shopping-cart"></i></button>
                                      </div>
                                    </form>
                                   </td>
                                  </tr>
                                <?php 
                                }else{?>
                                <div class="alert alert-warning alert-dismissible">
                                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                  <h6><i class="icon fa fa-exclamation-triangle"></i> &nbsp Peringatan ! Stok barang <?php echo $d['barang_id']; ?> sedang habis !</h6>
                                </div>
                          <?php }
                              }
                            }
                          }
                          ?>
                            </table>
                      
                      </div>
                    </div>
                  </div>
                </div>
              
                <div class="col-sm-12">
                <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                      <i class="fa fa-shopping-cart"></i> Data Transaksi 
                      <button type="button" class="btn btn-danger btn-sm float-right" data-toggle="modal" data-target="#reset_keranjang">
                        <i class="fa fa-spinner"></i>
                      </button>
                    </h6>
                    <div class="modal fade" id="reset_keranjang" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Peringatan!</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                             </button>
                          </div>
                          <div class="modal-body">
                            <p>Yakin ingin menghapus data ini ?</p>
                          </div>
                          <div class="modal-footer">
                             <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                              <a href="transaksi.php?hapus_semua" class="btn btn-primary">Hapus</a>
                           </div>
                          </div>
                      </div>
                  </div>
                </div>
                <div class="card-body">
                <div id="keranjang" class="table-responsive">
                <table class="table table-bordered">    
                  <tr>
                    <td><b>Tanggal</b></td>
                    <td><input type="text" readonly="readonly" class="form-control" value="<?php echo date("Y-m-d h:i");?>" name="p_tgl"></td>
                  </tr>
                </table>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="1%" class="text-center">No</th>
                                    <td class="text-center"> Nama Barang</td>
                                    <td style="width:10%;" class="text-center"> Jumlah</td>
                                    <td style="width:20%;" class="text-center"> Total</td>
                                    <th width="10%" class= "text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                              <?php 
                                $total_bayar=0; $no=1;
                                $data = mysqli_query($koneksi,"SELECT penjualan.* , barang.barang_id, barang.barang_nama from penjualan 
                                left join barang on barang.barang_id=penjualan.p_barang
                                ORDER BY p_id");
                                while($d = mysqli_fetch_array($data)){
                                    ?>
                              <tr>
                                <td><?php echo $no;?></td>
                                <td><?php echo $d['barang_nama'];?></td>
                                <td>
                                  <!-- aksi ke table penjualan -->
                                  <form method="POST" action="transaksi_update_keranjang.php?update_keranjang">
                                      <input type="number" name="p_jumlah" value="<?php echo $d['p_jumlah'];?>" class="form-control" min="1">
                                      <input type="hidden" name="p_id" value="<?php echo $d['p_id'];?>" class="form-control">
                                      <input type="hidden" name="p_barang" value="<?php echo $d['p_barang'];?>" class="form-control">
                                    </td>
                                    <td>Rp.<?php echo $sub_total = number_format($d['p_jumlah'] * $d['p_harga']); ?>,-</td>
                                    <td>
                                      <button type="submit" class="btn btn-warning btn-sm"><i class="fa fa-cog"></i></button>
                                  </form>
                                        &nbsp
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus_keranjang<?php echo $d['p_id'] ?>">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <div class="modal fade" id="hapus_keranjang<?php echo $d['p_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Peringatan!</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">

                                                    <p>Yakin ingin menghapus data ini ?</p>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                    <a href="transaksi_hapus_keranjang.php?id=<?php echo $d['p_id'] ?>" class="btn btn-primary">Hapus</a>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                      </td>
                                    </tr>
                                    <?php 
                                    $no++; 
                                    $total_bayar += $d['p_jumlah'] * $d['p_harga'];
                                  }
                                  $tgl = date("jmyHis");
                                  $data = mysqli_query($koneksi,"SELECT * FROM penjualan");
                                  $isi = mysqli_fetch_array($data);
                                  $huruf = "NT";
                                  $kodeCart = $huruf . $tgl;
                                  ?>
                                  </tbody>
                              </table>
                              <br/>
                            <?php
                              if($isi['p_id'] ?? ''){
                            ?>
                              <div id="kasirnya">
						                    <table class="table table-stripped">
                                <form method="POST" action="transaksi_update_keranjang.php?update_nota_keranjang">
                                <tr>
                                  <td>Nama</td>
                                  <td width='27%'><input type="hidden" name="p_nota" value="<?php echo $kodeCart;?>"> 
                                  <input type="text" class="form-control" name="p_supir" placeholder="Masukkan Nama.." value="<?= $isi['p_supir'] ?? ''; ?>" required></td>
                                  <td>Total Semua</td>
                                  <td width='27%'><input type="text" readonly="readonly" class="form-control" name="p_total" value="<?php echo $total_bayar;?>" required></td>                                
                                  <td>
                                    <?php
                                     if($isi['p_id'] ?? ''){
                                    ?>
                                    <button class="btn btn-info btn-sm" type="submit"><i class="fa fa-shopping-cart"></i> </button>
                                   
                                    <?php } ?>
                                  </td>
                                  </form>
                                  <?php
                                  $kembalian=0;
                                  if(isset($_POST['lunas'])){ 
                                    
                                    $bayar = $_POST['bayar'];
                                    // kembalian + hitung
                                    
                                    if ($bayar < $total_bayar) {
                                       echo '<script>window.location="transaksi.php?alert=gagal"</script>';
                                    }else{
                                    $kembalian = $bayar - $total_bayar;  
                                    }
                                  }
                                  ?>
                                  <form method="POST" action="">
                                    <tr>
                                      <td>Bayar</td>
                                      <td width='27%'>
                                      <?php
                                       if($kembalian ?? ''){
                                      ?>
                                      <input type="text" class="form-control" name="bayar" placeholder="Masukkan Nominal.." value="" disabled>
                                      <?php 
                                        } else{
                                      ?>
                                        <input type="text" class="form-control" name="bayar" placeholder="Masukkan Nominal.." value="">
                                      <?php
                                        }
                                      ?>
                                      </td>
                                      <td>Kembalian </td>
                                      <td width='27%'><input type="text" readonly="readonly" class="form-control" name="kembalian" value="<?php echo $kembalian;?>" required></td>
                                      <td> 
                                        <?php
                                          if($isi['p_nota'] ?? ''){
                                        ?><button class="btn btn-primary btn-sm" name="lunas" type="submit"><i class="fa fa-credit-card""></i> </button>
                                        <?php
                                          }
                                        ?>
                                  </form>
                                      <?php
                                      
                                    if(isset($_POST['selesai'])){ 
                                      $p_id = $_POST['p_id'];
                                      $p_nota = $_POST['p_nota'];
                                      $p_jumlah = $_POST['p_jumlah'];
                                      $p_barang = $_POST['p_barang'];
                                      $p_harga = $_POST['p_harga'];
                                      $p_subtotal = $_POST['p_subtotal'];
                                      $p_total = $_POST['p_total'];
                                      $p_supir = $_POST['p_supir'];
                                      $p_tgl = $_POST['p_tgl'];

                                      $sisa = 0; 
                                    
                                     
                                      $sql2 =  mysqli_query($koneksi,"SELECT count(p_barang) FROM penjualan");
                                      while($isi2 = mysqli_fetch_array($sql2)){
                                          $jum = $isi2['count(p_barang)'];
                                      }
                                      $keranjang = mysqli_query($koneksi, "select * from barang left join penjualan on barang.barang_id = penjualan.p_barang");
                                        while($isi = mysqli_fetch_array($keranjang)){
                                          $jml = $isi['p_jumlah'];
                                          $brg = $isi['p_barang'];
                                          $stok = $isi['barang_stok'];

                                          if ($stok < $jml) {
                                             echo '<script>window.location="transaksi.php?alert=gagal"</script>';
                                          }else{
                                             $sisa = $stok - $jml[$i];
                                            $query = mysqli_query($koneksi, "update barang set barang_stok='$sisa' where barang_id='$brg'") or die(mysqli_error($koneksi));
                                          }
                                        }
                                        
                                      for($i=0; $i < $jum; $i++){
                                        
                                        if ($stok < $jml) {
                                            echo '<script>window.location="transaksi.php?alert=gagal"</script>';
                                        }else{
                                            $query1 = mysqli_query($koneksi, "INSERT INTO nota VALUES ('','$p_nota[$i]','$p_barang[$i]','$p_supir[$i]','$p_jumlah[$i]','$p_harga[$i]', '$p_subtotal[$i]','$p_total[$i]','$p_tgl[$i]')") or die(mysqli_error($koneksi));
                                            $query2 = mysqli_query($koneksi, "update penjualan SET p_nota='$p_nota[$i]', p_tgl='$p_tgl[$i]'") or die(mysqli_error($koneksi));

                                            echo '<script>window.location="transaksi.php?alert=berhasil"</script>';
                                            }
                                        }
                                     
                                      }
                                      
                                      $data = mysqli_query($koneksi,"SELECT * FROM penjualan");
                                      if($isi['p_supir'] ?? ''){
                                      while($isi = mysqli_fetch_array($data)){
                                        
                                  ?>
                                  </div>
                                  <form method="POST" action="">
                                    
                                      <input type="hidden" name="p_id" value="<?php echo $isi['p_id'];?>">    
                                      <input type="hidden" name="p_nota[]" value="<?php echo $isi['p_nota'];?>">                        
                                      <input type="hidden" name="p_barang[]" value="<?php echo $isi['p_barang'];?>">
                                      <input type="hidden" name="p_supir[]" value="<?php echo $isi['p_supir'];?>">
                                      <input type="hidden" name="p_jumlah[]" value="<?php echo $isi['p_jumlah'];?>">
                                      <input type="hidden" name="p_harga[]" value="<?php echo $isi['p_harga'];?>">
                                      <input type="hidden" name="p_subtotal[]" value="<?php echo $isi['p_subtotal'];?>">
                                      <input type="hidden" name="p_total[]" value="<?php echo $total_bayar;?>">
                                      <input type="hidden" name="p_tgl[]" value="<?php echo date("Y-m-d H:i:s");?>">
                                <?php
                                      }
                                    }
                                ?>
                                 
                                    <?php
                                    $data1 = mysqli_query($koneksi,"SELECT * FROM penjualan");
                                    $isi1 = mysqli_fetch_array($data1);
                                    if($isi1['p_nota'] ?? ''){
                                    ?>
                                    <br>
                                    <button class="btn btn-success btn-sm" name="selesai" type="submit"><i class="fa fa-check"></i> </button>
                                    <a href="cetak/cetak_transaksi.php" target="_blank" class="btn btn-dark btn-sm"><i class="fa fa-print"></i></a>
                                    <?php 
                                      }
                                    }
                                    ?>
                                  </form>
                                  </td>
                                  
                                </tr>
                               
                                </table>
                              </div>
                          </div>
                      </div>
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
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#cari").change(function(){
		$.ajax({
			type: "POST",
			url: "transaksi_cari_barang.php?cari_barang=yes",
			data:'keyword='+$(this).val(),
			beforeSend: function(){
				$("#hasil_cari").hide();
				$("#tunggu").html('<p style="color:green"><blink>tunggu sebentar</blink></p>');
			},
			success: function(html){
				$("#tunggu").html('');
				$("#hasil_cari").show();
				$("#hasil_cari").html(html);
			}
		});
	});
});
//To select country name
</script>
