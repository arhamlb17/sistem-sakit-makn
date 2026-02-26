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
<html>
<head>
    <title>Verifikasi Puskesmas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f8fafc;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .content {
            margin-left: 260px;
            padding: 24px 32px;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e9eef2;
        }

        .topbar h3 {
            font-size: 1.75rem;
            font-weight: 600;
            color: #0b2b3c;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .back-link {
            background: white;
            padding: 10px 20px;
            border-radius: 40px;
            font-size: 0.95rem;
            font-weight: 500;
            color: #1e4a6b;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
            border: 1px solid #e2e8f0;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .back-link:hover {
            background: #f1f5f9;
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
        }

        /* Table Styles */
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
        }

        .btn-approve, .btn-reject {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s;
        }

        .btn-approve {
            background: #e0f7ea;
            color: #1f7840;
            border: 1px solid #b8e0c5;
        }

        .btn-approve:hover {
            background: #1f7840;
            color: white;
        }

        .btn-reject {
            background: #ffe8e8;
            color: #b33a3a;
            border: 1px solid #fccccc;
        }

        .btn-reject:hover {
            background: #b33a3a;
            color: white;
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
            opacity: 0.3;
        }

        @media (max-width: 992px) {
            .content { margin-left: 0; padding: 20px; }
            table { display: block; overflow-x: auto; }
        }
    </style>
</head>
<body>

<!-- INCLUDE SIDEBAR -->
<?php include "layout/sidebar.php"; ?>

<div class="content">
    <!-- Topbar -->
    <div class="topbar">
        <h3>Verifikasi Izin Puskesmas</h3>
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="table-header">
            <h4>Daftar Permintaan Izin Puskesmas</h4>
            <span class="filter-badge">
                <i class="fas fa-filter"></i> Tujuan: Puskesmas
            </span>
        </div>

        <table>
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
                                if ($row['status'] == 'menunggu') $status_class = 'status-menunggu';
                                elseif ($row['status'] == 'disetujui') $status_class = 'status-disetujui';
                                elseif ($row['status'] == 'ditolak') $status_class = 'status-ditolak';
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
                                            <i class="fas fa-check"></i> Setujui
                                        </a>
                                        <a href="tolak.php?id=<?= $row['id'] ?>&status=ditolak" 
                                           class="btn-reject"
                                           onclick="return confirm('Tolak izin ini?')">
                                            <i class="fas fa-times"></i> Tolak
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span style="color:#8ba0b2; font-size:0.85rem;">
                                        <i class="fas fa-lock"></i> Terkunci
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Belum ada permintaan izin puskesmas</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>