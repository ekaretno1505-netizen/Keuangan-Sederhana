<?php
include '../koneksi.php';

$id = $_POST['id'];

//mengambil data
$query = mysqli_query($koneksi, "SELECT * FROM nota WHERE n_supir='$id'");
$userid = mysqli_fetch_array($query);

//check if the query returned any results
if (mysqli_num_rows($query) > 0) {
    $data = array(
        'n_supir'      => @$userid['n_supir'],        
        'n_subtotal'     => @$userid['n_subtotal'],);
} else {
    $data = array(
        'n_supir'      => 'N/A',        
        'n_subtotal'     => 'N/A',);
}

//tampil data
echo json_encode($data);
?>