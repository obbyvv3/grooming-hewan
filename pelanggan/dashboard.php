<?php
session_start();

// Memeriksa login pelanggan
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: ../login.php");
    exit;
}

// Mencegah halaman dibuka kembali setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "../config/koneksi.php";

// Mengambil ID pelanggan yang sedang login
$id_user = $_SESSION['id_user'];

// Menghitung jumlah hewan milik pelanggan
$stmt = $pdo->prepare("SELECT COUNT(*) FROM hewan WHERE id_user = ?");
$stmt->execute([$id_user]);
$jumlah_hewan = $stmt->fetchColumn();

// Menghitung jumlah layanan aktif
$stmt = $pdo->query("SELECT COUNT(*) FROM layanan WHERE status = 'aktif'");
$jumlah_layanan = $stmt->fetchColumn();

// Menghitung seluruh booking pelanggan
$stmt = $pdo->prepare("SELECT COUNT(*) FROM booking WHERE id_user = ?");
$stmt->execute([$id_user]);
$jumlah_booking = $stmt->fetchColumn();

// Menghitung booking yang masih menunggu
$stmt = $pdo->prepare("SELECT COUNT(*) FROM booking WHERE id_user = ? AND status = 'menunggu'");
$stmt->execute([$id_user]);
$booking_menunggu = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan | PetCare</title>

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
                <span class="brand-text fw-light">PetCare Pelanggan</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column" role="menu">

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link active">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="layanan.php" class="nav-link">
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

    <!-- Konten -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Dashboard Pelanggan</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- Sambutan -->
                <div class="card card-success card-outline mb-4">

                    <div class="card-body">
                        <h4>
                            Selamat Datang,
                            <?= htmlspecialchars($_SESSION['nama']); ?>!
                        </h4>

                        <p class="mb-0">
                            Selamat datang di PetCare. 
                            Nikmati layanan grooming terbaik untuk hewan peliharaan kesayanganmu.
                        </p>
                    </div>

                </div>

                <!-- Informasi Dashboard -->
                <div class="row">

                    <!-- Jumlah Hewan -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-primary">

                            <div class="inner">
                                <h3><?= $jumlah_hewan; ?></h3>
                                <p>Hewan Saya</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-heart"></i>
                            </div>

                            <a href="hewan.php" class="small-box-footer link-light">
                                Lihat Data Hewan
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>

                    <!-- Jumlah Layanan -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-success">

                            <div class="inner">
                                <h3><?= $jumlah_layanan; ?></h3>
                                <p>Layanan Aktif</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-scissors"></i>
                            </div>

                            <a href="layanan.php" class="small-box-footer link-light">
                                Lihat Layanan
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>

                    <!-- Jumlah Booking -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-warning">

                            <div class="inner">
                                <h3><?= $jumlah_booking; ?></h3>
                                <p>Total Booking</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>

                            <a href="riwayat.php" class="small-box-footer link-dark">
                                Lihat Riwayat
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>

                    <!-- Booking Menunggu -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-danger">

                            <div class="inner">
                                <h3><?= $booking_menunggu; ?></h3>
                                <p>Booking Menunggu</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-hourglass-split"></i>
                            </div>

                            <a href="riwayat.php" class="small-box-footer link-light">
                                Lihat Status
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>

                </div>

                <!-- Menu Pelanggan -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Menu Pelanggan</h3>
                    </div>

                    <div class="card-body">

                        <p>
                            Silakan pilih menu di bawah ini untuk menggunakan layanan PetCare.
                        </p>

                        <div class="row">

                            <div class="col-md-3 mb-3">
                                <a href="layanan.php" class="btn btn-success w-100">
                                    <i class="bi bi-scissors"></i>
                                    Daftar Layanan
                                </a>
                            </div>

                            <div class="col-md-3 mb-3">
                                <a href="hewan.php" class="btn btn-primary w-100">
                                    <i class="bi bi-heart"></i>
                                    Data Hewan Saya
                                </a>
                            </div>

                            <div class="col-md-3 mb-3">
                                <a href="booking.php" class="btn btn-warning w-100">
                                    <i class="bi bi-calendar-plus"></i>
                                    Booking Layanan
                                </a>
                            </div>

                            <div class="col-md-3 mb-3">
                                <a href="riwayat.php" class="btn btn-secondary w-100">
                                    <i class="bi bi-clock-history"></i>
                                    Riwayat Booking
                                </a>
                            </div>

                        </div>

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
