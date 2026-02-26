<?php
session_start();
require_once "../config/database.php";

// Proteksi login pembina
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../auth/login.php");
    exit;
}

// ==========================
// STATISTIK DASHBOARD
// ==========================
$today = date('Y-m-d');
$bulan = date('m');
$tahun = date('Y');

// Query Statistik
$d_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit WHERE tanggal='$today'"));
$d_wait  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit WHERE LOWER(status)='menunggu'"));
$d_month = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit WHERE MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pembina | SIKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <?php include "layout/sidebar.php"; ?>

    <div class="main-content">
        <nav class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0">Dashboard</h4>
                <p class="text-muted small mb-0">Selamat datang kembali, <?= $_SESSION['nama'] ?> 👋</p>
            </div>
            <div class="user-profile d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <p class="fw-semibold mb-0"><?= $_SESSION['nama'] ?></p>
                    <small class="text-muted text-capitalize"><?= $_SESSION['role'] ?></small>
                </div>
                <div class="avatar-circle">
                    <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
                </div>
            </div>
        </nav>

        <div class="container-fluid py-4">

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon icon-orange">
                            <i class="bi bi-person-pulse"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $d_today['total'] ?></h3>
                            <p>Sakit Hari Ini</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon icon-blue">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $d_wait['total'] ?></h3>
                            <p>Menunggu Konfirmasi</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon icon-indigo">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $d_month['total'] ?></h3>
                            <p>Total Bulan Ini</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-card">
                <a href="input_sakit.php" class="action-btn">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Input Sakit</span>
                </a>
                <a href="data_sakit.php" class="action-btn">
                    <i class="bi bi-table"></i>
                    <span>Data Siswa</span>
                </a>
                <a href="rekap.php" class="action-btn">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan</span>
                </a>
                <a href="izin_berobat.php" class="action-btn">
                    <i class="bi bi-hospital"></i>
                    <span>Izin Berobat</span>
                </a>
            </div>

        </div>
    </div>

</body>

</html>