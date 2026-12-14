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

// Menambahkan data hewan
if (isset($_POST['tambah'])) {

    $nama_hewan = $_POST['nama_hewan'];
    $jenis_hewan = $_POST['jenis_hewan'];
    $ras = $_POST['ras'];
    $umur = $_POST['umur'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $query = $pdo->prepare("INSERT INTO hewan
        (id_user, nama_hewan, jenis_hewan, ras, umur, jenis_kelamin)
        VALUES (?, ?, ?, ?, ?, ?)");

    $query->execute([
        $id_user,
        $nama_hewan,
        $jenis_hewan,
        $ras,
        $umur,
        $jenis_kelamin
    ]);

    header("Location: hewan.php");
    exit;
}

// Menghapus data hewan milik pelanggan yang login
if (isset($_GET['hapus'])) {

    $id_hewan = $_GET['hapus'];

    $query = $pdo->prepare("DELETE FROM hewan WHERE id_hewan = ? AND id_user = ?");

    try {
        $query->execute([$id_hewan, $id_user]);
        header("Location: hewan.php");
        exit;
    } catch (PDOException $e) {
        $pesan = "Data hewan tidak dapat dihapus karena sudah digunakan dalam booking.";
    }
}

// Mengambil data hewan milik pelanggan
$query = $pdo->prepare("SELECT * FROM hewan WHERE id_user = ? ORDER BY id_hewan DESC");
$query->execute([$id_user]);
$data_hewan = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hewan - PetCare</title>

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
                <h3>Data Hewan Saya</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if (isset($pesan)): ?>
                    <div class="alert alert-warning">
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php endif; ?>

                <!-- Form Tambah Hewan -->
                <div class="card mb-4">

                    <div class="card-header">
                        <h3 class="card-title">Tambah Data Hewan</h3>
                    </div>

                    <div class="card-body">

                        <form method="POST">

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label>Nama Hewan</label>
                                    <input type="text" name="nama_hewan" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Jenis Hewan</label>
                                    <select name="jenis_hewan" class="form-control" required>
                                        <option value="">-- Pilih Jenis --</option>
                                        <option value="Kucing">Kucing</option>
                                        <option value="Anjing">Anjing</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Ras</label>
                                    <input type="text" name="ras" class="form-control">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Umur (Tahun)</label>
                                    <input type="number" name="umur" class="form-control" min="0">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-control" required>
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="jantan">Jantan</option>
                                        <option value="betina">Betina</option>
                                    </select>
                                </div>

                            </div>

                            <button type="submit" name="tambah" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Tambah Hewan
                            </button>

                        </form>

                    </div>
                </div>

                <!-- Tabel Data Hewan -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Daftar Hewan Saya</h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Hewan</th>
                                    <th>Jenis</th>
                                    <th>Ras</th>
                                    <th>Umur</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (count($data_hewan) > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($data_hewan as $hewan): ?>

                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td><?= htmlspecialchars($hewan['nama_hewan']); ?></td>

                                            <td><?= htmlspecialchars($hewan['jenis_hewan']); ?></td>

                                            <td><?= htmlspecialchars($hewan['ras'] ?? '-'); ?></td>

                                            <td><?= htmlspecialchars($hewan['umur'] ?? '-'); ?> Tahun</td>

                                            <td><?= htmlspecialchars(ucfirst($hewan['jenis_kelamin'])); ?></td>

                                            <td>
                                                <a href="edit_hewan.php?id=<?= $hewan['id_hewan']; ?>"
                                                   class="btn btn-warning btn-sm">
                                                    Edit
                                                </a>

                                                <a href="hewan.php?hapus=<?= $hewan['id_hewan']; ?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Yakin ingin menghapus data hewan ini?')">
                                                    Hapus
                                                </a>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Belum ada data hewan.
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
