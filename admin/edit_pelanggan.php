<?php
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "../config/koneksi.php";

$id_user = $_GET['id'] ?? 0;
$pesan = "";

// Mengambil data pelanggan
$query = $pdo->prepare("SELECT * FROM users WHERE id_user = ? AND role = 'pelanggan'");
$query->execute([$id_user]);
$pelanggan = $query->fetch(PDO::FETCH_ASSOC);

// Jika data tidak ditemukan
if (!$pelanggan) {
    header("Location: pelanggan.php");
    exit;
}

// Proses edit pelanggan
if (isset($_POST['ubah'])) {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);

    // Memeriksa email yang sudah digunakan
    $cek = $pdo->prepare("
        SELECT COUNT(*) FROM users
        WHERE email = ? AND id_user != ?
    ");
    $cek->execute([$email, $id_user]);

    if ($nama == "" || $email == "") {

        $pesan = "Nama dan email harus diisi.";

    } elseif ($cek->fetchColumn() > 0) {

        $pesan = "Email sudah digunakan oleh pengguna lain.";

    } else {

        $update = $pdo->prepare("
            UPDATE users
            SET nama = ?, email = ?
            WHERE id_user = ? AND role = 'pelanggan'
        ");

        $update->execute([$nama, $email, $id_user]);

        header("Location: pelanggan.php");
        exit;
    }

    // Menampilkan kembali data yang diinput
    $pelanggan['nama'] = $nama;
    $pelanggan['email'] = $email;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan | PetCare</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

<div class="app-wrapper">

    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>

                <li class="nav-item">
                    <span class="nav-link">PetCare</span>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        <?= htmlspecialchars($_SESSION['nama']); ?>
                    </span>
                </li>
            </ul>

        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link">
                <span class="brand-text fw-light">PetCare Admin</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column" role="menu">

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="layanan.php" class="nav-link">
                            <i class="nav-icon bi bi-scissors"></i>
                            <p>Data Layanan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="pelanggan.php" class="nav-link active">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Pelanggan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="hewan.php" class="nav-link">
                            <i class="nav-icon bi bi-heart"></i>
                            <p>Data Hewan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="booking.php" class="nav-link">
                            <i class="nav-icon bi bi-calendar-check"></i>
                            <p>Data Booking</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="riwayat.php" class="nav-link">
                            <i class="nav-icon bi bi-clock-history"></i>
                            <p>Riwayat Booking</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>

            </nav>
        </div>
    </aside>

    <!-- Konten -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Edit Pelanggan</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Form Edit Pelanggan</h3>
                    </div>

                    <div class="card-body">

                        <?php if ($pesan != ""): ?>
                            <div class="alert alert-warning">
                                <?= htmlspecialchars($pesan); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label>Nama Pelanggan</label>
                                <input type="text"
                                       name="nama"
                                       class="form-control"
                                       value="<?= htmlspecialchars($pelanggan['nama']); ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="<?= htmlspecialchars($pelanggan['email']); ?>"
                                       required>
                            </div>

                            <button type="submit" name="ubah" class="btn btn-success">
                                <i class="bi bi-save"></i>
                                Simpan Perubahan
                            </button>

                            <a href="pelanggan.php" class="btn btn-secondary">
                                Kembali
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="app-footer">
        <strong>Copyright &copy; 2026 PetCare.</strong>
        All rights reserved.
    </footer>

</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
