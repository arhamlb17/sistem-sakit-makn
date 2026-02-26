<?php
session_start();
// Gunakan ../../ karena file ini ada di dalam folder 'proses'
include "../../config/database.php"; 

// Proteksi akses
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Gunakan backtick (`) untuk nama tabel agar aman
    $query = mysqli_query($conn, "DELETE FROM `izin_sakit` WHERE id = '$id'");

    if ($query) {
        $_SESSION['success'] = "Data berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus data: " . mysqli_error($conn);
    }
    
    // Kembali ke halaman data siswa (sesuaikan nama filenya, misal data_sakit.php)
    header("Location: ../data_sakit.php"); 
    exit;
} else {
    header("Location: ../data_sakit.php");
    exit;
}
?>