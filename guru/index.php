<?php
session_start();
include "../config/database.php";

// proteksi halaman guru
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.php");
    exit;
}

// QUERY DATA MENUNGGU
$data = mysqli_query($conn, "
    SELECT * FROM izin_sakit
    WHERE LOWER(status) = 'menunggu'
    ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Siswa Sakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- NAVBAR (DIGABUNG LANGSUNG) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">Sistem Sakit Asrama</a>

            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Data Siswa Sakit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="riwayat.php">Riwayat</a>
                </li>
            </ul>

            <span class="navbar-text text-white me-3">
                <?= $_SESSION['nama']; ?>
            </span>

            <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header fw-bold">Data Siswa Sakit (Menunggu Verifikasi)</div>
            <div class="card-body">

                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jurusan</th> <!-- Kolom baru -->
                            <th>Asrama</th> <!-- Kolom baru -->
                            <th>Tanggal</th>
                            <th>Keluhan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($data) > 0): ?>
                            <?php $no = 1;
                            while ($r = mysqli_fetch_assoc($data)) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $r['nama_siswa'] ?></td>
                                    <td><?= $r['kelas'] ?></td>
                                    <td><?= $r['jurusan'] ?></td> <!-- Data Jurusan -->
                                    <td><?= $r['asrama'] ?></td> <!-- Data Asrama -->
                                    <td><?= $r['tanggal'] ?></td>
                                    <td><?= $r['keluhan'] ?></td>
                                    <td>
                                        <a href="verifikasi.php?id=<?= $r['id'] ?>&status=disetujui"
                                            class="btn btn-success btn-sm">Setujui</a>
                                        <a href="verifikasi.php?id=<?= $r['id'] ?>&status=ditolak"
                                            class="btn btn-danger btn-sm">Tolak</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    Belum ada data menunggu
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