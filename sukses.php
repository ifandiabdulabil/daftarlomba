<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Berhasil</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d47a1, #1565c0, #fbc02d);
            background-size: 400% 400%;
            animation: bgMove 12s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes bgMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .success-card {
            border-radius: 22px;
            max-width: 480px;
            background: #ffffff;
        }

        .trophy-icon {
            font-size: 4.5rem;
            animation: pop 1.5s ease infinite;
        }

        @keyframes pop {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.15); }
        }

        .btn-primary {
            background: linear-gradient(135deg, #f9a825, #fbc02d);
            border: none;
            color: #212121;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #fbc02d, #f9a825);
            color: #000;
        }
    </style>
</head>
<body>

<div class="card success-card shadow-lg text-center p-4">
    <div class="card-body">

        <div class="trophy-icon text-warning mb-3">
            <i class="bi bi-trophy-fill"></i>
        </div>

        <h2 class="fw-bold text-primary mb-2">
            Pendaftaran Berhasil!
        </h2>

        <p class="text-muted fs-5">
            Selamat 🎉 <br>
            Data pendaftaran kamu telah <strong>tersimpan dengan aman</strong>.
            <br>
            Bersiaplah untuk berkompetisi dan raih <strong>prestasi terbaik</strong>!
        </p>

        <div class="d-grid gap-2 mt-4">
            <a href="index.php" class="btn btn-primary btn-lg">
                <i class="bi bi-house-door"></i> Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

</body>
</html>
