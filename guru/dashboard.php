<?php
session_start();
include "../config/database.php";

// proteksi guru
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.php");
    exit;
}

// ==========================
// STATISTIK
// ==========================

// menunggu
$q1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit 
                           WHERE tujuan='puskesmas' AND status='menunggu'");
$d1 = mysqli_fetch_assoc($q1);

// disetujui
$q2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit 
                           WHERE tujuan='puskesmas' AND status='disetujui'");
$d2 = mysqli_fetch_assoc($q2);

// ditolak
$q3 = mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit 
                           WHERE tujuan='puskesmas' AND status='ditolak'");
$d3 = mysqli_fetch_assoc($q3);

// total
$q4 = mysqli_query($conn, "SELECT COUNT(*) as total FROM izin_sakit 
                           WHERE tujuan='puskesmas'");
$d4 = mysqli_fetch_assoc($q4);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru Piket | SIKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
            color: #1e293b;
        }

        /* Main Content Layout */
        .content {
            margin-left: 260px;
            padding: 24px 32px;
            min-height: 100vh;
            background: #f8fafc;
            transition: margin-left 0.3s ease;
        }

        /* Topbar */
        .topbar {
            background: white;
            padding: 16px 24px;
            border-radius: 16px;
            margin-bottom: 28px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            border: 1px solid #eef2f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f2b3c;
            margin: 0;
            letter-spacing: -0.02em;
        }

        .greeting {
            background: #f8fafc;
            padding: 10px 20px;
            border-radius: 40px;
            font-size: 0.95rem;
            font-weight: 500;
            color: #1e4a6b;
            border: 1px solid #e9eef2;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .greeting i {
            color: #1e4a6b;
            font-size: 1.1rem;
        }

        .greeting span {
            font-weight: 600;
            color: #0f2b3c;
        }

        /* Statistik Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            border: 1px solid #eef2f6;
            transition: all 0.2s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.05);
            border-color: #d0e0eb;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 16px;
        }

        .icon-blue { background: #e6f0ff; color: #1e4a6b; }
        .icon-green { background: #e0f7ea; color: #1f7840; }
        .icon-red { background: #ffe8e8; color: #b33a3a; }
        .icon-purple { background: #edeaff; color: #4f46e5; }

        .stat-label {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #64748b;
            margin-bottom: 8px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0f2b3c;
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .stat-desc {
            font-size: 0.85rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .stat-desc i {
            font-style: normal;
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 500;
            color: #1e4a6b;
        }

        /* Quick Access Card */
        .quick-card {
            background: white;
            border-radius: 24px;
            padding: 32px 28px;
            border: 1px solid #eef2f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }

        .quick-left h4 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f2b3c;
            margin-bottom: 8px;
        }

        .quick-left p {
            color: #64748b;
            font-size: 0.95rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .quick-left p i {
            color: #1e4a6b;
        }

        .btn-modern {
            background: #1e4a6b;
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(30, 74, 107, 0.2);
        }

        .btn-modern:hover {
            background: #0f3b5c;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 74, 107, 0.3);
        }

        .btn-modern i {
            font-size: 1.1rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .content {
                margin-left: 0;
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .topbar {
                flex-direction: column;
                align-items: start;
                gap: 12px;
            }
            .quick-card {
                flex-direction: column;
                align-items: start;
                text-align: left;
            }
            .btn-modern {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<!-- INCLUDE SIDEBAR -->
<?php include "layout/sidebar.php"; ?>

<div class="content">
    <!-- Topbar -->
    <div class="topbar">
        <h3>Dashboard Guru Piket</h3>
        <div class="greeting">
            <i class="bi bi-hand-index-thumb"></i>
            Selamat datang, <span><?= htmlspecialchars($_SESSION['nama']) ?></span>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="stats-grid">
        <!-- Menunggu -->
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-label">Menunggu Persetujuan</div>
            <div class="stat-number"><?= $d1['total'] ?></div>
            <div class="stat-desc">
                <i class="bi bi-clock"></i> perlu verifikasi
            </div>
        </div>

        <!-- Disetujui -->
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-label">Disetujui</div>
            <div class="stat-number"><?= $d2['total'] ?></div>
            <div class="stat-desc">
                <i class="bi bi-check-lg"></i> izin aktif
            </div>
        </div>

        <!-- Ditolak -->
        <div class="stat-card">
            <div class="stat-icon icon-red">
                <i class="bi bi-x-circle"></i>
            </div>
            <div class="stat-label">Ditolak</div>
            <div class="stat-number"><?= $d3['total'] ?></div>
            <div class="stat-desc">
                <i class="bi bi-x-lg"></i> tidak disetujui
            </div>
        </div>

        <!-- Total -->
        <div class="stat-card">
            <div class="stat-icon icon-purple">
                <i class="bi bi-files"></i>
            </div>
            <div class="stat-label">Total Permintaan</div>
            <div class="stat-number"><?= $d4['total'] ?></div>
            <div class="stat-desc">
                <i class="bi bi-archive"></i> semua pengajuan
            </div>
        </div>
    </div>

    <!-- Akses Cepat Card -->
    <div class="quick-card">
        <div class="quick-left">
            <h4>
                <i class="bi bi-hospital me-2" style="color: #1e4a6b;"></i>
                Verifikasi Izin Puskesmas
            </h4>
            <p>
                <i class="bi bi-info-circle"></i>
                Periksa dan konfirmasi izin sakit siswa dengan tujuan puskesmas
            </p>
        </div>
        <a href="puskesmas.php" class="btn-modern">
            <i class="bi bi-eye"></i>
            Lihat Permintaan
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>

</body>
</html>