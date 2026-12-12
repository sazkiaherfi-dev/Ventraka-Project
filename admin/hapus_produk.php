<?php # hapus_produk.php - Pemroses Hapus Langsung & Redirect ke Dashboard Admin

// 1. Validasi parameter ID dari URL (?id=...)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../Public/HTML/admin.php?status=error&msg=" . urlencode("Halaman ini diakses dengan cara yang salah.") . "#kelola-produk");
    exit();
}

$id = (int) $_GET['id'];
require('../includes/mysqlconn.php');

// 2. Ambil path gambar dulu sebelum baris data dihapus
$q_cek = "SELECT image_path FROM products WHERE id=$id LIMIT 1";
$r_cek = @mysqli_query($dbc, $q_cek);

if ($r_cek && mysqli_num_rows($r_cek) == 1) {
    $row = mysqli_fetch_array($r_cek, MYSQLI_ASSOC);
    $image_path = $row['image_path'] ?? '';

    // 3. Hapus data produk dari database
    $q_del = "DELETE FROM products WHERE id=$id LIMIT 1";
    $r_del = @mysqli_query($dbc, $q_del);

    if (mysqli_affected_rows($dbc) == 1) {
        // 4. Hapus file gambar fisik dari folder server agar tidak menumpuk
        if (!empty($image_path) && file_exists("../" . $image_path)) {
            unlink("../" . $image_path);
        }

        mysqli_close($dbc);
        // Langsung kembali ke dashboard admin dengan notifikasi sukses
        header("Location: ../Public/HTML/admin.php?status=deleted#kelola-produk");
        exit();
    } else {
        $err_db = mysqli_error($dbc);
        mysqli_close($dbc);
        header("Location: ../Public/HTML/admin.php?status=error&msg=" . urlencode("Produk gagal dihapus: " . $err_db) . "#kelola-produk");
        exit();
    }
} else {
    mysqli_close($dbc);
    header("Location: ../Public/HTML/admin.php?status=error&msg=" . urlencode("Produk tidak ditemukan.") . "#kelola-produk");
    exit();
}
?>