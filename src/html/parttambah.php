<?php
include '../koneksi.php';

// Ambil data dari POST
$partsnumber = $_POST['partsnumber'] ?? '';
$namaparts = $_POST['namaparts'] ?? '';
$hargasatuan = $_POST['hargasatuan'] ?? '';


// Validasi data
if (empty($partsnumber) || empty($namaparts) || empty($hargasatuan)) {
    header("Location: ui-card.php?error=Semua field harus diisi");
    exit();
}

// Query untuk menambah data
$query = "INSERT INTO part (partsnumber, namaparts, hargasatuan) 
          VALUES ('$partsnumber', '$namaparts', '$hargasatuan')";

if (mysqli_query($conn, $query)) {
    echo "Data part berhasil disimpan";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>