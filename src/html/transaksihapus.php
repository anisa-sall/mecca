<?php
include '../koneksi.php';

// Ambil ID dari parameter GET
$idtransaksi = isset($_GET['idtransaksi']) ? $_GET['idtransaksi'] : '';

if (empty($idtransaksi)) {
    header("Location: ui-transaksi.php?error=ID Transaksi tidak valid");
    exit();
}

// Query untuk menghapus data
$query = "DELETE FROM transaksi WHERE idtransaksi = '$idtransaksi'";

if (mysqli_query($conn, $query)) {
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ui-transaksi.php?success=Data transaksi berhasil dihapus");
    } else {
        header("Location: ui-transaksi.php?error=Data transaksi tidak ditemukan");
    }
} else {
    header("Location: ui-transaksi.php?error=Gagal menghapus data: " . mysqli_error($conn));
}

mysqli_close($conn);
?>