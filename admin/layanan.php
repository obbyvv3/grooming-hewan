<?php
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "../config/koneksi.php";

// Menambahkan layanan
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_layanan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $durasi = $_POST['durasi'];
    $status = $_POST['status'];

    $sql = "INSERT INTO layanan
            (nama_layanan, deskripsi, harga, durasi, status)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nama, $deskripsi, $harga, $durasi, $status]);

    header("Location: layanan.php");
    exit;
}

// Menghapus layanan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    try {
        $stmt = $pdo->prepare("DELETE FROM layanan WHERE id_layanan = ?");
        $stmt->execute([$id]);

        header("Location: layanan.php");
        exit;
    } catch (PDOException $e) {
        $pesan = "Layanan tidak bisa dihapus karena sudah digunakan dalam booking.";
    }
}

// Mengambil data layanan
$stmt = $pdo->query("SELECT * FROM layanan ORDER BY id_layanan DESC");
$data_layanan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan | PetCare</title>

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
                        <a href="layanan.php" class="nav-link active">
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
                <h3>Data Layanan</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if (isset($pesan)) { ?>
                    <div class="alert alert-warning">
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php } ?>

                <!-- Form Tambah Layanan -->
                <div class="card card-success card-outline mb-4">

                    <div class="card-header">
                        <h3 class="card-title">Tambah Layanan</h3>
                    </div>

                    <form method="POST">
                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label">Nama Layanan</label>
                                <input type="text" name="nama_layanan"
                                       class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi"
                                          class="form-control" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input type="number" name="harga"
                                       class="form-control" min="0" step="0.01" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Durasi (Menit)</label>
                                <input type="number" name="durasi"
                                       class="form-control" min="1" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>

                        </div>

                        <div class="card-footer">
                            <button type="submit" name="tambah" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Tambah Layanan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tabel Layanan -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Daftar Layanan</h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Layanan</th>
                                    <th>Deskripsi</th>
                                    <th>Harga</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $no = 1; ?>

                                <?php foreach ($data_layanan as $layanan) { ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($layanan['nama_layanan']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($layanan['deskripsi'] ?? ''); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($layanan['harga'], 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($layanan['durasi']); ?> Menit
                                        </td>

                                        <td>
                                            <?php if ($layanan['status'] == 'aktif') { ?>
                                                <span class="badge text-bg-success">Aktif</span>
                                            <?php } else { ?>
                                                <span class="badge text-bg-danger">Nonaktif</span>
                                            <?php } ?>
                                        </td>

                                        <td>
                                            <a href="edit_layanan.php?id=<?= $layanan['id_layanan']; ?>"
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>

                                            <a href="layanan.php?hapus=<?= $layanan['id_layanan']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Yakin ingin menghapus layanan ini?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>

                                <?php if (count($data_layanan) == 0) { ?>
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Belum ada data layanan.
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

    <footer class="app-footer">
        <strong>Copyright &copy; 2026 PetCare.</strong>
        All rights reserved.
    </footer>

</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
