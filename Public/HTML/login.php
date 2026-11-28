<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VENTRAKA | Masuk</title>
    <link rel="stylesheet" href="../CSS/style.css" />
  </head>
  <body class="checkout-page">
    <header class="checkout-header">
      <a href="index.php" class="checkout-brand" style="text-decoration:none; color:white;">
        <span class="brand-mark">V</span>
        <span class="brand-text">VENTRAKA</span>
      </a>
      <div class="checkout-meta">Portal Autentikasi</div>
    </header>

    <main class="checkout-shell" style="max-width:460px; margin:60px auto; display:block;">
      <div class="section-box">
        <h2>Masuk ke VENTRAKA</h2>
        <form action="../../auth/login.php" method="POST">
          <div class="field-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" placeholder="contoh@email.com" required />
          </div>
          <div class="field-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Masukkan password" required />
          </div>
          <button class="pay-button" type="submit" name="login">Masuk</button>
        </form>
        <p style="margin-top:16px; text-align:center;">
          Belum punya akun? <a href="register.php" style="color:var(--primary); font-weight:700;">Daftar di sini</a>
        </p>
      </div>
    </main>
  </body>
</html>