<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Lomba</title>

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

        .btn-success {
            background: linear-gradient(135deg, #f9a825, #fbc02d);
            border: none;
            color: #212121;
            font-weight: bold;
        }

        .btn-success:hover {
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

<!-- ALERT DUPLIKAT -->
<div class="container mt-3">
<?php if (isset($_GET['status']) && $_GET['status'] == 'duplikat') { ?>
    <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
        <strong>Gagal!</strong> Email sudah terdaftar pada kategori ini.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php } ?>
</div>

<!-- FORM PENDAFTARAN -->
<div class="container my-5">
    <div class="card shadow-lg">
        <div class="card-header text-white text-center py-4">
            <h3 class="fw-bold mb-1">
                <i class="bi bi-trophy-fill text-warning"></i> Pendaftaran Lomba Kreatif Digital
            </h3>
            <p class="mb-0 text-light">
                Ajang Kompetisi untuk Meraih Prestasi Terbaik
            </p>
        </div>

        <div class="card-body px-4 py-4 bg-light">
            <form action="proses_daftar.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-person-fill"></i> Nama Lengkap
                    </label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-envelope-fill"></i> Email
                    </label>
                    <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-telephone-fill"></i> No HP
                    </label>
                    <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-award-fill"></i> Kategori Lomba
                    </label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Desain Grafik">🎨 Desain Grafis</option>
                        <option value="Poster Digital">🖼️ Poster Digital</option>
                        <option value="Video Editing">🎬 Video Editing</option>
                        <option value="Animasi">🎞️ Animasi</option>
                    </select>
                </div>

                <button class="btn btn-success btn-lg w-100">
                    <i class="bi bi-trophy"></i> SIMPAN
                </button>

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
