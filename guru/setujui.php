<?php
session_start();
include "../config/database.php";

$id = $_GET['id'];
$guru = $_SESSION['nama'];

mysqli_query($conn, "
    UPDATE izin_sakit 
    SET status='disetujui', verifikasi_guru='$guru'
    WHERE id='$id'
");

header("Location: puskesmas.php");
?>