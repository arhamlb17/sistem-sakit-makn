<?php
session_start();
include "../../config/database.php";

// Proteksi pembina
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: ../data_sakit.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data izin_sakit
$query_ambil = mysqli_query($conn, "SELECT * FROM izin_sakit WHERE id='$id'");
$data = mysqli_fetch_assoc($query_ambil);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='../data_sakit.php';</script>";
    exit;
}

$status_sekarang = strtolower($data['status']);

// Tentukan status baru (ENUM valid)
if ($status_sekarang == "menunggu") {
    $status_baru = "disetujui"; // menunggu → disetujui
} elseif ($status_sekarang == "disetujui") {
    $status_baru = "disetujui"; // tetap disetujui
} elseif ($status_sekarang == "ditolak") {
    $status_baru = "ditolak"; // tetap ditolak
} else {
    $status_baru = "menunggu";
}

// Update status di tabel izin_sakit
$update_utama = mysqli_query($conn, "UPDATE izin_sakit SET status='$status_baru' WHERE id='$id'");
if (!$update_utama) {
    die("Gagal update status izin_sakit: ".mysqli_error($conn));
}

// Sinkronisasi ke tabel riwayat_sakit
$nama_siswa = mysqli_real_escape_string($conn, $data['nama_siswa']);
$tanggal = mysqli_real_escape_string($conn, $data['tanggal']);
$kelas = mysqli_real_escape_string($conn, $data['kelas']);
$asrama = mysqli_real_escape_string($conn, $data['asrama']);
$keluhan = mysqli_real_escape_string($conn, $data['keluhan']);

$cek_riwayat = mysqli_query($conn, "SELECT id FROM riwayat_sakit WHERE nama_siswa='$nama_siswa' AND tanggal='$tanggal'");

if (mysqli_num_rows($cek_riwayat) > 0) {
    // Update status jika sudah ada di riwayat
    mysqli_query($conn, "UPDATE riwayat_sakit SET status='$status_baru' 
                         WHERE nama_siswa='$nama_siswa' AND tanggal='$tanggal'");
} else {
    // Insert baru ke riwayat jika belum ada
    mysqli_query($conn, "INSERT INTO riwayat_sakit (nama_siswa, kelas, asrama, tanggal, keluhan, status) 
                         VALUES ('$nama_siswa', '$kelas', '$asrama', '$tanggal', '$keluhan', '$status_baru')");
}

// Redirect kembali ke halaman data sakit
header("Location: ../data_sakit.php");
exit;
?>