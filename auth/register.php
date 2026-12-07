<?php
$page_title = "Register - Ventraka";
include('../../includes/header.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require('../../includes/mysqlconn.php');

    $errors = array();

    if (empty($_POST['nama'])) {
        $errors[] = 'Anda lupa memasukkan nama lengkap.';
    } else {
        $nama = mysqli_real_escape_string($dbc, trim($_POST['nama']));
    }

    if (empty($_POST['email'])) {
        $errors[] = 'Anda lupa memasukkan alamat email.';
    } else {
        $e = mysqli_real_escape_string($dbc, trim($_POST['email']));
    }

    if (!empty($_POST['pass1'])) {
        if ($_POST['pass1'] != $_POST['pass2']) {
            $errors[] = 'Password dan konfirmasi password tidak cocok.';
        } else {
            $p = mysqli_real_escape_string($dbc, trim($_POST['pass1']));
        }
    } else {
        $errors[] = 'Anda lupa memasukkan password.';
    }

    if (empty($errors)) {
        // Cek apakah email sudah terdaftar sebelumnya
        $q_cek = "SELECT id FROM users WHERE email='$e'";
        $r_cek = @mysqli_query($dbc, $q_cek);

        if (mysqli_num_rows($r_cek) == 0) {
            // Gunakan password_hash (atau ubah ke SHA1('$p') jika tabel users Ventraka pakai SHA1)
            $hashed_pass = password_hash($p, PASSWORD_DEFAULT);

            $q = "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$e', '$hashed_pass', 'customer')";
            $r = @mysqli_query($dbc, $q);

            if ($r) {
                echo '<h1>Terima Kasih!</h1>
                <p>Akun Ventraka Anda berhasil terdaftar. Silakan <a href="login.php">Login di sini</a>.</p><p><br></p>';
            } else {
                echo '<h1>System Error</h1>
                <p class="error">Registrasi gagal karena kesalahan sistem. Mohon maaf atas ketidaknyamanannya.</p>';
                echo '<p>' . mysqli_error($dbc) . '<br><br>Query: ' . $q . '</p>';
            }

            mysqli_close($dbc);
            include('../../includes/footer.php');
            exit();
        } else {
            echo '<h1>Error!</h1>
            <p class="error">Alamat email tersebut sudah terdaftar.</p><p><br></p>';
        }
    } else {
        echo '<h1>Error!</h1>
        <p class="error">Terjadi kesalahan berikut:<br>';
        foreach ($errors as $msg) {
            echo " - $msg<br>\n";
        }
        echo '</p><p>Silakan coba lagi.</p><p><br></p>';
    }

    mysqli_close($dbc);
}
?>

<h1>Daftar Akun Ventraka</h1>
<form action="register.php" method="post">
    <p>Nama Lengkap:
        <input type="text" name="nama" size="25" maxlength="60"
            value="<?php if (isset($_POST['nama'])) echo htmlspecialchars($_POST['nama']); ?>">
    </p>
    <p>Alamat Email:
        <input type="text" name="email" size="25" maxlength="60"
            value="<?php if (isset($_POST['email'])) echo htmlspecialchars($_POST['email']); ?>">
    </p>
    <p>Password:
        <input type="password" name="pass1" size="15" maxlength="20"
            value="<?php if (isset($_POST['pass1'])) echo $_POST['pass1']; ?>">
    </p>
    <p>Konfirmasi Password:
        <input type="password" name="pass2" size="15" maxlength="20"
            value="<?php if (isset($_POST['pass2'])) echo $_POST['pass2']; ?>">
    </p>
    <p><input type="submit" name="submit" value="Register"></p>
</form>

<?php include('../../includes/footer.php'); ?>