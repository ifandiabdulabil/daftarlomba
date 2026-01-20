<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

include '../config/database.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM peserta WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $no_hp    = $_POST['no_hp'];
    $kategori = $_POST['kategori'];

    mysqli_query($koneksi, "
        UPDATE peserta SET
        nama='$nama',
        email='$email',
        no_hp='$no_hp',
        kategori='$kategori'
        WHERE id='$id'
    ");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Peserta Lomba</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d47a1, #1976d2, #fbc02d);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
            display: flex;
            flex-direction: column;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            border-radius: 20px;
            border: none;
        }

        .card-header {
            background: linear-gradient(135deg, #0d47a1, #1e88e5);
        }

        .form-label {
            font-weight: 600;
            color: #0d47a1;
        }

        .btn-update {
            background: linear-gradient(135deg, #f9a825, #fbc02d);
            border: none;
            color: #212121;
            font-weight: bold;
        }

        .btn-update:hover {
            background: linear-gradient(135deg, #fbc02d, #f9a825);
            color: #000;
        }

        footer {
            margin-top: auto;
            background: #0d47a1;
            color: #fbc02d;
        }
    </style>
</head>
<body>

<!-- FORM EDIT -->
<div class="container my-5">
    <div class="card shadow-lg">
        <div class="card-header text-white text-center py-4">
            <h3 class="fw-bold mb-1">
                <i class="bi bi-pencil-square text-warning"></i> Edit Data Peserta
            </h3>
            <p class="mb-0 text-light">
                Perbarui data peserta lomba dengan benar
            </p>
        </div>

        <div class="card-body px-4 py-4 bg-light">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-person-fill"></i> Nama Lengkap
                    </label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= $d['nama'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-envelope-fill"></i> Email
                    </label>
                    <input type="email" name="email" class="form-control"
                           value="<?= $d['email'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-telephone-fill"></i> No HP
                    </label>
                    <input type="text" name="no_hp" class="form-control"
                           value="<?= $d['no_hp'] ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-award-fill"></i> Kategori Lomba
                    </label>
                    <select name="kategori" class="form-select" required>
                        <option value="Desain Grafik" <?= $d['kategori']=="Desain Grafik"?'selected':'' ?>>
                            🎨 Desain Grafis
                        </option>
                        <option value="Poster Digital" <?= $d['kategori']=="Poster Digital"?'selected':'' ?>>
                            🖼️ Poster Digital
                        </option>
                        <option value="Video Editing" <?= $d['kategori']=="Video Editing"?'selected':'' ?>>
                            🎬 Video Editing
                        </option>
                        <option value="Animasi" <?= $d['kategori']=="Animasi"?'selected':'' ?>>
                            🎞️ Animasi
                        </option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button name="update" class="btn btn-update btn-lg">
                        <i class="bi bi-save"></i> UPDATE DATA
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        Kembali ke Dashboard
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="py-3 text-center">
    <small>
        © <?= date('Y') ?> Sistem Pendaftaran Lomba Kreatif Digital |
        Dibuat oleh <strong>Ifandi Abdul Abil</strong> |
        All Rights Reserved
    </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
