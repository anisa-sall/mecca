<?php
include '../koneksi.php';

// Ambil data dari POST
$idkasir = $_POST['idkasir'] ?? '';
$namakasir = $_POST['namakasir'] ?? '';


// Validasi data
if (empty($idkasir) || empty($namakasir)) {
    header("Location: ui-kasir.php?error=Semua field harus diisi");
    exit();
}

// Query untuk menambah data
$query = "INSERT INTO kasir (idkasir, namakasir) 
          VALUES ('$idkasir', '$namakasir')";

if (mysqli_query($conn, $query)) {
    echo "Data kasir berhasil disimpan";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>