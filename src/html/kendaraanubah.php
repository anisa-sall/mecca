<?php
include '../koneksi.php';

$nopolisi = $_POST['nopolisi'];
$namapemilik = $_POST['namapemilik'];
$type = $_POST['type'];

$query = "UPDATE kendaraan SET 
          namapemilik = '$namapemilik', 
          type = '$type' 
          WHERE nopolisi = '$nopolisi'";

if (mysqli_query($conn, $query)) {
    echo "Data kendaraan berhasil diperbarui";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>