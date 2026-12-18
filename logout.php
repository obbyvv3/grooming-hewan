<?php
session_start();

// Menghapus semua data session
$_SESSION = array();

// Menghapus session
session_destroy();

// Mencegah halaman login tersimpan di cache browser
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// Kembali ke halaman login
header("Location: ../grooming_hewan/index.php");
exit;
?>
