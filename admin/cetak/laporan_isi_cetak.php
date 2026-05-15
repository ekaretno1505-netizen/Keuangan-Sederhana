<?php
// session_start();
include ('../koneksi.php');
?>
<html>

<head>
    <style>
    h2 {
        padding: 0px;
        margin: 0px;
        font-size: 14pt;
    }

    h4 {
        font-size: 12pt;
    }

    text {
        padding: 0px;
    }

    table {
        border-collapse: collapse;
        border: 1px solid #000;
        font-size: 11pt;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 5px;
    }

    table.tab {
        table-layout: auto;
        width: 100%;
    }
    </style>
    <title>Cetak Laporan Barang Keluar</title>
</head>

<body>
    <div style="page-break-after:always;text-align:center;margin-top:5%;">
        <div style="line-height:5px;">
            <h2>LAPORAN BARANG KELUAR</h2>
            <h4>TANGGAL "<?= date('d-m-Y',strtotime($tgl_awal)); ?>" SAMPAI
                "<?= date('d-m-Y',strtotime($tgl_akhir)); ?>"</h4>
        </div>
        <hr style="border-color:black;">
        <table class="tab">

            <thead>
                <tr>    
                    <th>ID Pemasukan</th>
                    <th>Tgl Pemasukan</th>
                    <th>Jumlah</th>    
                    <th>Keterangan</th> 
                </tr>  
            </thead>
            <?php  $data = mysqli_query($koneksi, "SELECT * FROM dana WHERE dana_jenis ='Pemasukan' AND dana_tanggal BETWEEN '".$_GET['dari']."' and '".$_GET['ke']."'");
                                // $no digunakan sebagai penomoran 
            $no = 1;
                            // while digunakan sebagai perulangan data 
            while($d = mysqli_fetch_array($data)){
        ?>
            <tbody>
                <tr>
                    <td align="center"><?= $no++.'.'; ?></td>
                    <td><?php echo $d['dana_tanggal']; ?></td>
                    <td><?php echo "Rp. ".number_format($d['dana_nominal'],2,',','.')." ,-";?></td>
                    <td><?php echo $d['dana_keterangan']; ?></td>
                </tr>
            </tbody>
            <thfoot>
                <th class ="text-center" colspan="2">Total Jumlah</th>
                <th class ="text-center">Rp. <?=number_format($jumlahmasuk,2,',','.');?> ,-</th>    
                <th class ="text-center" colspan="3"></th>
            </thfoot>
            <?php } ?>
        </table>
    </div>
</body>

</html>

<script>
window.print();
</script>