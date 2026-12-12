<?php # auth/register.php - Pemroses Registrasi Akun Ventraka

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../Public/HTML/register.php");
    exit();
}

require('../includes/mysqlconn.php');

$errors = array();

// 1. Validasi Nama Lengkap (sesuai name="name" di form)
if (empty($_POST['name'])) {
    $errors[] = 'Anda lupa memasukkan nama lengkap.';
} else {
    $nama = mysqli_real_escape_string($dbc, trim($_POST['name']));
}

// 2. Validasi Email (sesuai name="email" di form)
if (empty($_POST['email'])) {
    $errors[] = 'Anda lupa memasukkan alamat email.';
} else {
    $e = mysqli_real_escape_string($dbc, trim($_POST['email']));
}

// 3. Validasi No. HP (sesuai name="phone" di form)
if (empty($_POST['phone'])) {
    $errors[] = 'Anda lupa memasukkan nomor HP.';
} else {
    $phone = mysqli_real_escape_string($dbc, trim($_POST['phone']));
}

// 4. Validasi Alamat (sesuai name="address" di form)
if (empty($_POST['address'])) {
    $errors[] = 'Anda lupa memasukkan alamat lengkap.';
} else {
    $address = mysqli_real_escape_string($dbc, trim($_POST['address']));
}

// 5. Validasi Password (sesuai name="password" di form)
if (empty($_POST['password'])) {
    $errors[] = 'Anda lupa memasukkan password.';
} else {
    $p = trim($_POST['password']);
}

// Jika ada yang kosong, kembalikan ke Public/HTML/register.php dengan pesan error
if (!empty($errors)) {
    mysqli_close($dbc);
    $pesan_error = implode(' ', $errors);
    header("Location: ../Public/HTML/register.php?status=error&msg=" . urlencode($pesan_error));
    exit();
}

// 6. Cek apakah email sudah terdaftar sebelumnya
$q_cek = "SELECT id FROM users WHERE email='$e' LIMIT 1";
$r_cek = @mysqli_query($dbc, $q_cek);

if ($r_cek && mysqli_num_rows($r_cek) == 0) {
    $hashed_pass = password_hash($p, PASSWORD_DEFAULT);

    // Cek struktur kolom tabel users Anda:
    // Jika kolom di tabel users bernama (nama, email, no_hp, alamat, password, role):
    $q = "INSERT INTO users (nama, email, no_hp, alamat, password, role) 
          VALUES ('$nama', '$e', '$phone', '$address', '$hashed_pass', 'customer')";
    
    // CATATAN: Jika di tabel users kolomnya memakai bahasa Inggris (name, email, phone, address, password, role),
    // ganti baris $q di atas menjadi:
    // $q = "INSERT INTO users (name, email, phone, address, password, role) VALUES ('$nama', '$e', '$phone', '$address', '$hashed_pass', 'customer')";

    $r = @mysqli_query($dbc, $q);

    if ($r) {
        mysqli_close($dbc);
        // Berhasil daftar -> arahkan ke halaman login
        header("Location: ../Public/HTML/login.php?status=registered");
        exit();
    } else {
        $err_db = mysqli_error($dbc);
        mysqli_close($dbc);
        header("Location: ../Public/HTML/register.php?status=error&msg=" . urlencode("Gagal menyimpan akun: " . $err_db));
        exit();
    }
} else {
    mysqli_close($dbc);
    header("Location: ../Public/HTML/register.php?status=error&msg=" . urlencode("Alamat email tersebut sudah terdaftar."));
    exit();
}
?>