<?php
session_start();
include 'config/database.php';

if (isset($_POST['login_admin'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM admin WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['admin'] = $username;
        header("Location: admin/dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Lomba Kreatif Digital</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d47a1, #1565c0, #fbc02d);
            background-size: 400% 400%;
            animation: bgMove 12s ease infinite;
        }

        @keyframes bgMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .navbar {
            background: #0d47a1;
        }

        .hero-card {
            border-radius: 22px;
            background: #fff;
        }

        .badge {
            padding: 8px 14px;
        }

        .btn-success {
            background: linear-gradient(135deg, #f9a825, #fbc02d);
            border: none;
            font-weight: bold;
            color: #212121;
        }

        /* ===== MEDALI ===== */
        .medal-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 30px;
        }

        .medal {
            text-align: center;
            transition: transform 0.3s ease;
        }

        .medal:hover {
            transform: translateY(-10px);
        }

        .medal-main {
            transform: translateY(-20px);
        }

        .medal-main:hover {
            transform: translateY(-30px);
        }

        /* ================================
        GALERI PERLOMBAAN
        ================================ */
        .gallery-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #0d47a1, #1565c0, #fbc02d);
            background-size: 400% 400%;
            animation: bgMove 12s ease infinite;
        }

        /* Judul & deskripsi galeri */
        .gallery-section h2 {
            color: #ffffff;
            font-weight: bold;
        }

        .gallery-section p {
            color: #e3f2fd;
        }

        /* Card galeri */
        .gallery-card {
            border-radius: 20px;
            overflow: hidden;
            border: none;
            background: #ffffff;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        /* Hover efek */
        .gallery-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 18px 35px rgba(0, 0, 0, 0.25);
        }

        /* Gambar galeri */
        .gallery-card img {
            height: 220px;
            width: 100%;
            object-fit: cover;
        }

        /* Body card */
        .gallery-card .card-body {
            padding: 18px;
        }

        /* Judul kategori */
        .gallery-card h6 {
            color: #0d47a1;
            font-weight: bold;
            margin-bottom: 6px;
        }

        /* Deskripsi */
        .gallery-card p {
            color: #555;
            font-size: 0.85rem;
            margin-bottom: 0;
        }

        /* Responsif HP */
        @media (max-width: 768px) {
            .gallery-section {
                padding: 60px 0;
            }

            .gallery-card img {
                height: 180px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <span class="navbar-brand fw-bold">
            <i class="bi bi-trophy-fill text-warning"></i> Sistem Pendaftaran Lomba Kreatif Digital
        </span>
        <button class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#loginAdmin">
            <i class="bi bi-person-lock"></i> Login Admin
        </button>
    </div>
</nav>

<!-- HERO -->
<div class="container my-5">
    <div class="card hero-card shadow-lg p-4">
        <div class="row align-items-center">

            <!-- KIRI -->
            <div class="col-md-6">
                <h1 class="fw-bold text-primary">
                    LOMBA KREATIF DIGITAL 2025
                </h1>
                <p class="text-muted fs-5">
                    Wadah kreativitas generasi muda Indonesia untuk berkompetisi
                    dan meraih prestasi.
                </p>

                <div class="mb-3">
                    <span class="badge bg-primary">Desain Grafis</span>
                    <span class="badge bg-success">Poster Digital</span>
                    <span class="badge bg-warning text-dark">Video Editing</span>
                    <span class="badge bg-danger">Animasi</span>
                </div>

                <a href="daftar.php" class="btn btn-success btn-lg mt-3">
                    <i class="bi bi-pencil-square"></i> Daftar Sekarang
                </a>
            </div>

            <!-- KANAN MEDALI -->
            <div class="col-md-6 text-center mt-4 mt-md-0">
                <div class="medal-wrapper">

                    <!-- JUARA 2 -->
                    <div class="medal">
                        <img src="https://cdn-icons-png.flaticon.com/512/2583/2583319.png" width="110">
                        <div class="fw-bold mt-2">Juara 2</div>
                    </div>

                    <!-- JUARA 1 -->
                    <div class="medal medal-main">
                        <img src="https://cdn-icons-png.flaticon.com/512/2583/2583344.png" width="160">
                        <div class="fw-bold mt-2 text-warning fs-5">Juara 1</div>
                    </div>

                    <!-- JUARA 3 -->
                    <div class="medal">
                        <img src="https://cdn-icons-png.flaticon.com/512/2583/2583322.png" width="100">
                        <div class="fw-bold mt-2">Juara 3</div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- GALERI -->
<section class="gallery-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-light">Galeri Perlombaan</h2>
            <p class="text-light">Cuplikan gambar</p>
        </div>

        <div class="row g-4">

            <!-- DESAIN GRAFIS -->
            <div class="col-md-3">
                <div class="card gallery-card h-100">
                    <img src="assets/img/desain-grafis.png" class="card-img-top" alt="Desain Grafis">
                    <div class="card-body">
                        <h6 class="fw-bold">Desain Grafis</h6>
                        <p class="text-muted small">
                            Kreativitas visual dan konsep desain modern.
                        </p>
                    </div>
                </div>
            </div>

            <!-- POSTER DIGITAL -->
            <div class="col-md-3">
                <div class="card gallery-card h-100">
                    <img src="assets/img/poster-digital.png" class="card-img-top" alt="Poster Digital">
                    <div class="card-body">
                        <h6 class="fw-bold">Poster Digital</h6>
                        <p class="text-muted small">
                            Poster kreatif dengan pesan visual yang kuat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- VIDEO EDITING -->
            <div class="col-md-3">
                <div class="card gallery-card h-100">
                    <img src="assets/img/video-editing.png" class="card-img-top" alt="Video Editing">
                    <div class="card-body">
                        <h6 class="fw-bold">Video Editing</h6>
                        <p class="text-muted small">
                            Editing video kreatif dengan storytelling kuat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ANIMASI DIGITAL -->
            <div class="col-md-3">
                <div class="card gallery-card h-100">
                    <img src="assets/img/animasi-digital.png" class="card-img-top" alt="Animasi Digital">
                    <div class="card-body">
                        <h6 class="fw-bold">Animasi Digital</h6>
                        <p class="text-muted small">
                            Karya animasi 2D & 3D inovatif.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- MODAL LOGIN ADMIN -->
<div class="modal fade" id="loginAdmin">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-shield-lock"></i> Login Admin
                    </h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <?php if (isset($error)) { ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php } ?>
                    <input class="form-control mb-3" name="username" placeholder="Username" required>
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success w-100" name="login_admin">
                        Login Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="py-3 text-center text-warning" style=" background: #0d47a1;">
    <small>
        © <?= date('Y') ?> Sistem Pendaftaran Lomba Kreatif Digital |
        Dibuat oleh <strong>Ifandi Abdul Abil</strong> |
        All Rights Reserved
    </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
