<?php
session_start();
include "../config/database.php";

// Proteksi halaman pembina
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../auth/login.php");
    exit;
}

// ==========================
// TOTAL SAKIT
// ==========================
$q_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit");
$d_total = mysqli_fetch_assoc($q_total);

// ==========================
// IZIN BEROBAT
// ==========================
$q_berobat = mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit 
                                  WHERE LOWER(keluhan) LIKE '%berobat%'");
$d_berobat = mysqli_fetch_assoc($q_berobat);

// ==========================
// DITOLAK
// ==========================
$q_tolak = mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit 
                                WHERE LOWER(status)='ditolak'");
$d_tolak = mysqli_fetch_assoc($q_tolak);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Pembina | SIKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

</head>

<body>

    <?php include "layout/sidebar.php"; ?>

    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h4 class="fw-bold mb-1">Rekap & Statistik</h4>
                <small class="text-muted">Ringkasan data izin sakit siswa</small>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <p class="fw-semibold mb-0"><?= $_SESSION['nama'] ?></p>
                    <small class="text-muted text-capitalize"><?= $_SESSION['role'] ?></small>
                </div>
                <div class="avatar-circle">
                    <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
                </div>
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="container-fluid py-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-box">
                        <i class="bi bi-heart-pulse-fill icon"></i>
                        <small>Total Sakit</small>
                        <h3><?= $d_total['total'] ?></h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-box">
                        <i class="bi bi-hospital icon"></i>
                        <small>Izin Berobat</small>
                        <h3><?= $d_berobat['total'] ?></h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-box">
                        <i class="bi bi-x-circle icon"></i>
                        <small>Ditolak</small>
                        <h3><?= $d_tolak['total'] ?></h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>

</html>