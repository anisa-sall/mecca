<?php
include '../koneksi.php';

// Ambil ID dari parameter GET
$idcustomer = isset($_GET['idcustomer']) ? $_GET['idcustomer'] : '';

if (empty($idcustomer)) {
    header("Location: ui-buttons.php?error=ID Customer tidak valid");
    exit();
}

// Query untuk menghapus data
$query = "DELETE FROM customer WHERE idcustomer = '$idcustomer'";

if (mysqli_query($conn, $query)) {
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ui-buttons.php?success=Data customer berhasil dihapus");
    } else {
        header("Location: ui-buttons.php?error=Data customer tidak ditemukan");
    }
} else {
    header("Location: ui-buttons.php?error=Gagal menghapus data: " . mysqli_error($conn));
}

mysqli_close($conn);
?>