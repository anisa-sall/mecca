<?php
include '../koneksi.php';

// Ambil partsnumber dari parameter GET
$idkasir = isset($_GET['idkasir']) ? $_GET['idkasir'] : '';

if (empty($idkasir)) {
    header("Location: ui-kasir.php?error=ID kasir tidak valid");
    exit();
}

// Query untuk menghapus data
$query = "DELETE FROM kasir WHERE idkasir = '$idkasir'";

if (mysqli_query($conn, $query)) {
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ui-kasir.php?success=Data kasir berhasil dihapus");
    } else {
        header("Location: ui-kasir.php?error=Data kasir tidak ditemukan");
    }
} else {
    header("Location: ui-kasir.php?error=Gagal menghapus data: " . mysqli_error($conn));
}

mysqli_close($conn);
?>