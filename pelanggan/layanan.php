<?php
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: ../login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "../config/koneksi.php";

// Mengambil layanan yang masih aktif
$query = $pdo->query("SELECT * FROM layanan WHERE status = 'aktif' ORDER BY id_layanan DESC");
$data_layanan = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Layanan - PetCare</title>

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
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i>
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
                <span class="brand-text fw-light">PetCare Pelanggan</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="menu">

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="layanan.php" class="nav-link active">
                            <i class="nav-icon bi bi-scissors"></i>
                            <p>Daftar Layanan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="hewan.php" class="nav-link">
                            <i class="nav-icon bi bi-heart"></i>
                            <p>Data Hewan Saya</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="booking.php" class="nav-link">
                            <i class="nav-icon bi bi-calendar-check"></i>
                            <p>Booking Layanan</p>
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

    <!-- Content -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Daftar Layanan</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Selamat Datang di Layanan PetCare</h5>
                        <p class="mb-0">
                            Silakan pilih layanan grooming yang sesuai untuk hewan peliharaan Anda.
                        </p>
                    </div>
                </div>

                <div class="row">

                    <?php if (count($data_layanan) > 0): ?>

                        <?php foreach ($data_layanan as $layanan): ?>

                            <div class="col-md-4 mb-3">
                                <div class="card h-100">

                                    <div class="card-body">

                                        <h5 class="text-center">
                                            <?= htmlspecialchars($layanan['nama_layanan']); ?>
                                        </h5>

                                        <p class="text-center text-muted">
                                            <?= htmlspecialchars($layanan['deskripsi'] ?? 'Tidak ada deskripsi'); ?>
                                        </p>

                                        <hr>

                                        <p>
                                            <i class="bi bi-cash text-success"></i>
                                            Harga:
                                            <strong>
                                                Rp <?= number_format($layanan['harga'], 0, ',', '.'); ?>
                                            </strong>
                                        </p>

                                        <p>
                                            <i class="bi bi-clock text-success"></i>
                                            Durasi:
                                            <strong>
                                                <?= htmlspecialchars($layanan['durasi']); ?> menit
                                            </strong>
                                        </p>

                                        <div class="d-grid">
                                            <a href="booking.php?id_layanan=<?= $layanan['id_layanan']; ?>"
                                               class="btn btn-success">
                                                <i class="bi bi-calendar-check"></i>
                                                Booking Sekarang
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="col-12">
                            <div class="alert alert-info">
                                Belum ada layanan grooming yang tersedia.
                            </div>
                        </div>

                    <?php endif; ?>

                </div>

            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="app-footer">
        <strong>Copyright © 2026 PetCare.</strong>
        All rights reserved.
    </footer>

</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
