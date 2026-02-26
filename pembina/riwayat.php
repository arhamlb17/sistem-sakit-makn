<?php
session_start();
include "../config/database.php";

// Proteksi pembina
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../auth/login.php");
    exit;
}

// ================= PAGINATION =================
$limit = 10; // jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// ================= FILTER TANGGAL =================
$where = "";
if (isset($_GET['tanggal']) && $_GET['tanggal'] != "") {
    $tgl = $_GET['tanggal'];
    $where = "WHERE tanggal='$tgl'";
}

// ================= HITUNG TOTAL DATA =================
$total_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM riwayat_sakit $where");
$total_row = mysqli_fetch_assoc($total_query);
$total_data = $total_row['total'];
$total_page = ceil($total_data / $limit);

// ================= AMBIL DATA =================
$data = mysqli_query($conn, "
    SELECT * FROM riwayat_sakit
    $where
    ORDER BY created_at DESC
    LIMIT $start, $limit
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Sakit | SIKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <?php include "layout/sidebar.php"; ?>

    <div class="main-content">

        <!-- TOPBAR -->
        <nav class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0">Riwayat Sakit Siswa</h4>
                <p class="text-muted small mb-0">Daftar riwayat izin sakit siswa</p>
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

        <!-- CONTENT -->
        <div class="container-fluid py-4">
            <div class="card p-4">

                <!-- FILTER -->
                <form method="GET" class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <input type="date" name="tanggal" class="form-control" value="<?= $_GET['tanggal'] ?? '' ?>">
                    <button type="submit" class="btn btn-indigo">Filter</button>
                    <a href="riwayat.php" class="btn btn-red">Reset</a>
                </form>

                <!-- TABLE -->
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Asrama</th>
                                <th>Tanggal</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = $start + 1;
                            while ($row = mysqli_fetch_assoc($data)):
                                // Konversi status untuk halaman Riwayat
                                if ($row['status'] == "menunggu") {
                                    $badge = "badge badge-yellow";
                                    $status_riwayat = "Menunggu";
                                } elseif ($row['status'] == "disetujui") {
                                    $badge = "badge badge-green";
                                    $status_riwayat = "Selesai"; // ubah disetujui jadi selesai
                                } else {
                                    $badge = "badge badge-red";
                                    $status_riwayat = "Ditolak"; // tetap ditolak
                                }
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                                    <td><?= htmlspecialchars($row['kelas']) ?></td>
                                    <td><?= htmlspecialchars($row['asrama']) ?></td>
                                    <td><?= $row['tanggal'] ?></td>
                                    <td><?= htmlspecialchars($row['keluhan']) ?></td>
                                    <td><span class="<?= $badge ?>"><?= $status_riwayat ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <?php if ($total_page > 1): ?>
                    <nav class="mt-3">
                        <ul class="pagination">
                            <?php for ($i = 1; $i <= $total_page; $i++): ?>
                                <li class="<?= ($i == $page) ? 'active' : '' ?>">
                                    <a href="?page=<?= $i ?><?= isset($_GET['tanggal']) ? '&tanggal=' . $_GET['tanggal'] : '' ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>

            </div>
        </div>

    </div>

</body>

</html>