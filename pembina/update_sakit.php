<?php
session_start();
include "../config/database.php";

// proteksi
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../auth/login.php");
    exit;
}

// ambil data
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM izin_sakit WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Sakit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
        }


        /* Main content */
        .content {
            flex: 1;
            padding: 30px 40px;
            background-color: #f0f2f5;
            min-height: 100vh;
        }

        /* Card styling */
        .card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            padding: 35px 40px;
            max-width: 800px;
            margin: 0 auto;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .card:hover {
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
        }

        .card h3 {
            color: #1e293b;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #3b82f6;
            display: inline-block;
        }

        /* Form styling */
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-weight: 500;
            color: #334155;
            font-size: 15px;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        label i {
            color: #3b82f6;
            width: 20px;
            font-size: 16px;
        }

        input,
        textarea {
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #f8fafc;
            color: #1e293b;
            width: 100%;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #3b82f6;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        input:hover,
        textarea:hover {
            border-color: #94a3b8;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        /* Button styling */
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px dashed #e2e8f0;
        }

        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: 0.5px;
            flex: 1;
        }

        .btn-green {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
        }

        .btn-green:hover {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
        }

        .btn-red {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-red:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }

        .btn i {
            font-size: 18px;
        }

        /* Input with icon */
        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .input-icon input {
            padding-left: 45px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .content {
                padding: 20px;
            }

            .card {
                padding: 25px 20px;
            }

            .btn-group {
                flex-direction: column;
            }

            .card h3 {
                font-size: 24px;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeIn 0.5s ease-out;
        }

        /* Form row for 2 columns */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        /* Status badge */
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-left: 15px;
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <?php include "layout/sidebar.php"; ?>
    <link rel="stylesheet" href="assets/style.css">
    <div class="content">
        <div class="card">
            <h3>
                <i class="fas fa-edit" style="margin-right: 10px; color: #3b82f6;"></i>
                Edit Data Sakit
                
            </h3>

            <form action="proses/update_sakit.php" method="POST">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-user"></i>
                            Nama Lengkap
                        </label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama_siswa']) ?>" required placeholder="Masukkan nama siswa">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-graduation-cap"></i>
                            Kelas
                        </label>
                        <input type="text" name="kelas" value="<?= htmlspecialchars($row['kelas']) ?>" required placeholder="Contoh: X IPA 1">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-home"></i>
                            Asrama
                        </label>
                        <input type="text" name="asrama" value="<?= htmlspecialchars($row['asrama']) ?>" required placeholder="Nama asrama">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-calendar"></i>
                            Tanggal
                        </label>
                        <input type="date" name="tanggal" value="<?= $row['tanggal'] ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-notes-medical"></i>
                        Keluhan / Keterangan
                    </label>
                    <textarea name="keluhan" required placeholder="Jelaskan keluhan atau kondisi siswa..."><?= htmlspecialchars($row['keluhan']) ?></textarea>
                </div>

                <!-- Info tambahan -->
                <div style="background: #f0f9ff; padding: 15px 20px; border-radius: 16px; margin-top: 10px; border-left: 4px solid #3b82f6;">
                    <div style="display: flex; gap: 15px; align-items: center; color: #0369a1;">
                        <i class="fas fa-info-circle" style="font-size: 20px;"></i>
                        <span style="font-size: 14px;">Pastikan data yang diisi sudah benar sebelum menyimpan perubahan.</span>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-green">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                    <a href="data_sakit.php" class="btn btn-red">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Optional: Add confirmation before leave
        document.querySelector('.btn-red').addEventListener('click', function(e) {
            if (!confirm('Yakin ingin membatalkan? Perubahan tidak akan disimpan.')) {
                e.preventDefault();
            }
        });

        // Auto-resize textarea
        const textarea = document.querySelector('textarea');
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    </script>
</body>

</html>