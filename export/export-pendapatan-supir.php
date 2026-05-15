    <?php
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Data_Pendapatan_Supir.xls");
	?>
	<h3 align="center">Data Pendapatan Supir</h3>    
	<table border="1" cellpadding="5"> 
	<tr>    
	<th>ID Pendapatan</th>
    <th>Tgl Pendapatan</th>
    <th>Jumlah Pendapatan</th>    
	<th>Gaji Supir</th>
    <th>Nama Supir</th> 
	</tr>  
	<?php  
	// Load file koneksi.php  
	include "../koneksi.php";    
	// Buat query untuk menampilkan semua data siswa 
$query = mysqli_query($koneksi, "SELECT * FROM ppsupir, supir where supir_id=ppsupir_supir and ppsupir_jenis = 'Pendapatan' order by ppsupir_tanggal desc");
	// Untuk penomoran tabel, di awal set dengan 1 
	while($data = mysqli_fetch_array($query)){ 
	// Ambil semua data dari hasil eksekusi $sql 
	echo "<tr>";    
	echo "<td>".$data['ppsupir_id']."</td>";   
	echo "<td>".$data['ppsupir_tanggal']."</td>";    
	echo "<td>".$data['ppsupir_nominal']."</td>";   
	echo "<td>".$data['ppsupir_gaji']."</td>";
    echo "<td>".$data['supir_nama']."</td>";   
	echo "</tr>";        
	}  ?></table>