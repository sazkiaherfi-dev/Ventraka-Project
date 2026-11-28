<?php
include '../koneksi.php';

if (isset($_POST['register'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $password = $_POST['password'];

    // Cek apakah email sudah terdaftar
    $cek_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $cek_email->bind_param("s", $email);
    $cek_email->execute();
    $cek_email->store_result();

    if ($cek_email->num_rows > 0) {
        echo "<script>
                alert('Email sudah terdaftar! Silakan gunakan email lain.');
                window.location='../Public/register.html';
              </script>";
        exit;
    }
    $cek_email->close();

    // Enkripsi password sesuai syarat keamanan
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $role = "customer";

    $sql  = "INSERT INTO users (name, email, phone, address, password_hash, role) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $name, $email, $phone, $address, $password_hash, $role);

    if ($stmt->execute()) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location='../Public/login.html';
              </script>";
    } else {
        echo "<script>
                alert('Registrasi gagal!');
                window.location='../Public/register.html';
              </script>";
    }
    $stmt->close();
}
?>