<?php
include '../koneksi.php';

// Ambil nopolisi dari parameter GET
$nopolisi = isset($_GET['nopolisi']) ? $_GET['nopolisi'] : '';

if (empty($nopolisi)) {
    header("Location: ui-alerts.php?error=No. Polisi kendaraan tidak valid");
    exit();
}

// Query untuk menghapus data
$query = "DELETE FROM kendaraan WHERE nopolisi = '$nopolisi'";

if (mysqli_query($conn, $query)) {
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ui-alerts.php?success=Data kendaraan berhasil dihapus");
    } else {
        header("Location: ui-alerts.php?error=Data kendaraan tidak ditemukan");
    }
} else {
    header("Location: ui-alerts.php?error=Gagal menghapus data: " . mysqli_error($conn));
}

mysqli_close($conn);
?>