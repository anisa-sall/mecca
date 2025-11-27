<?php
include '../koneksi.php';

$idtransaksi = $_POST['idtransaksi'];
$idkasir = $_POST['idkasir'];
$idcustomer = $_POST['idcustomer'];
$nopolisi = $_POST['nopolisi'];
$tanggaltransaksi = $_POST['tanggaltransaksi'];
$dp = $_POST['dp'];
$total = $_POST['total'];

$query = "UPDATE transaksi SET 
          idkasir = '$idkasir', 
          idcustomer = '$idcustomer', 
          nopolisi = '$nopolisi', 
          tanggaltransaksi = '$tanggaltransaksi', 
          dp = '$dp', 
          total = '$total'
          WHERE idtransaksi = '$idtransaksi'";  

if (mysqli_query($conn, $query)) {
    echo "Data transaksi berhasil diperbarui";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>