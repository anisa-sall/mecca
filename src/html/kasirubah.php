<?php
include '../koneksi.php';

$idkasir = $_POST['idkasir'];
$namakasir = $_POST['namakasir'];

$query = "UPDATE kasir SET 
          namakasir = '$namakasir'  
          WHERE idkasir = '$idkasir'";

if (mysqli_query($conn, $query)) {
    echo "Data kasir berhasil diperbarui";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>