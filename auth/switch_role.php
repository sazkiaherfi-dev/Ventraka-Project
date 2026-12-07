<?php
session_start();

// Ambil tujuan dari URL (?to=admin atau ?to=customer)
$tujuan = $_GET['to'] ?? 'customer';

if ($tujuan === 'admin') {
    $_SESSION['role'] = 'admin';
    // Kalau belum login sama sekali, isi session sementara agar tidak ditendang cek_Admin.php
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['user_id'] = 1;
        $_SESSION['name'] = 'Demo Admin';
    }
    header("Location: ../Public/HTML/admin.php");
} else {
    $_SESSION['role'] = 'customer';
    header("Location: ../Public/HTML/index.php");
}
exit;
?>