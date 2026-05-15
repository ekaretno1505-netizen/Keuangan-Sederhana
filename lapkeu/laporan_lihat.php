<?php 
include '../koneksi.php';
include '../template/header1.php';?>

<!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Laporan</h1>
            </div>
            			
        <?php 
            if(isset($_GET['dari']) && isset($_GET['ke'])){
                include 'laporan_isi.php';
            } elseif(isset($_GET['dari1']) && isset($_GET['ke1'])){
                include 'laporan_isi1.php';
            } elseif(isset($_GET['dari2']) && isset($_GET['ke2'])){
                include 'laporan_isi2.php';
            }elseif(isset($_GET['dari3']) && isset($_GET['ke3'])){
                include 'laporan_isi3.php';
            }elseif(isset($_GET['dari4']) && isset($_GET['ke4'])){
                include 'laporan_isi4.php';
            }elseif(isset($_GET['dari5']) && isset($_GET['ke5'])){
                include 'laporan_isi5.php';
            }elseif(isset($_GET['dari6']) && isset($_GET['ke6'])){
                include 'laporan_isi6.php';
            }
            else{
                header("location:laporan.php");
            }
        ?>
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
