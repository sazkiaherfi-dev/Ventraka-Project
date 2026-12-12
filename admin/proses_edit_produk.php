<?php 

// Pastikan hanya menerima request POST dengan ID yang valid
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header("Location: ../Public/HTML/admin.php?status=error&msg=" . urlencode("Akses tidak valid."));
    exit();
}

$id = (int) $_POST['id'];
require('../includes/mysqlconn.php');

$errors = array();

// Validasi Nama Produk
if (empty($_POST['name'])) {
    $errors[] = 'Nama produk wajib diisi.';
} else {
    $name = mysqli_real_escape_string($dbc, trim($_POST['name']));
}

// Validasi Kategori
if (empty($_POST['category'])) {
    $errors[] = 'Kategori produk wajib dipilih.';
} else {
    $category = mysqli_real_escape_string($dbc, trim($_POST['category']));
}

// Validasi Harga
if (empty($_POST['price']) || !is_numeric($_POST['price']) || $_POST['price'] < 0) {
    $errors[] = 'Harga produk tidak valid.';
} else {
    $price = mysqli_real_escape_string($dbc, trim($_POST['price']));
}

// Validasi Stok
if (!isset($_POST['stock']) || $_POST['stock'] === '' || !is_numeric($_POST['stock']) || $_POST['stock'] < 0) {
    $errors[] = 'Jumlah stok tidak valid.';
} else {
    $stock = mysqli_real_escape_string($dbc, trim($_POST['stock']));
}

// Validasi Deskripsi
if (empty($_POST['description'])) {
    $errors[] = 'Deskripsi produk wajib diisi.';
} else {
    $description = mysqli_real_escape_string($dbc, trim($_POST['description']));
}

// Jika ada error validasi, kembalikan ke mode edit beserta pesan errornya
if (!empty($errors)) {
    mysqli_close($dbc);
    $pesan_error = implode(' ', $errors);
    header("Location: ../Public/HTML/admin.php?edit=" . $id . "&status=error&msg=" . urlencode($pesan_error) . "#kelola-produk");
    exit();
}

// Ambil image_path lama dari database
$q_cek = "SELECT image_path FROM products WHERE id=$id LIMIT 1";
$r_cek = @mysqli_query($dbc, $q_cek);
$data_lama = mysqli_fetch_array($r_cek, MYSQLI_ASSOC);
$image_path = $data_lama['image_path'] ?? '';

// Cek jika ada file gambar baru yang diunggah
if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
    $nama_file = time() . "_" . basename($_FILES['image']['name']);
    $tmp_file  = $_FILES['image']['tmp_name'];
    $tujuan    = "../image/" . $nama_file;

    if (move_uploaded_file($tmp_file, $tujuan)) {
        // Hapus file foto lama jika ada
        if (!empty($image_path) && file_exists("../" . $image_path)) {
            unlink("../" . $image_path);
        }
        $image_path = mysqli_real_escape_string($dbc, "image/" . $nama_file);
    } else {
        mysqli_close($dbc);
        header("Location: ../Public/HTML/admin.php?edit=" . $id . "&status=error&msg=" . urlencode("Gagal mengunggah gambar baru.") . "#kelola-produk");
        exit();
    }
}

// Jalankan query UPDATE
$q = "UPDATE products SET name='$name', category='$category', price='$price', stock='$stock', description='$description', image_path='$image_path' WHERE id=$id LIMIT 1";
$r = @mysqli_query($dbc, $q);

if ($r) {
    mysqli_close($dbc);
    // Berhasil -> langsung kembali ke admin.php dengan sinyal sukses & ID produk yang diedit
    header("Location: ../Public/HTML/admin.php?status=updated&updated_id=" . $id . "#kelola-produk");
    exit();
} else {
    $err_db = mysqli_error($dbc);
    mysqli_close($dbc);
    header("Location: ../Public/HTML/admin.php?edit=" . $id . "&status=error&msg=" . urlencode("Gagal memperbarui database: " . $err_db) . "#kelola-produk");
    exit();
}
?>