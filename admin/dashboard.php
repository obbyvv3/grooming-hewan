<?php
session_start();

// Cek login admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Mencegah halaman terbuka dari cache setelah logout
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

require_once "../config/koneksi.php";

// Menghitung jumlah data
$total_pelanggan = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'pelanggan'"
)->fetchColumn();

$total_layanan = $pdo->query(
    "SELECT COUNT(*) FROM layanan"
)->fetchColumn();

$total_hewan = $pdo->query(
    "SELECT COUNT(*) FROM hewan"
)->fetchColumn();

$total_booking = $pdo->query(
    "SELECT COUNT(*) FROM booking"
)->fetchColumn();

$total_menunggu = $pdo->query(
    "SELECT COUNT(*) FROM booking WHERE status = 'menunggu'"
)->fetchColumn();
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin | PetCare</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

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

                <li class="nav-item dropdown user-menu">

                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        <span class="d-none d-md-inline">
                            <?= htmlspecialchars($_SESSION['nama']); ?>
                        </span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                        <li class="user-header text-bg-primary">
                            <i class="bi bi-person-circle fs-1"></i>
                            <p>
                                <?= htmlspecialchars($_SESSION['nama']); ?>
                                <small>Administrator PetCare</small>
                            </p>
                        </li>

                        <li class="user-footer">
                            <a href="../logout.php" class="btn btn-outline-danger float-end">
                                Logout
                            </a>
                        </li>

                    </ul>

                </li>

            </ul>

        </div>

    </nav>
    <!-- End Navbar -->


    <!-- Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link">
                <span class="brand-text fw-light">
                    <b> 🐾 Pet</b>Care Admin
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link active">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="layanan.php" class="nav-link">
                            <i class="nav-icon bi bi-scissors"></i>
                            <p>Data Layanan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="pelanggan.php" class="nav-link">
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

                    <li class="nav-header">AKUN</li>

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
    <!-- End Sidebar -->


    <!-- Main Content -->
    <main class="app-main">

        <!-- Judul Halaman -->
        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">
                        <h3 class="mb-0">Dashboard</h3>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item active">
                                Dashboard
                            </li>
                        </ol>
                    </div>

                </div>

            </div>

        </div>


        <!-- Isi Dashboard -->
        <div class="app-content">

            <div class="container-fluid">

                <div class="row">

                    <!-- Pelanggan -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-primary">

                            <div class="inner">
                                <h3><?= $total_pelanggan; ?></h3>
                                <p>Total Pelanggan</p>
                            </div>

                            <i class="small-box-icon bi bi-people"></i>

                            <a href="pelanggan.php" class="small-box-footer link-light">
                                Lihat Data
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>


                    <!-- Layanan -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-success">

                            <div class="inner">
                                <h3><?= $total_layanan; ?></h3>
                                <p>Total Layanan</p>
                            </div>

                            <i class="small-box-icon bi bi-scissors"></i>

                            <a href="layanan.php" class="small-box-footer link-light">
                                Lihat Data
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>


                    <!-- Hewan -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-warning">

                            <div class="inner">
                                <h3><?= $total_hewan; ?></h3>
                                <p>Total Hewan</p>
                            </div>

                            <i class="small-box-icon bi bi-heart"></i>

                            <a href="hewan.php" class="small-box-footer link-dark">
                                Lihat Data
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>


                    <!-- Booking -->
                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-danger">

                            <div class="inner">
                                <h3><?= $total_booking; ?></h3>
                                <p>Total Booking</p>
                            </div>

                            <i class="small-box-icon bi bi-calendar-check"></i>

                            <a href="booking.php" class="small-box-footer link-light">
                                Lihat Data
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>

                        </div>

                    </div>

                </div>


                <!-- Informasi Booking -->
                <div class="row">

                    <div class="col-md-6">

                        <div class="card">

                            <div class="card-header">
                                <h3 class="card-title">
                                    Informasi Booking
                                </h3>
                            </div>

                            <div class="card-body">

                                <h4>
                                    <?= $total_menunggu; ?>
                                </h4>

                                <p>
                                    Booking yang masih menunggu persetujuan.
                                </p>

                                <a href="booking.php" class="btn btn-primary">
                                    Periksa Booking
                                </a>

                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="card">

                            <div class="card-header">
                                <h3 class="card-title">
                                    Selamat Datang
                                </h3>
                            </div>

                            <div class="card-body">

                                <h5>
                                    Halo, <?= htmlspecialchars($_SESSION['nama']); ?>!
                                </h5>

                                <p>
                                    Selamat datang di halaman administrator
                                    Sistem Manajemen Layanan Grooming Hewan
                                    Peliharaan PetCare.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>
    <!-- End Main Content -->


    <!-- Footer -->
    <footer class="app-footer">

        <strong>
            Copyright &copy; 2026 PetCare.
        </strong>

        All rights reserved.

    </footer>

</div>


<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
