<?php
$page_title = "Ganti Password - Ventraka";
include('../includes/header.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require('../includes/mysqlconn.php');

    $errors = array();

    if (empty($_POST['email'])) {
        $errors[] = 'Anda lupa memasukkan alamat email.';
    } else {
        $e = mysqli_real_escape_string($dbc, trim($_POST['email']));
    }

    if (!empty($_POST['pass'])) {
        $p = mysqli_real_escape_string($dbc, trim($_POST['pass']));
    } else {
        $errors[] = 'Anda lupa memasukkan password lama.';
    }

    if (!empty($_POST['pass1'])) {
        if ($_POST['pass1'] != $_POST['pass2']) {
            $errors[] = 'Password baru dan konfirmasi password tidak cocok.';
        } else {
            $np = mysqli_real_escape_string($dbc, trim($_POST['pass1']));
        }
    } else {
        $errors[] = 'Anda lupa memasukkan password baru.';
    }

    if (empty($errors)) {
        // Ambil data user berdasarkan email
        $q = "SELECT id, password FROM users WHERE email='$e'";
        $r = @mysqli_query($dbc, $q);
        $num = @mysqli_num_rows($r);

        if ($num === 1) {
            $row = mysqli_fetch_array($r, MYSQLI_ASSOC);

            // Cocokkan password lama (mendukung password_hash maupun SHA1 jika database lama pakai SHA1)
            if (password_verify($p, $row['password']) || sha1($p) === $row['password']) {
                $new_hashed = password_hash($np, PASSWORD_DEFAULT);

                $q_upd = "UPDATE users SET password='$new_hashed' WHERE id=" . $row['id'] . " LIMIT 1";
                $r_upd = @mysqli_query($dbc, $q_upd);

                if (mysqli_affected_rows($dbc) === 1) {
                    echo '<h1>Terima Kasih!</h1>
                    <p>Password Anda berhasil diperbarui. Silakan <a href="../Public/HTML/login.php">Login kembali</a>.</p><p><br></p>';
                } else {
                    echo '<h1>System Error</h1>
                    <p class="error">Password gagal diubah karena kesalahan sistem.</p>';
                    echo '<p>' . mysqli_error($dbc) . '<br><br>Query: ' . $q_upd . '</p>';
                }

                mysqli_close($dbc);
                include('../includes/footer.php');
                exit();
            } else {
                echo '<h1>Error!</h1>
                <p class="error">Email dan password lama yang Anda masukkan tidak cocok.</p><p><br></p>';
            }
        } else {
            echo '<h1>Error!</h1>
            <p class="error">Email dan password lama yang Anda masukkan tidak cocok.</p><p><br></p>';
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

<h1>Ganti Password</h1>
<form action="password.php" method="post">
    <p>Alamat Email:
        <input type="text" name="email" size="25" maxlength="60"
            value="<?php if (isset($_POST['email'])) echo htmlspecialchars($_POST['email']); ?>">
    </p>
    <p>Password Lama:
        <input type="password" name="pass" size="15" maxlength="20"
            value="<?php if (isset($_POST['pass'])) echo $_POST['pass']; ?>">
    </p>
    <p>Password Baru:
        <input type="password" name="pass1" size="15" maxlength="20"
            value="<?php if (isset($_POST['pass1'])) echo $_POST['pass1']; ?>">
    </p>
    <p>Konfirmasi Password Baru:
        <input type="password" name="pass2" size="15" maxlength="20"
            value="<?php if (isset($_POST['pass2'])) echo $_POST['pass2']; ?>">
    </p>
    <p><input type="submit" name="submit" value="Change Password"></p>
</form>

<?php include('../includes/footer.php'); ?>