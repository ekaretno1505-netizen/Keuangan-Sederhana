    <?php
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Data_Pengeluaran_Dana.xls");
	?>
	<h3 align="center">Data Pengeluaran Dana</h3>    
	<table border="1" cellpadding="5"> 
	<tr>    
	<th>ID Pengeluaran</th>
    <th>Tgl Pengeluaran</th>
    <th>Jumlah</th>    
	<th>Keterangan</th> 
	</tr>  
	<?php  
	// Load file koneksi.php  
	include "../koneksi.php";    
	// Buat query untuk menampilkan semua data siswa 
$query = mysqli_query($koneksi, "SELECT * FROM dana where dana_jenis = 'Pengeluaran'");
	// Untuk penomoran tabel, di awal set dengan 1 
	while($data = mysqli_fetch_array($query)){ 
	// Ambil semua data dari hasil eksekusi $sql 
	echo "<tr>";    
	echo "<td>".$data['dana_id']."</td>";   
	echo "<td>".$data['dana_tanggal']."</td>";    
	echo "<td>".$data['dana_nominal']."</td>";   
	echo "<td>".$data['dana_keterangan']."</td>";   
	echo "</tr>";        
	}  ?></table>