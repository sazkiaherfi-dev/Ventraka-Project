<?php
session_start();
include '../koneksi.php';

if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password yang di-hash
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: ../Public/HTML/admin.php");
            } else {
                header("Location: ../Public/HTML/index.php");
            }
            exit;
        }
    }

    echo "<script>
            alert('Email atau password salah!');
            window.location='../Public/HTML/login.php';
          </script>";
    $stmt->close();
}
?>