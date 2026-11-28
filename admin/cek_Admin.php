<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo "<script>
            alert('Akses ditolak! Halaman ini khusus Admin.');
            window.location='../Public/login.html';
          </script>";
    exit;
}
?>