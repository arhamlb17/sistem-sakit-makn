<?php
include "../config/database.php";

$id = $_GET['id'];

mysqli_query($conn, "UPDATE izin_sakit 
                     SET tujuan='puskesmas', status='menunggu'
                     WHERE id='$id'");

header("Location: izin_berobat.php");
?>