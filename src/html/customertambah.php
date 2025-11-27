<?php
include '../koneksi.php';

// Ambil data dari POST
$idcustomer = $_POST['idcustomer'] ?? '';
$namacustomer = $_POST['namacustomer'] ?? '';
$nohp = $_POST['nohp'] ?? '';
$alamat = $_POST['alamat'] ?? '';

// Validasi data
if (empty($idcustomer) || empty($namacustomer) || empty($nohp) || empty($alamat)) {
    header("Location: ui-buttons.php?error=Semua field harus diisi");
    exit();
}

// Query untuk menambah data
$query = "INSERT INTO customer (idcustomer, namacustomer, nohp, alamat) 
          VALUES ('$idcustomer', '$namacustomer', '$nohp', '$alamat')";

if (mysqli_query($conn, $query)) {
    echo "Data customer berhasil disimpan";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>