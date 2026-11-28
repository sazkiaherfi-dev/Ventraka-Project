<?php
include 'cek_Admin.php';
include '../koneksi.php';

if (isset($_POST['tambah_promo'])) {
    $code           = strtoupper(trim($_POST['code']));
    $discount_type  = $_POST['discount_type']; // 'percentage' atau 'fixed'
    $discount_value = $_POST['discount_value'];
    $min_purchase   = !empty($_POST['min_purchase']) ? (int) $_POST['min_purchase'] : 0;
    $max_discount   = !empty($_POST['max_discount']) ? (int) $_POST['max_discount'] : null;
    $usage_limit    = !empty($_POST['usage_limit']) ? (int) $_POST['usage_limit'] : null;
    $starts_at      = $_POST['starts_at'];
    $ends_at        = $_POST['ends_at'];

    // Cek apakah kode promo sudah ada
    $cek = $conn->prepare("SELECT id FROM promotions WHERE code = ?");
    $cek->bind_param("s", $code);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        echo "<script>
                alert('Kode promo sudah terdaftar!');
                window.location='kelola_promo.php';
              </script>";
        exit;
    }
    $cek->close();

    $sql  = "INSERT INTO promotions (code, discount_type, discount_value, min_purchase, max_discount, usage_limit, starts_at, ends_at, is_active) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdiiiss", $code, $discount_type, $discount_value, $min_purchase, $max_discount, $usage_limit, $starts_at, $ends_at);

    if ($stmt->execute()) {
        echo "<script>
                alert('Kode promo berhasil ditambahkan!');
                window.location='kelola_promo.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambah kode promo!');
                window.location='kelola_promo.php';
              </script>";
    }
    $stmt->close();
}
?>