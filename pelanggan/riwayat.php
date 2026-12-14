<?php
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: ../login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "../config/koneksi.php";

$id_user = $_SESSION['id_user'];

// Mengambil riwayat booking milik pelanggan
$query = $pdo->prepare("
    SELECT
        booking.*,
        hewan.nama_hewan,
        hewan.jenis_hewan,
        layanan.nama_layanan,
        layanan.harga
    FROM booking
    JOIN hewan ON booking.id_hewan = hewan.id_hewan
    JOIN layanan ON booking.id_layanan = layanan.id_layanan
    WHERE booking.id_user = ?
    ORDER BY booking.id_booking DESC
");

$query->execute([$id_user]);
$data_booking = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - PetCare</title>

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
                        <a href="riwayat.php" class="nav-link active">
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
                <h3>Riwayat Booking</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Daftar Riwayat Booking Saya</h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Hewan</th>
                                    <th>Layanan</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Harga</th>
                                    <th>Catatan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (count($data_booking) > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($data_booking as $booking): ?>

                                        <tr>

                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= htmlspecialchars($booking['nama_hewan']); ?>
                                                <br>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($booking['jenis_hewan']); ?>
                                                </small>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($booking['nama_layanan']); ?>
                                            </td>

                                            <td>
                                                <?= date('d-m-Y', strtotime($booking['tanggal_booking'])); ?>
                                            </td>

                                            <td>
                                                <?= date('H:i', strtotime($booking['jam_booking'])); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format($booking['harga'], 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($booking['catatan'] ?? '-'); ?>
                                            </td>

                                            <td>

                                                <?php if ($booking['status'] == 'menunggu'): ?>
                                                    <span class="badge text-bg-warning">Menunggu</span>

                                                <?php elseif ($booking['status'] == 'disetujui'): ?>
                                                    <span class="badge text-bg-success">Disetujui</span>

                                                <?php elseif ($booking['status'] == 'ditolak'): ?>
                                                    <span class="badge text-bg-danger">Ditolak</span>

                                                <?php elseif ($booking['status'] == 'selesai'): ?>
                                                    <span class="badge text-bg-primary">Selesai</span>

                                                <?php elseif ($booking['status'] == 'dibatalkan'): ?>
                                                    <span class="badge text-bg-secondary">Dibatalkan</span>

                                                <?php endif; ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="8" class="text-center">
                                            Anda belum memiliki riwayat booking.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>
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
