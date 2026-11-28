<?php
session_start();
include '../../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu untuk melanjutkan checkout!'); window.location='login.php';</script>";
    exit;
}

// Ambil profil customer dari database
$stmt_user = $conn->prepare("SELECT name, email, phone, address FROM users WHERE id = ?");
$stmt_user->bind_param("i", $_SESSION['user_id']);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

// Hitung isi keranjang
$subtotal = 0;
$items_checkout = [];
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id_produk => $qty) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id_produk);
        $stmt->execute();
        $p = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($p) {
            $p['qty'] = $qty;
            $p['line_total'] = $p['price'] * $qty;
            $subtotal += $p['line_total'];
            $items_checkout[] = $p;
        }
    }
}

// Hitung diskon promo aktif jika ada
$diskon = 0;
$promo_aktif = $_SESSION['promo'] ?? null;
if ($promo_aktif && $subtotal >= $promo_aktif['min_purchase']) {
    if ($promo_aktif['discount_type'] === 'percentage') {
        $diskon = ($subtotal * $promo_aktif['discount_value']) / 100;
        if ($promo_aktif['max_discount'] && $diskon > $promo_aktif['max_discount']) {
            $diskon = $promo_aktif['max_discount'];
        }
    } else {
        $diskon = $promo_aktif['discount_value'];
    }
}

$ongkir_default = 20000;
$total_bayar = max(0, $subtotal + $ongkir_default - $diskon);
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VENTRAKA | Checkout</title>
    <link rel="stylesheet" href="../CSS/style.css" />
  </head>
  <body class="checkout-page">
    <header class="checkout-header">
      <a href="index.php" class="checkout-brand" style="text-decoration:none;">
        <span class="brand-mark">V</span>
        <span class="brand-text">VENTRAKA</span>
      </a>
      <div class="checkout-meta">Keranjang (<?= array_sum($_SESSION['cart'] ?? []); ?>) • <?= htmlspecialchars($user['name']); ?></div>
    </header>

    <div class="checkout-progress" aria-label="Tahap checkout">
      <span>1. Keranjang</span>
      <span class="active">2. Pengiriman</span>
      <span>3. Konfirmasi</span>
    </div>

    <main class="checkout-shell">
      <section class="checkout-form-panel">
        <form id="form-checkout" action="../../customer/checkout.php" method="POST">
          <div class="section-box">
            <h2>Data Pengiriman</h2>

            <div class="field-group">
              <label for="full-name">Nama Lengkap</label>
              <input id="full-name" type="text" value="<?= htmlspecialchars($user['name']); ?>" readonly />
            </div>

            <div class="field-row">
              <div class="field-group">
                <label for="email">Email</label>
                <input id="email" type="email" value="<?= htmlspecialchars($user['email']); ?>" readonly />
              </div>

              <div class="field-group">
                <label for="phone">No HP</label>
                <input id="phone" type="text" value="<?= htmlspecialchars($user['phone'] ?? ''); ?>" readonly />
              </div>
            </div>

            <div class="field-group">
              <label for="address">Alamat</label>
              <textarea id="address" name="shipping_address" rows="4" required><?= htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </div>

            <div class="field-group">
              <label for="courier">Kurir</label>
              <select id="courier" name="courier" required>
                <option value="ventraka_express">Ventraka Express (2-3 hari) - Rp20.000</option>
                <option value="jne_regular">JNE Regular (3-5 hari) - Rp15.000</option>
                <option value="sicepat">SiCepat (1-2 hari) - Rp25.000</option>
              </select>
              <input type="hidden" name="shipping_cost" value="20000" />
            </div>
          </div>

          <div class="section-box">
            <h2>Metode Pembayaran</h2>
            <input type="hidden" name="payment_method" id="payment_method" value="virtual_account" />
            <div class="payment-options">
              <button class="payment-option selected" type="button" data-value="virtual_account">
                <span class="payment-name">Virtual Account</span>
                <span class="payment-meta">Transfer bank otomatis</span>
              </button>
              <button class="payment-option" type="button" data-value="e_wallet">
                <span class="payment-name">E-Wallet</span>
                <span class="payment-meta">QRIS, GoPay, OVO</span>
              </button>
              <button class="payment-option" type="button" data-value="cod">
                <span class="payment-name">COD</span>
                <span class="payment-meta">Bayar di tempat</span>
              </button>
            </div>
          </div>
        </form>
      </section>

      <aside class="checkout-summary-panel">
        <div class="summary-box">
          <h2>Ringkasan Pesanan</h2>

          <div class="order-items">
            <?php if (!empty($items_checkout)): ?>
              <?php foreach ($items_checkout as $item): ?>
                <div class="order-item">
                  <div class="mini-thumb">
                    <?php if (!empty($item['image_path'])): ?>
                      <img src="../../image/<?= htmlspecialchars($item['image_path']); ?>" style="width:100%; height:100%; object-fit:cover;" />
                    <?php else: ?>
                      IMG
                    <?php endif; ?>
                  </div>
                  <div class="item-detail">
                    <h3><?= htmlspecialchars($item['name']); ?></h3>
                    <p><?= $item['qty']; ?>x • Rp<?= number_format($item['price'], 0, ',', '.'); ?> 
                      <a href="../../customer/keranjang_proses.php?hapus=<?= $item['id']; ?>" style="color:red; font-size:12px;">[Hapus]</a>
                    </p>
                  </div>
                  <strong>Rp<?= number_format($item['line_total'], 0, ',', '.'); ?></strong>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p>Keranjang masih kosong. <a href="index.php">Belanja dulu</a></p>
            <?php endif; ?>
          </div>

          <form class="promo-box" action="../../customer/validasi_promo.php" method="POST">
            <label for="promo-code">Kode Promo</label>
            <div class="promo-row">
              <input id="promo-code" type="text" name="promotion_code" value="<?= htmlspecialchars($promo_aktif['code'] ?? 'VENTRAKA2026'); ?>" />
              <input type="hidden" name="subtotal" value="<?= $subtotal; ?>" />
              <button type="submit" name="gunakan_promo">Gunakan</button>
            </div>
            <?php if ($promo_aktif): ?>
              <p class="promo-note">Diskon aktif: <?= htmlspecialchars($promo_aktif['code']); ?></p>
            <?php endif; ?>
          </form>

          <div class="summary-total">
            <div class="total-row">
              <span>Subtotal</span>
              <span>Rp<?= number_format($subtotal, 0, ',', '.'); ?></span>
            </div>
            <div class="total-row">
              <span>Ongkos Kirim</span>
              <span>Rp<?= number_format($ongkir_default, 0, ',', '.'); ?></span>
            </div>
            <div class="total-row discounted">
              <span>Diskon</span>
              <span>-Rp<?= number_format($diskon, 0, ',', '.'); ?></span>
            </div>
          </div>

          <div class="final-total">
            <span>Total Bayar</span>
            <strong>Rp<?= number_format($total_bayar, 0, ',', '.'); ?></strong>
          </div>

          <?php if (!empty($items_checkout)): ?>
            <button class="pay-button" type="submit" form="form-checkout" name="buat_pesanan">BUAT PESANAN (PAY NOW)</button>
          <?php endif; ?>
          <p class="secure-info">Transaksi aman dengan enkripsi SSL</p>
        </div>
      </aside>
    </main>

    <footer class="checkout-footer">
      © 2026 Ventraka E-Commerce System
    </footer>

    <script src="../JS/script.js"></script>
  </body>
</html>