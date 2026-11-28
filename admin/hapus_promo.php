<?php
include 'cek_Admin.php';
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conn->prepare("UPDATE promotions SET is_active = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Kode promo berhasil dinonaktifkan!');
                window.location='kelola_promo.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menonaktifkan promo!');
                window.location='kelola_promo.php';
              </script>";
    }
    $stmt->close();
}
?>