<?php
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "../config/koneksi.php";

// Mengambil data riwayat booking
$sql = "SELECT
            booking.*,
            users.nama AS nama_pelanggan,
            hewan.nama_hewan,
            hewan.jenis_hewan,
            layanan.nama_layanan,
            layanan.harga
        FROM booking
        JOIN users ON booking.id_user = users.id_user
        JOIN hewan ON booking.id_hewan = hewan.id_hewan
        JOIN layanan ON booking.id_layanan = layanan.id_layanan
        WHERE booking.status IN ('disetujui', 'ditolak', 'selesai', 'dibatalkan')
        ORDER BY booking.id_booking DESC";

$stmt = $pdo->query($sql);
$data_riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking | PetCare</title>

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

    <!-- Konten -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Riwayat Booking</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- Tabel Riwayat -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Daftar Riwayat Booking</h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pelanggan</th>
                                    <th>Nama Hewan</th>
                                    <th>Jenis Hewan</th>
                                    <th>Layanan</th>
                                    <th>Harga</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php $no = 1; ?>

                                <?php foreach ($data_riwayat as $riwayat) { ?>

                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($riwayat['nama_pelanggan']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($riwayat['nama_hewan']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($riwayat['jenis_hewan']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($riwayat['nama_layanan']); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($riwayat['harga'], 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($riwayat['tanggal_booking']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars(substr($riwayat['jam_booking'], 0, 5)); ?>
                                        </td>

                                        <td>

                                            <?php if ($riwayat['status'] == 'disetujui') { ?>

                                                <span class="badge text-bg-success">
                                                    Disetujui
                                                </span>

                                            <?php } elseif ($riwayat['status'] == 'ditolak') { ?>

                                                <span class="badge text-bg-danger">
                                                    Ditolak
                                                </span>

                                            <?php } elseif ($riwayat['status'] == 'selesai') { ?>

                                                <span class="badge text-bg-primary">
                                                    Selesai
                                                </span>

                                            <?php } else { ?>

                                                <span class="badge text-bg-secondary">
                                                    Dibatalkan
                                                </span>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                <?php } ?>

                                <?php if (count($data_riwayat) == 0) { ?>

                                    <tr>
                                        <td colspan="9" class="text-center">
                                            Belum ada riwayat booking.
                                        </td>
                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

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
