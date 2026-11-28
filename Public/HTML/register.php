<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VENTRAKA | Daftar Akun</title>
    <link rel="stylesheet" href="../CSS/style.css" />
  </head>
  <body class="checkout-page">
    <header class="checkout-header">
      <a href="index.php" class="checkout-brand" style="text-decoration:none; color:white;">
        <span class="brand-mark">V</span>
        <span class="brand-text">VENTRAKA</span>
      </a>
      <div class="checkout-meta">Registrasi Pelanggan Baru</div>
    </header>

    <main class="checkout-shell" style="max-width:500px; margin:40px auto; display:block;">
      <div class="section-box">
        <h2>Daftar Akun Baru</h2>
        <form action="../../auth/register.php" method="POST">
          <div class="field-group">
            <label for="name">Nama Lengkap</label>
            <input id="name" type="text" name="name" placeholder="Nama lengkap Anda" required />
          </div>
          <div class="field-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" placeholder="contoh@email.com" required />
          </div>
          <div class="field-group">
            <label for="phone">No. HP</label>
            <input id="phone" type="text" name="phone" placeholder="0812xxxxxxxx" required />
          </div>
          <div class="field-group">
            <label for="address">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="3" placeholder="Alamat pengiriman lengkap" required></textarea>
          </div>
          <div class="field-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Buat password" required />
          </div>
          <button class="pay-button" type="submit" name="register">Daftar Sekarang</button>
        </form>
        <p style="margin-top:16px; text-align:center;">
          Sudah punya akun? <a href="login.php" style="color:var(--primary); font-weight:700;">Masuk di sini</a>
        </p>
      </div>
    </main>
  </body>
</html>