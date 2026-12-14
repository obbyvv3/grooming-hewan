<?php
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once "../config/koneksi.php";

// Mengambil ID layanan dari URL
if (!isset($_GET['id'])) {
    header("Location: layanan.php");
    exit;
}

$id = $_GET['id'];

// Mengambil data layanan berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM layanan WHERE id_layanan = ?");
$stmt->execute([$id]);

$layanan = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika data tidak ditemukan
if (!$layanan) {
    header("Location: layanan.php");
    exit;
}

// Proses menyimpan perubahan
if (isset($_POST['simpan'])) {

    $nama = $_POST['nama_layanan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $durasi = $_POST['durasi'];
    $status = $_POST['status'];

    $sql = "UPDATE layanan SET
            nama_layanan = ?,
            deskripsi = ?,
            harga = ?,
            durasi = ?,
            status = ?
            WHERE id_layanan = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $nama,
        $deskripsi,
        $harga,
        $durasi,
        $status,
        $id
    ]);

    header("Location: layanan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan | PetCare</title>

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
                <h3>Edit Layanan</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card card-warning card-outline">

                    <div class="card-header">
                        <h3 class="card-title">Form Edit Layanan</h3>
                    </div>

                    <form method="POST">

                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label">Nama Layanan</label>

                                <input type="text"
                                       name="nama_layanan"
                                       class="form-control"
                                       value="<?= htmlspecialchars($layanan['nama_layanan']); ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>

                                <textarea name="deskripsi"
                                          class="form-control"
                                          rows="3"><?= htmlspecialchars($layanan['deskripsi'] ?? ''); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga</label>

                                <input type="number"
                                       name="harga"
                                       class="form-control"
                                       min="0"
                                       step="0.01"
                                       value="<?= htmlspecialchars($layanan['harga']); ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Durasi (Menit)</label>

                                <input type="number"
                                       name="durasi"
                                       class="form-control"
                                       min="1"
                                       value="<?= htmlspecialchars($layanan['durasi']); ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>

                                <select name="status" class="form-select">

                                    <option value="aktif"
                                        <?= $layanan['status'] == 'aktif' ? 'selected' : ''; ?>>
                                        Aktif
                                    </option>

                                    <option value="nonaktif"
                                        <?= $layanan['status'] == 'nonaktif' ? 'selected' : ''; ?>>
                                        Nonaktif
                                    </option>

                                </select>
                            </div>

                        </div>

                        <div class="card-footer">

                            <button type="submit" name="simpan" class="btn btn-warning">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>

                            <a href="layanan.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>

                        </div>

                    </form>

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
