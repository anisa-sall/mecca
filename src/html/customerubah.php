<?php
include '../koneksi.php';

$idcustomer = $_POST['idcustomer'];
$namacustomer = $_POST['namacustomer'];
$nohp = $_POST['nohp'];
$alamat = $_POST['alamat'];

$query = "UPDATE customer SET 
          namacustomer = '$namacustomer', 
          alamat = '$alamat', 
          nohp = '$nohp' 
          WHERE idcustomer = '$idcustomer'";

if (mysqli_query($conn, $query)) {
    echo "Data customer berhasil diperbarui";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>