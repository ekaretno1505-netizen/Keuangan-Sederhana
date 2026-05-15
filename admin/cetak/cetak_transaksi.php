<?php
include ('../../koneksi.php');
function penyebut($nilai) {
    $nilai = abs($nilai);
    $huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
    $temp = "";
    if ($nilai < 12) {
        $temp = " ". $huruf[$nilai];
    } else if ($nilai <20) {
        $temp = penyebut($nilai - 10). " Belas";
    } else if ($nilai < 100) {
        $temp = penyebut($nilai/10)." Puluh". penyebut($nilai % 10);
    } else if ($nilai < 200) {
        $temp = " seratus" . penyebut($nilai - 100);
    } else if ($nilai < 1000) {
        $temp = penyebut($nilai/100) . " Ratus" . penyebut($nilai % 100);
    } else if ($nilai < 2000) {
        $temp = " seribu" . penyebut($nilai - 1000);
    } else if ($nilai < 1000000) {
        $temp = penyebut($nilai/1000) . " Ribu" . penyebut($nilai % 1000);
    } else if ($nilai < 1000000000) {
        $temp = penyebut($nilai/1000000) . " Juta" . penyebut($nilai % 1000000);
    } else if ($nilai < 1000000000000) {
        $temp = penyebut($nilai/1000000000) . " Milyar" . penyebut(fmod($nilai,1000000000));
    } else if ($nilai < 1000000000000000) {
        $temp = penyebut($nilai/1000000000000) . " Trilyun" . penyebut(fmod($nilai,1000000000000));
    }     
    return $temp;
}

function terbilang($nilai) {
    if($nilai<0) {
        $hasil = "minus ". trim(penyebut($nilai));
    } else {
        $hasil = trim(penyebut($nilai));
    }     		
    return $hasil;
}

$data = mysqli_query($koneksi,"SELECT * FROM penjualan");
$isi = mysqli_fetch_array($data);
?>
<html>
<head>
<title>Faktur Pembayaran</title>
<style>
#tabel
{
font-size:15px;
border-collapse:collapse;
}
#tabel  td
{
padding-left:5px;
border: 1px solid black;
}
</style>
</head>
<body style='font-family:tahoma; font-size:8pt;'>
<center>
<table style='width:1000px; font-size:8pt; font-family:calibri; border-collapse: collapse;' border = '0'>
<td width='85%' align='left' style='padding-right:80px; vertical-align:top'>
<span style='font-size:12pt'><b>CV. VALEN</b></span></br>
</td>
<td style='vertical-align:top' width='15%' align='left'>
<b><span style='font-size:12pt'>NOTA PENJUALAN</span></b></br>
No Trans. : <?php echo $isi['p_nota'];?></br>
Tanggal : <?= date('d M Y',strtotime($isi['p_tgl'])); ?></br>
</td>
</table>
<table style='width:1000px; font-size:8pt; font-family:calibri; border-collapse: collapse;' border = '0'>
<td width='70%' align='left' style='padding-right:80px; vertical-align:top'>
Nama : <?php echo $isi['p_supir'];?></br><br>
</td>
</table>
<table cellspacing='0' style='width:1000px; font-size:8pt; font-family:calibri;  border-collapse: collapse;' border='1'>

<tr align='center'>
<td width='20%'><b>Kode Barang</b></td>
<td width='40%'><b>Nama Barang</b></td>
<td width='15%'><b>Harga</b></td>
<td width='5%'><b>Jumlah</b></td>
<td width='20%'><b>Subtotal</b></td>
<?php
$data = mysqli_query($koneksi,"SELECT penjualan.* , barang.barang_id, barang.barang_nama from penjualan 
left join barang on barang.barang_id=penjualan.p_barang
ORDER BY p_id");
while($d = mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $d['p_barang']; ?></td>
<td><?php echo $d['barang_nama']; ?></td>
<td><?php echo "Rp. ".number_format($d['p_harga'],2,',','.')." ,-"; ?></td>
<td><?php echo $d['p_jumlah']; ?></td>
<td><?php echo "Rp. ".number_format($d['p_subtotal'],2,',','.')." ,-";?></td>
</tr>
<?php
}
?>

 
<tr>
<td colspan = '4'><div style='text-align:right'><b>Total Harga</b></div></td>
<td style='text-align:right'><?php echo "Rp. ".number_format($isi['p_total'],2,',','.')." ,-";?></td>
</tr>
<tr>
<td colspan = '5'><div style='text-align:right'><b>Terbilang :</b> <?php echo terbilang($isi['p_total']); ?></div></td>
</tr>
</table>
 
<table style='width:700; font-size:7pt;' cellspacing='2'>
<tr><br><br>
<td style='width:800'> </td>
<td>TTD,</br></br></br><u>(...........)</u></td>
</tr>
</table>
<script>
		window.print();
	</script>
</body>
</html>