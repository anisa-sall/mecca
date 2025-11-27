<?php
include '../koneksi.php';

// Ambil data dari POST
$nopolisi = $_POST['nopolisi'] ?? '';
$namapemilik = $_POST['namapemilik'] ?? '';
$type = $_POST['type'] ?? '';


// Validasi data
if (empty($nopolisi) || empty($namapemilik) || empty($type)) {
    header("Location: ui-alerts.php?error=Semua field harus diisi");
    exit();
}

// Query untuk menambah data
$query = "INSERT INTO kendaraan (nopolisi, namapemilik, type) 
          VALUES ('$nopolisi', '$namapemilik', '$type')";

if (mysqli_query($conn, $query)) {
    echo "Data kendaraan berhasil disimpan";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>