<?php
session_start();
include "../config/database.php";

// proteksi guru
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data izin puskesmas
$query = mysqli_query($conn, "SELECT * FROM izin_sakit WHERE tujuan='puskesmas' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Izin Puskesmas | SIKAS</title>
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
            flex-wrap: wrap;
            gap: 16px;
        }

        .topbar h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f2b3c;
            margin: 0;
            letter-spacing: -0.02em;
        }

        .back-link {
            background: #f8fafc;
            padding: 10px 20px;
            border-radius: 40px;
            font-size: 0.95rem;
            font-weight: 500;
            color: #1e4a6b;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .back-link:hover {
            background: #f1f5f9;
            color: #0f3b5c;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.02);
            border: 1px solid #edf2f7;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .table-header h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #0b2b3c;
            margin: 0;
        }

        .filter-badge {
            background: #e8f0fe;
            color: #1e5b8a;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 16px 12px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #5e7f94;
            border-bottom: 2px solid #edf2f7;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #edf2f7;
            color: #1e3a5f;
            font-size: 0.95rem;
            vertical-align: middle;
        }

        tr:hover td {
            background: #f8fafc;
        }

        /* Status Badge */
        .status-badge {
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-menunggu {
            background: #fff3d8;
            color: #b45b0a;
        }

        .status-disetujui {
            background: #e0f7ea;
            color: #1f7840;
        }

        .status-ditolak {
            background: #ffe8e8;
            color: #b33a3a;
        }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-approve, .btn-reject {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            cursor: pointer;
        }

        .btn-approve {
            background: #e0f7ea;
            color: #1f7840;
            border: 1px solid #b8e0c5;
        }

        .btn-approve:hover {
            background: #1f7840;
            color: white;
            border-color: #1f7840;
        }

        .btn-reject {
            background: #ffe8e8;
            color: #b33a3a;
            border: 1px solid #fccccc;
        }

        .btn-reject:hover {
            background: #b33a3a;
            color: white;
            border-color: #b33a3a;
        }

        .locked-text {
            color: #8ba0b2;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #8ba0b2;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.4;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .content {
                margin-left: 0;
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            th, td {
                padding: 12px 8px;
            }
            .action-btns {
                flex-direction: column;
                gap: 6px;
            }
            .btn-approve, .btn-reject {
                justify-content: center;
            }
            .topbar {
                flex-direction: column;
                align-items: start;
            }
        }
    </style>
</head>
<body>

<!-- INCLUDE SIDEBAR (sama seperti halaman dashboard) -->
<?php include "layout/sidebar.php"; ?>

<div class="content">
    <!-- Topbar dengan judul dan tombol kembali -->
    <div class="topbar">
        <h3>Verifikasi Izin Puskesmas</h3>
        <a href="dashboard.php" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="table-header">
            <h4>Daftar Permintaan Izin Puskesmas</h4>
            <span class="filter-badge">
                <i class="bi bi-funnel"></i> Tujuan: Puskesmas
            </span>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($row['nama_siswa']) ?></strong></td>
                                <td><?= htmlspecialchars($row['kelas']) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                <td><?= htmlspecialchars($row['keluhan']) ?></td>
                                <td>
                                    <?php
                                    $status_class = '';
                                    if ($row['status'] == 'menunggu') {
                                        $status_class = 'status-menunggu';
                                    } elseif ($row['status'] == 'disetujui') {
                                        $status_class = 'status-disetujui';
                                    } elseif ($row['status'] == 'ditolak') {
                                        $status_class = 'status-ditolak';
                                    }
                                    ?>
                                    <span class="status-badge <?= $status_class ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'menunggu'): ?>
                                        <div class="action-btns">
                                            <a href="setujui.php?id=<?= $row['id'] ?>&status=disetujui" 
                                               class="btn-approve" 
                                               onclick="return confirm('Setujui izin ini?')">
                                                <i class="bi bi-check-lg"></i> Setujui
                                            </a>
                                            <a href="tolak.php?id=<?= $row['id'] ?>&status=ditolak" 
                                               class="btn-reject"
                                               onclick="return confirm('Tolak izin ini?')">
                                                <i class="bi bi-x-lg"></i> Tolak
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <div class="locked-text">
                                            <i class="bi bi-lock-fill"></i> Terkunci
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Belum ada permintaan izin puskesmas</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>