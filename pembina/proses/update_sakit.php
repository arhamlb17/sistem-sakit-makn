<?php
session_start();
include "../../config/database.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pembina') {
    header("Location: ../../auth/login.php");
    exit;
}

$id = $_POST['id'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$asrama = $_POST['asrama'];
$tanggal = $_POST['tanggal'];
$keluhan = $_POST['keluhan'];

$update = mysqli_query($conn,"UPDATE izin_sakit SET
    nama_siswa='$nama',
    kelas='$kelas',
    asrama='$asrama',
    tanggal='$tanggal',
    keluhan='$keluhan'
    WHERE id='$id'
");

if($update){
    echo "<script>alert('Data berhasil diupdate');window.location='../data_sakit.php';</script>";
}else{
    echo "<script>alert('Gagal update');window.location='../data_sakit.php';</script>";
}