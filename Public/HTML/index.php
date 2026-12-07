<?php
session_start();
include '../../koneksi.php';

$jumlah_keranjang = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$kategori = $_GET['kategori'] ?? '';
$cari     = trim($_GET['q'] ?? '');

if ($kategori !== '' && $kategori !== 'Semua') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE is_active = 1 AND category = ? ORDER BY id DESC");
    $stmt->bind_param("s", $kategori);
    $stmt->execute();
    $query_produk = $stmt->get_result();
} elseif ($cari !== '') {
    $like = "%$cari%";
    $stmt = $conn->prepare("SELECT * FROM products WHERE is_active = 1 AND (name LIKE ? OR category LIKE ?) ORDER BY id DESC");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $query_produk = $stmt->get_result();
} else {
    $query_produk = $conn->query("SELECT * FROM products WHERE is_active = 1 ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VENTRAKA | Katalog Produk</title>
    <link rel="stylesheet" href="../CSS/style.css" />
  </head>
  <body class="home-page">
    <header class="home-header">
      <div class="home-brand">
        <span class="brand-mark">V</span>
        <span class="brand-text">VENTRAKA</span>
      </div>
      <div style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; background: #1e293b; color: white; padding: 10px 14px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.25); font-family: sans-serif; font-size: 13px; display: flex; gap: 8px; align-items: center;">
    <span>Mode:</span>
    <a href="../../auth/switch_role.php?to=customer" style="background: #3b82f6; color: white; padding: 5px 10px; border-radius: 6px; text-decoration: none; font-weight: bold;">Customer</a>
    <a href="../../auth/switch_role.php?to=admin" style="background: #10b981; color: white; padding: 5px 10px; border-radius: 6px; text-decoration: none; font-weight: bold;">Admin</a>
</div>

      <form class="home-search" method="GET" action="index.php">
        <input type="text" name="q" value="<?= htmlspecialchars($cari); ?>" placeholder="Cari produk, kategori, atau promo..." />
      </form>

      <nav class="home-nav" aria-label="Navigasi utama">
        <a href="index.php" class="nav-btn nav-btn-primary" style="text-decoration:none;">Katalog</a>
        <a href="checkout.php" class="nav-btn nav-btn-cart" style="text-decoration:none;">
          Keranjang <span id="cart-count"><?= $jumlah_keranjang; ?></span>
        </a>
        <?php if (isset($_SESSION['user_id'])): ?>
          <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a href="admin.php" class="nav-btn" style="text-decoration:none;">Admin Panel</a>
          <?php endif; ?>
          <a href="../../auth/logout.php" class="nav-btn" style="text-decoration:none;">Logout (<?= htmlspecialchars($_SESSION['name']); ?>)</a>
        <?php else: ?>
          <a href="login.php" class="nav-btn" style="text-decoration:none;">Masuk / Daftar</a>
        <?php endif; ?>
      </nav>
    </header>

    <main class="home-main">
      <section class="promo-banner" aria-label="Promo banner">
        <div class="promo-copy">
          <p class="promo-kicker">Promo Spesial Hari Ini</p>
          <h1>Diskon Spesial untuk Koleksi Fashion Terbaru</h1>
          <p class="promo-detail">
            Gunakan kode <strong>VENTRAKA2026</strong> dan nikmati potongan hingga
            15% untuk pembelian di atas Rp200.000.
          </p>
          <a href="../../customer/validasi_promo.php?klaim=VENTRAKA2026" class="promo-button" style="text-decoration:none; display:inline-block;">Klaim Promo</a>
        </div>
        <div class="promo-visual" aria-hidden="true">
          <div class="promo-circle"></div>
        </div>
      </section>

      <section class="category-bar" aria-label="Filter kategori">
        <div class="category-row">
          <span class="category-label">Kategori</span>
          <a href="index.php" class="category-pill <?= $kategori == '' ? 'active' : ''; ?>" style="text-decoration:none;">Semua</a>
          <a href="index.php?kategori=Pakaian" class="category-pill <?= $kategori == 'Pakaian' ? 'active' : ''; ?>" style="text-decoration:none;">Pakaian</a>
          <a href="index.php?kategori=Sepatu" class="category-pill <?= $kategori == 'Sepatu' ? 'active' : ''; ?>" style="text-decoration:none;">Sepatu</a>
          <a href="index.php?kategori=Aksesoris" class="category-pill <?= $kategori == 'Aksesoris' ? 'active' : ''; ?>" style="text-decoration:none;">Aksesoris</a>
        </div>
      </section>

      <section class="catalog-section">
        <div class="catalog-header">
          <h2>Katalog Produk</h2>
          <span><?= $query_produk ? $query_produk->num_rows : 0; ?> produk tersedia</span>
        </div>

        <div class="product-grid">
          <?php if ($query_produk && $query_produk->num_rows > 0): ?>
            <?php while ($row = $query_produk->fetch_assoc()): ?>
              <article class="product-card">
                <span class="product-badge badge-promo"><?= htmlspecialchars($row['category']); ?></span>
                <div class="product-image">
                  <?php if (!empty($row['image_path'])): ?>
                    <img src="../../image/<?= htmlspecialchars($row['image_path']); ?>" alt="<?= htmlspecialchars($row['name']); ?>" style="width:100%; height:100%; object-fit:cover;" />
                  <?php else: ?>
                    Gambar Produk
                  <?php endif; ?>
                </div>
                <div class="product-body">
                  <h3><?= htmlspecialchars($row['name']); ?></h3>
                  <div class="price-row">
                    <span class="price-new">Rp<?= number_format($row['price'], 0, ',', '.'); ?></span>
                  </div>
                  <p class="stock-status"><?= $row['stock'] > 0 ? 'Stok tersedia: ' . $row['stock'] : 'Stok habis'; ?></p>
                  
                  <?php if ($row['stock'] > 0): ?>
                    <form action="../../customer/keranjang_proses.php" method="POST">
                      <input type="hidden" name="product_id" value="<?= $row['id']; ?>" />
                      <input type="hidden" name="quantity" value="1" />
                      <button class="add-to-cart-btn" type="submit" name="tambah_keranjang">+ Tambah ke Keranjang</button>
                    </form>
                  <?php else: ?>
                    <button class="add-to-cart-btn" type="button" disabled>Stok Habis</button>
                  <?php endif; ?>
                </div>
              </article>
            <?php endwhile; ?>
          <?php else: ?>
            <p>Produk tidak ditemukan.</p>
          <?php endif; ?>
        </div>
      </section>
    </main>

    <footer class="home-footer">
      <p>VENTRAKA - Integrated E-Commerce & Digital Marketing Platform</p>
      <p>CS@ventraka.id | 0812-3456-7890</p>
    </footer>

    <script src="../JS/script.js"></script>
  </body>
</html>