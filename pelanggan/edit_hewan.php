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

// Mengambil ID hewan dari URL
$id_hewan = $_GET['id'] ?? 0;

// Mengambil data hewan milik pelanggan yang sedang login
$query = $pdo->prepare("SELECT * FROM hewan WHERE id_hewan = ? AND id_user = ?");
$query->execute([$id_hewan, $id_user]);

$hewan = $query->fetch(PDO::FETCH_ASSOC);

// Jika data tidak ditemukan
if (!$hewan) {
    header("Location: hewan.php");
    exit;
}

// Menyimpan perubahan data
if (isset($_POST['ubah'])) {

    $nama_hewan = $_POST['nama_hewan'];
    $jenis_hewan = $_POST['jenis_hewan'];
    $ras = $_POST['ras'];
    $umur = $_POST['umur'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $query = $pdo->prepare("UPDATE hewan SET
        nama_hewan = ?,
        jenis_hewan = ?,
        ras = ?,
        umur = ?,
        jenis_kelamin = ?
        WHERE id_hewan = ? AND id_user = ?");

    $query->execute([
        $nama_hewan,
        $jenis_hewan,
        $ras,
        $umur,
        $jenis_kelamin,
        $id_hewan,
        $id_user
    ]);

    header("Location: hewan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Hewan - PetCare</title>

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
                        <a href="hewan.php" class="nav-link active">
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
                <h3>Edit Data Hewan</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Form Edit Hewan</h3>
                    </div>

                    <div class="card-body">

                        <form method="POST">

                            <div class="mb-3">
                                <label>Nama Hewan</label>
                                <input type="text" name="nama_hewan"
                                       class="form-control"
                                       value="<?= htmlspecialchars($hewan['nama_hewan']); ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label>Jenis Hewan</label>
                                <select name="jenis_hewan" class="form-control" required>
                                    <option value="Kucing" <?= $hewan['jenis_hewan'] == 'Kucing' ? 'selected' : ''; ?>>Kucing</option>
                                    <option value="Anjing" <?= $hewan['jenis_hewan'] == 'Anjing' ? 'selected' : ''; ?>>Anjing</option>
                                    <option value="Lainnya" <?= $hewan['jenis_hewan'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Ras</label>
                                <input type="text" name="ras"
                                       class="form-control"
                                       value="<?= htmlspecialchars($hewan['ras'] ?? ''); ?>">
                            </div>

                            <div class="mb-3">
                                <label>Umur (Tahun)</label>
                                <input type="number" name="umur"
                                       class="form-control"
                                       min="0"
                                       value="<?= htmlspecialchars($hewan['umur'] ?? ''); ?>">
                            </div>

                            <div class="mb-3">
                                <label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="jantan" <?= $hewan['jenis_kelamin'] == 'jantan' ? 'selected' : ''; ?>>Jantan</option>
                                    <option value="betina" <?= $hewan['jenis_kelamin'] == 'betina' ? 'selected' : ''; ?>>Betina</option>
                                </select>
                            </div>

                            <button type="submit" name="ubah" class="btn btn-success">
                                Simpan Perubahan
                            </button>

                            <a href="hewan.php" class="btn btn-secondary">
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
        <strong>Copyright © 2026 PetCare.</strong>
        All rights reserved.
    </footer>

</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
