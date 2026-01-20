<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

include '../config/database.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM peserta WHERE id='$id'");

header("Location: dashboard.php");
exit;
