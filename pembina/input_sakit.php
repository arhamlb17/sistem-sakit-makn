<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Siswa Sakit | SIKAS</title>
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
                <h4 class="fw-bold mb-0">Input Siswa Sakit</h4>
                <p class="text-muted small mb-0">Tambah data siswa sakit baru</p>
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
            <div class="card p-4">

                <!-- Pesan sukses / error -->
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success mb-3"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>

                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger mb-3"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <!-- Form Input -->
                <form action="proses/tambah_sakit.php" method="POST">
                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama_siswa" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text" name="kelas" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Asrama</label>
                        <select name="asrama" class="form-select" required>
                            <option value="">-- pilih --</option>
                            <option value="Putra">Putra</option>
                            <option value="Putri">Putri</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Keluhan</label>
                        <textarea name="keluhan" class="form-control" rows="3" required></textarea>
                    </div>

                    <button type="submit" class="action-btn btn-indigo mt-3">Simpan</button>
                </form>

            </div>
        </div>
    </div>

</body>
</html>