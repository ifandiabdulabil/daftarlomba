<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

include '../config/database.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Lomba Nasional</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d47a1, #1565c0, #fbc02d);
            min-height: 100vh;
        }

        .card {
            border-radius: 20px;
        }

        .table thead {
            background: #0d47a1;
            color: #fff;
        }

        .btn-edit {
            background: #fbc02d;
            color: #212121;
            font-weight: bold;
        }

        .btn-edit:hover {
            background: #f9a825;
            color: #000;
        }

        .btn-delete {
            background: #e53935;
            color: #fff;
        }

        .btn-delete:hover {
            background: #c62828;
        }

        .header-title {
            color: #0d47a1;
            font-weight: bold;
        }

        /* MODAL DELETE */
        .modal-header {
            background: linear-gradient(135deg, #e53935, #c62828);
            color: #fff;
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #0d47a1;
            color: #fbc02d;
            z-index: 999;
        }

    </style>
</head>
<body>

<div class="container my-5">
    <div class="card shadow-lg p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="header-title">
                🏆 Dashboard Admin – Data Peserta
            </h3>
            <a href="logout.php" class="btn btn-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Kategori</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM peserta ORDER BY id DESC");

                if (mysqli_num_rows($data) == 0) {
                    echo "<tr><td colspan='7'>Belum ada peserta</td></tr>";
                }

                while ($d = mysqli_fetch_assoc($data)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $d['nama'] ?></td>
                        <td><?= $d['email'] ?></td>
                        <td><?= $d['no_hp'] ?></td>
                        <td><?= $d['kategori'] ?></td>
                        <td><?= $d['created_at'] ?></td>
                        <td>
                            <a href="edit_peserta.php?id=<?= $d['id'] ?>"
                               class="btn btn-edit btn-sm">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <button class="btn btn-delete btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalHapus"
                                data-id="<?= $d['id'] ?>"
                                data-nama="<?= $d['nama'] ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <div class="fs-1 text-danger mb-2">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <p class="fs-5">
                    Yakin ingin menghapus peserta
                    <strong id="namaPeserta"></strong>?
                </p>
                <p class="text-muted">
                    Data yang dihapus <strong>tidak dapat dikembalikan</strong>.
                </p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
                <a href="#" id="btnHapus" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Hapus
                </a>
            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="py-3 text-center text-warning " >
    <small>
        © <?= date('Y') ?> Sistem Pendaftaran Lomba Kreatif Digital |
        Dibuat oleh <strong>Ifandi Abdul Abil</strong> |
        All Rights Reserved
    </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const modalHapus = document.getElementById('modalHapus');
modalHapus.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');

    document.getElementById('namaPeserta').innerText = nama;
    document.getElementById('btnHapus').href = "hapus_peserta.php?id=" + id;
});
</script>

</body>
</html>
