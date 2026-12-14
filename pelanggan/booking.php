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
$pesan = "";

// Mengambil data hewan milik pelanggan
$query = $pdo->prepare("SELECT * FROM hewan WHERE id_user = ? ORDER BY nama_hewan ASC");
$query->execute([$id_user]);
$data_hewan = $query->fetchAll(PDO::FETCH_ASSOC);

// Mengambil layanan yang aktif
$query = $pdo->query("SELECT * FROM layanan WHERE status = 'aktif' ORDER BY nama_layanan ASC");
$data_layanan = $query->fetchAll(PDO::FETCH_ASSOC);

// Mengambil layanan dari halaman daftar layanan jika ada
$id_layanan_pilih = $_GET['id_layanan'] ?? '';

// Proses booking
if (isset($_POST['booking'])) {

    $id_hewan = $_POST['id_hewan'];
    $id_layanan = $_POST['id_layanan'];
    $tanggal = $_POST['tanggal_booking'];
    $jam = $_POST['jam_booking'];
    $catatan = $_POST['catatan'];

    // Memastikan hewan benar-benar milik pelanggan
    $cek_hewan = $pdo->prepare("SELECT id_hewan FROM hewan WHERE id_hewan = ? AND id_user = ?");
    $cek_hewan->execute([$id_hewan, $id_user]);

    // Memastikan layanan masih aktif
    $cek_layanan = $pdo->prepare("SELECT id_layanan FROM layanan WHERE id_layanan = ? AND status = 'aktif'");
    $cek_layanan->execute([$id_layanan]);

    if (!$cek_hewan->fetch() || !$cek_layanan->fetch()) {

        $pesan = "Hewan atau layanan yang dipilih tidak valid.";

    } elseif ($tanggal < date('Y-m-d')) {

        $pesan = "Tanggal booking tidak boleh sebelum hari ini.";

    } else {

        // Menyimpan booking
        $query = $pdo->prepare("INSERT INTO booking
            (id_user, id_hewan, id_layanan, tanggal_booking, jam_booking, catatan, status)
            VALUES (?, ?, ?, ?, ?, ?, 'menunggu')");

        $query->execute([
            $id_user,
            $id_hewan,
            $id_layanan,
            $tanggal,
            $jam,
            $catatan
        ]);

        header("Location: riwayat.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Layanan - PetCare</title>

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
                        <a href="booking.php" class="nav-link active">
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
                <h3>Booking Layanan</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Form Booking Grooming</h3>
                    </div>

                    <div class="card-body">

                        <?php if ($pesan != ""): ?>
                            <div class="alert alert-warning">
                                <?= htmlspecialchars($pesan); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (count($data_hewan) == 0): ?>

                            <div class="alert alert-warning">
                                Anda belum memiliki data hewan.
                                Silakan tambahkan hewan terlebih dahulu.
                                <br><br>
                                <a href="hewan.php" class="btn btn-success">
                                    Tambah Data Hewan
                                </a>
                            </div>

                        <?php elseif (count($data_layanan) == 0): ?>

                            <div class="alert alert-info">
                                Belum ada layanan grooming yang tersedia.
                            </div>

                        <?php else: ?>

                            <form method="POST">

                                <div class="mb-3">
                                    <label>Nama Hewan</label>

                                    <select name="id_hewan" class="form-control" required>
                                        <option value="">-- Pilih Hewan --</option>

                                        <?php foreach ($data_hewan as $hewan): ?>
                                            <option value="<?= $hewan['id_hewan']; ?>">
                                                <?= htmlspecialchars($hewan['nama_hewan']); ?>
                                                (<?= htmlspecialchars($hewan['jenis_hewan']); ?>)
                                            </option>
                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label>Pilih Layanan</label>

                                    <select name="id_layanan" class="form-control" required>
                                        <option value="">-- Pilih Layanan --</option>

                                        <?php foreach ($data_layanan as $layanan): ?>

                                            <option value="<?= $layanan['id_layanan']; ?>"
                                                <?= $id_layanan_pilih == $layanan['id_layanan'] ? 'selected' : ''; ?>>

                                                <?= htmlspecialchars($layanan['nama_layanan']); ?>
                                                - Rp <?= number_format($layanan['harga'], 0, ',', '.'); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label>Tanggal Booking</label>

                                    <input type="date"
                                           name="tanggal_booking"
                                           class="form-control"
                                           min="<?= date('Y-m-d'); ?>"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label>Jam Booking</label>

                                    <input type="time"
                                           name="jam_booking"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label>Catatan</label>

                                    <textarea name="catatan"
                                              class="form-control"
                                              rows="3"
                                              placeholder="Tambahkan catatan jika diperlukan"></textarea>
                                </div>

                                <button type="submit" name="booking" class="btn btn-success">
                                    Kirim Booking
                                </button>

                                <a href="dashboard.php" class="btn btn-secondary">
                                    Kembali
                                </a>

                            </form>

                        <?php endif; ?>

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
