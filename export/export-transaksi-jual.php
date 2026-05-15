    <?php
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Data_Transaksi_Jual.xls");
	?>
	<h3 align="center">Data Transaksi Jual</h3>    
	<table border="1" cellpadding="5"> 
	<tr>    
	<th>ID Transaksi</th>
    <th>Tanggal Transaksi</th> 
    <th>Nota Transaksi</th>
    <th>Nama Barang </th>
    <th>Nama Supir</th>    
	<th>Total Transaksi</th>
	<th>Status</th>
	</tr>  
	<?php  
	// Load file koneksi.php  
	include "../koneksi.php";    
	// Buat query untuk menampilkan semua data siswa 
$query = mysqli_query($koneksi, "SELECT * FROM barang, supir, nota where supir_id= n_supir and barang_id = n_barang order by n_tgl desc");
	// Untuk penomoran tabel, di awal set dengan 1 
	while($data = mysqli_fetch_array($query)){ 
	// Ambil semua data dari hasil eksekusi $sql 
	echo "<tr>";    
	echo "<td>".$data['n_id']."</td>";   
	echo "<td>".$data['n_tgl']."</td>";    
	echo "<td>".$data['n_nota']."</td>";   
	echo "<td>".$data['barang_nama']."</td>";
    echo "<td>".$data['supir_nama']."</td>";   
    echo "<td>".$data['n_total']."</td>";  
	echo "<td>".$data['n_status']."</td>";   
	echo "</tr>";        
	}  ?></table>