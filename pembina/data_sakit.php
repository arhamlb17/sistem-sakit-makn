<?php
session_start();
require_once "../config/database.php";

// proteksi halaman pembina
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../auth/login.php");
    exit;
}

// ambil data sakit dengan pengurutan terbaru
$data = mysqli_query($conn, "SELECT * FROM izin_sakit ORDER BY tanggal DESC, created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa Sakit | SIKAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <?php include "layout/sidebar.php"; ?>

    <div class="main-content">

        <div class="topbar">
            <div class="topbar-left">
                <h3 class="mb-0">Data Kesehatan Siswa</h3>
                <p class="text-muted small mb-0">Manajemen laporan sakit harian</p>
            </div>
            <div class="topbar-right">
                <div class="avatar-circle">
                    <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold text-dark mb-1">Daftar Siswa Sakit</h5>
                    <p class="text-muted small mb-0">Total: <?= mysqli_num_rows($data) ?> laporan ditemukan</p>
                </div>
                <a href="input_sakit.php" class="btn btn-indigo px-4 py-2">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Laporan
                </a>
            </div>

            <div class="table-container">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Siswa</th>
                            <th>Info Kelas</th>
                            <th>Tanggal</th>
                            <th>Keluhan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($data)) :
                            // badge status logic
                            $status = strtolower($row['status']);
                            if ($status == "menunggu") {
                                $badge = "badge-yellow";
                                $icon = "bi-clock-history";
                            } elseif ($status == "disetujui" || $status == "selesai") {
                                $badge = "badge-green";
                                $icon = "bi-check-circle";
                            } else {
                                $badge = "badge-red";
                                $icon = "bi-x-circle";
                            }
                        ?>
                            <tr>
                                <td class="text-center text-muted fw-bold"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold"><?= $row['nama_siswa'] ?></div>
                                    <span class="badge bg-light text-dark border"><?= $row['asrama'] ?></span>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= $row['kelas'] ?></div>
                                    <div class="small text-muted"><?= $row['jurusan'] ?></div>
                                </td>
                                <td class="small text-muted">
                                    <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                </td>
                                <td class="text-wrap" style="max-width: 200px;">
                                    <span class="text-truncate d-block" title="<?= $row['keluhan'] ?>">
                                        <?= $row['keluhan'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $badge ?> d-inline-flex align-items-center">
                                        <i class="bi <?= $icon ?> me-1"></i> <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="update_sakit.php?id=<?= $row['id'] ?>" class="btn-action btn-edit" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="proses/update_status.php?id=<?= $row['id'] ?>" class="btn-action btn-done" title="Tandai Selesai">
                                            <i class="bi bi-check2-all"></i>
                                        </a>
                                        <a href="proses/hapus.php?id=<?= $row['id'] ?>" class="btn-action btn-delete"
                                            onclick="return confirm('Hapus data <?= $row['nama_siswa'] ?>?')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>