<?php
include '../koneksi.php';

$partsnumber = $_POST['partsnumber'];
$namaparts = $_POST['namaparts'];
$hargasatuan = $_POST['hargasatuan'];

$query = "UPDATE part SET 
          namaparts = '$namaparts', 
          hargasatuan = '$hargasatuan' 
          WHERE partsnumber = '$partsnumber'";

if (mysqli_query($conn, $query)) {
    echo "Data part berhasil diperbarui";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>