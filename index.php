<?php
session_start();

// Jika sudah login, arahkan sesuai role
if (isset($_SESSION['id_user'])) {

    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    }

    if ($_SESSION['role'] == 'pelanggan') {
        header("Location: pelanggan/dashboard.php");
        exit;
    }
}

// Jika belum login, arahkan ke halaman login
header("Location: login.php");
exit;
?>
