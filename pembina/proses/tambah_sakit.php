<?php
session_start();
include "../../config/database.php"; 


if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_POST['nama_siswa'])) {
    $nama_siswa = htmlspecialchars($_POST['nama_siswa']);
    $kelas      = htmlspecialchars($_POST['kelas']);
    $jurusan    = htmlspecialchars($_POST['jurusan']);
    $asrama     = htmlspecialchars($_POST['asrama']);
    $tanggal    = $_POST['tanggal'];
    $keluhan    = htmlspecialchars($_POST['keluhan']);
    $status     = "menunggu";
    $pembina_id = $_SESSION['id'];


    $query1 = mysqli_query($conn, "
        INSERT INTO `izin_sakit` (`nama_siswa`, `kelas`, `jurusan`, `asrama`, `tanggal`, `keluhan`, `status`, `pembina_id`)
        VALUES ('$nama_siswa', '$kelas', '$jurusan', '$asrama', '$tanggal', '$keluhan', '$status', '$pembina_id')
    ");

    if ($query1) {
   
        mysqli_query($conn, "
            INSERT INTO `riwayat_sakit` (`nama_siswa`, `kelas`, `jurusan`, `asrama`, `tanggal`, `keluhan`, `status`, `pembina_id`)
            VALUES ('$nama_siswa', '$kelas', '$jurusan', '$asrama', '$tanggal', '$keluhan', '$status', '$pembina_id')
        ");

        $_SESSION['success'] = "Data siswa sakit berhasil disimpan.";
    } else {
        $_SESSION['error'] = "Gagal menyimpan data: " . mysqli_error($conn);
    }


    header("Location: ../input_sakit.php");
    exit;
} else {
    header("Location: ../input_sakit.php");
    exit;
}
?>