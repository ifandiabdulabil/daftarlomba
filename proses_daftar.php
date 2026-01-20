<?php
include 'config/database.php';

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$no_hp    = $_POST['no_hp'];
$kategori = $_POST['kategori'];

/* =========================
   1️⃣ CEK DUPLIKAT DULU
========================= */
$cek = mysqli_query(
    $koneksi,
    "SELECT id FROM peserta WHERE email='$email' AND kategori='$kategori'"
);

if (mysqli_num_rows($cek) > 0) {
    // JIKA SUDAH ADA
    header("Location: daftar.php?status=duplikat");
    exit;
}

/* =========================
   2️⃣ JIKA BELUM ADA → INSERT
========================= */
$query = "INSERT INTO peserta (nama, email, no_hp, kategori)
          VALUES ('$nama', '$email', '$no_hp', '$kategori')";

mysqli_query($koneksi, $query);

/* =========================
   3️⃣ BERHASIL
========================= */
header("Location: sukses.php");
exit;
