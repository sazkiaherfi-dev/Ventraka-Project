<?php
session_start();
require_once '../koneksi.php';

// Tangkap kode promo baik dari URL (?klaim=...) maupun dari form POST
$kode_promo = '';
if (isset($_GET['klaim'])) {
    $kode_promo = strtoupper(trim($_GET['klaim']));
} elseif (isset($_POST['kode_promo'])) {
    $kode_promo = strtoupper(trim($_POST['kode_promo']));
}

if ($kode_promo === '') {
    echo "<script>
            alert('Kode promo tidak boleh kosong!');
            window.location='../Public/HTML/index.php';
          </script>";
    exit;
}

// Cek kode promo di tabel promotions (sesuaikan nama kolom jika berbeda, misal code / kode_promo)
$stmt = $conn->prepare("SELECT * FROM promotions WHERE code = ? LIMIT 1");
$stmt->bind_param("s", $kode_promo);
$stmt->execute();
$result = $stmt->get_result();

if ($promo = $result->fetch_assoc()) {
    // Simpan promo aktif ke session agar otomatis terpakai saat checkout
    $_SESSION['promo_code']     = $promo['code'];
    $_SESSION['promo_discount'] = $promo['discount_percent'] ?? ($promo['discount'] ?? 0);

    echo "<script>
            alert('Promo " . htmlspecialchars($promo['code']) . " berhasil diklaim!');
            window.location='../Public/HTML/index.php';
          </script>";
} else {
    echo "<script>
            alert('Kode promo tidak ditemukan atau sudah tidak berlaku!');
            window.location='../Public/HTML/index.php';
          </script>";
}

$stmt->close();
?>