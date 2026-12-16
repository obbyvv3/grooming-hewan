<?php
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "../config/koneksi.php";

$pesan = "";

// Proses mengubah status pelanggan
if (isset($_POST['ubah_status'])) {

    $id_user = $_POST['id_user'];
    $status = $_POST['status'];

    if (in_array($status, ['aktif', 'nonaktif'])) {

        $query = $pdo->prepare("
            UPDATE users
            SET status = ?
            WHERE id_user = ?
            AND role = 'pelanggan'
        ");

        $query->execute([$status, $id_user]);
    }

    header("Location: pelanggan.php");
    exit;
}

// Mengambil data pelanggan
$sql = "SELECT
            users.id_user,
            users.nama,
            users.email,
            users.status,

            (SELECT COUNT(*) FROM hewan
             WHERE hewan.id_user = users.id_user) AS jumlah_hewan,

            (SELECT COUNT(*) FROM booking
             WHERE booking.id_user = users.id_user) AS jumlah_booking

        FROM users
        WHERE users.role = 'pelanggan'
        ORDER BY users.id_user DESC";

$stmt = $pdo->query($sql);
$data_pelanggan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan | PetCare</title>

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
                        <a href="pelanggan.php" class="nav-link active">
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
                <h3>Data Pelanggan</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- Tabel Pelanggan -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Daftar Pelanggan</h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Email</th>
                                    <th>Jumlah Hewan</th>
                                    <th>Jumlah Booking</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php $no = 1; ?>

                                <?php foreach ($data_pelanggan as $pelanggan): ?>

                                    <tr>

                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($pelanggan['nama']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($pelanggan['email']); ?>
                                        </td>

                                        <td>
                                            <?= $pelanggan['jumlah_hewan']; ?> Hewan
                                        </td>

                                        <td>
                                            <?= $pelanggan['jumlah_booking']; ?> Booking
                                        </td>

                                        <td>
                                            <?php if ($pelanggan['status'] == 'aktif'): ?>
                                                <span class="badge text-bg-success">
                                                    Aktif
                                                </span>
                                            <?php else: ?>
                                                <span class="badge text-bg-danger">
                                                    Nonaktif
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td>

                                            <a href="edit_pelanggan.php?id=<?= $pelanggan['id_user']; ?>"
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                                Edit
                                            </a>

                                            <?php if ($pelanggan['status'] == 'aktif'): ?>

                                                <form method="POST" class="d-inline">

                                                    <input type="hidden"
                                                           name="id_user"
                                                           value="<?= $pelanggan['id_user']; ?>">

                                                    <input type="hidden"
                                                           name="status"
                                                           value="nonaktif">

                                                    <button type="submit"
                                                            name="ubah_status"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Yakin ingin menonaktifkan pelanggan ini?')">

                                                        <i class="bi bi-person-x"></i>
                                                        Nonaktifkan

                                                    </button>

                                                </form>

                                            <?php else: ?>

                                                <form method="POST" class="d-inline">

                                                    <input type="hidden"
                                                           name="id_user"
                                                           value="<?= $pelanggan['id_user']; ?>">

                                                    <input type="hidden"
                                                           name="status"
                                                           value="aktif">

                                                    <button type="submit"
                                                            name="ubah_status"
                                                            class="btn btn-success btn-sm"
                                                            onclick="return confirm('Yakin ingin mengaktifkan pelanggan ini?')">

                                                        <i class="bi bi-person-check"></i>
                                                        Aktifkan

                                                    </button>

                                                </form>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                                <?php if (count($data_pelanggan) == 0): ?>

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Belum ada data pelanggan.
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
        <strong>Copyright &copy; 2026 PetCare.</strong>
        All rights reserved.
    </footer>

</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
