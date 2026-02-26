<?php
include "../config/database.php";
$id = $_GET['id'];
$status = $_GET['status'];
mysqli_query($conn, "UPDATE izin_sakit SET status='$status' WHERE id='$id'");
header("Location: dashboard.php");
