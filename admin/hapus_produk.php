<?php
session_start();
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus file gambar di folder image dulu
    $cek = $conn->prepare("SELECT image_path FROM products WHERE id = ?");
    $cek->bind_param("i", $id);
    $cek->execute();
    $data = $cek->get_result()->fetch_assoc();
    $cek->close();

    if ($data['image_path'] != "" && file_exists("../" . $data['image_path'])) {
        unlink("../" . $data['image_path']);
    }

    // Hapus data dari tabel products
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Produk berhasil dihapus!');
                window.location='kelola_produk.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus produk!');
                window.location='kelola_produk.php';
              </script>";
    }
    $stmt->close();
}
?>