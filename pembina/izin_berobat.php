<?php
session_start();
include "../config/database.php";

// Proteksi halaman pembina
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data siswa yang mengajukan izin berobat
$data = mysqli_query($conn, "SELECT * FROM izin_sakit ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izin Berobat | SIKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

    <?php include "layout/sidebar.php"; ?>

    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h4 class="fw-bold mb-1">Izin Berobat ke Puskesmas</h4>
                <small class="text-muted">Daftar siswa yang mengajukan izin berobat</small>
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

        <!-- CONTENT -->
        <div class="container-fluid py-4">
            <div class="card">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Asrama</th>
                                <th>Tanggal</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($d = mysqli_fetch_assoc($data)):
                                if ($d['status'] == 'menunggu') $badge = 'badge badge-yellow';
                                elseif ($d['status'] == 'disetujui') $badge = 'badge badge-green';
                                else $badge = 'badge badge-red';
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($d['nama_siswa']) ?></td>
                                    <td><?= htmlspecialchars($d['kelas']) ?></td>
                                    <td><?= htmlspecialchars($d['asrama']) ?></td>
                                    <td><?= $d['tanggal'] ?></td>
                                    <td><?= htmlspecialchars($d['keluhan']) ?></td>
                                    <td><span class="<?= $badge ?>"><?= ucfirst($d['status']) ?></span></td>
                                    <td>
                                        <?php if ($d['tujuan'] == 'puskesmas' && $d['status'] == 'menunggu'): ?>
                                            <span class="badge badge-yellow">Menunggu Persetujuan Guru</span>
                                        <?php elseif ($d['status'] == 'disetujui'): ?>
                                            <span class="badge badge-green">Disetujui Guru</span>
                                        <?php elseif ($d['status'] == 'ditolak'): ?>
                                            <span class="badge badge-red">Ditolak Guru</span>
                                        <?php else: ?>
                                            <a href="kirim_puskesmas.php?id=<?= $d['id'] ?>" class="action-btn btn-indigo" onclick="return confirm('Ajukan izin berobat ke puskesmas?')">
                                                Izin Berobat
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

</body>

</html>