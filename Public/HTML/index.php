<?php
session_start();
include '../../koneksi.php';

$jumlah_keranjang = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$kategori = $_GET['kategori'] ?? '';
$cari     = trim($_GET['q'] ?? '');
$sort     = $_GET['sort'] ?? '';

if ($sort === 'semua') {
    $kategori = '';
    $cari     = '';
}

switch ($sort) {
    case 'termurah':
        $order_by = "ORDER BY price ASC";
        break;
    case 'termahal':
        $order_by = "ORDER BY price DESC";
        break;
    default:
        $order_by = "ORDER BY id DESC";
        break;
}

$tampil_semua = ($sort === 'semua');
$limit = 2;
$page  = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

if ($tampil_semua) {
    $res_count    = $conn->query("SELECT COUNT(*) AS total FROM products WHERE is_active = 1");
    $total_data   = (int)$res_count->fetch_assoc()['total'];
    $query_produk = $conn->query("SELECT * FROM products WHERE is_active = 1 $order_by");
} elseif ($kategori !== '' && $kategori !== 'Semua') {
    $stmt_count = $conn->prepare("SELECT COUNT(*) AS total FROM products WHERE is_active = 1 AND category = ?");
    $stmt_count->bind_param("s", $kategori);
    $stmt_count->execute();
    $total_data = (int)$stmt_count->get_result()->fetch_assoc()['total'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE is_active = 1 AND category = ? $order_by LIMIT ? OFFSET ?");
    $stmt->bind_param("sii", $kategori, $limit, $offset);
    $stmt->execute();
    $query_produk = $stmt->get_result();
} elseif ($cari !== '') {
    $like = "%$cari%";
    $stmt_count = $conn->prepare("SELECT COUNT(*) AS total FROM products WHERE is_active = 1 AND (name LIKE ? OR category LIKE ?)");
    $stmt_count->bind_param("ss", $like, $like);
    $stmt_count->execute();
    $total_data = (int)$stmt_count->get_result()->fetch_assoc()['total'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE is_active = 1 AND (name LIKE ? OR category LIKE ?) $order_by LIMIT ? OFFSET ?");
    $stmt->bind_param("ssii", $like, $like, $limit, $offset);
    $stmt->execute();
    $query_produk = $stmt->get_result();
} else {
    $res_count  = $conn->query("SELECT COUNT(*) AS total FROM products WHERE is_active = 1");
    $total_data = (int)$res_count->fetch_assoc()['total'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE is_active = 1 $order_by LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $query_produk = $stmt->get_result();
}

$total_pages = $tampil_semua ? 1 : ceil($total_data / $limit);
$sort_query  = ($sort !== '') ? '&sort=' . urlencode($sort) : '';
$link_semua  = ($sort !== '') ? 'index.php?sort=' . urlencode($sort) : 'index.php';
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
        <?php if ($sort !== ''): ?>
          <input type="hidden" name="sort" value="<?= htmlspecialchars($sort); ?>" />
        <?php endif; ?>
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
          <a href="<?= $link_semua; ?>" class="category-pill <?= $kategori == '' ? 'active' : ''; ?>" style="text-decoration:none;">Semua</a>
          <a href="index.php?kategori=Pakaian<?= $sort_query; ?>" class="category-pill <?= $kategori == 'Pakaian' ? 'active' : ''; ?>" style="text-decoration:none;">Pakaian</a>
          <a href="index.php?kategori=Sepatu<?= $sort_query; ?>" class="category-pill <?= $kategori == 'Sepatu' ? 'active' : ''; ?>" style="text-decoration:none;">Sepatu</a>
          <a href="index.php?kategori=Aksesoris<?= $sort_query; ?>" class="category-pill <?= $kategori == 'Aksesoris' ? 'active' : ''; ?>" style="text-decoration:none;">Aksesoris</a>
        </div>
      </section>

      <section class="catalog-section">
        <div class="catalog-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
          <h2>Katalog Produk</h2>
          
          <div style="display: flex; align-items: center; gap: 14px;">
            <span><?= $total_data; ?> produk tersedia</span>

            <form method="GET" action="index.php" style="margin: 0;">
              <?php if ($kategori !== ''): ?>
                <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori); ?>" />
              <?php endif; ?>
              <?php if ($cari !== ''): ?>
                <input type="hidden" name="q" value="<?= htmlspecialchars($cari); ?>" />
              <?php endif; ?>

              <select name="sort" onchange="this.form.submit()" aria-label="Urutkan produk" style="padding: 6px 8px; border: none; background: transparent; color: inherit; font-size: 14px; font-weight: 600; cursor: pointer; outline: none;">
                <option value="">Urutkan: Terbaru</option>
                <option value="semua" <?= ($sort === 'semua') ? 'selected' : ''; ?>>Semua Produk</option>
                <option value="termurah" <?= ($sort === 'termurah') ? 'selected' : ''; ?>>Harga: Terendah ke Tertinggi</option>
                <option value="termahal" <?= ($sort === 'termahal') ? 'selected' : ''; ?>>Harga: Tertinggi ke Terendah</option>
              </select>
            </form>
          </div>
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

        <?php if ($total_pages > 1): ?>
          <?php
            $query_params = [];
            if ($kategori !== '') $query_params['kategori'] = $kategori;
            if ($cari !== '')     $query_params['q'] = $cari;
            if ($sort !== '')     $query_params['sort'] = $sort;
          ?>
          <div class="pagination-wrap">
            <?php if ($page > 1): ?>
              <?php $query_params['page'] = $page - 1; ?>
              <a href="?<?= http_build_query($query_params) ?>" class="page-btn">&laquo; Prev</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
              <?php $query_params['page'] = $i; ?>
              <a href="?<?= http_build_query($query_params) ?>" class="page-btn <?= ($i === $page) ? 'active' : '' ?>">
                <?= $i ?>
              </a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
              <?php $query_params['page'] = $page + 1; ?>
              <a href="?<?= http_build_query($query_params) ?>" class="page-btn">Next &raquo;</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>

      </section>
    </main>

    <footer class="home-footer">
      <p>VENTRAKA - Integrated E-Commerce & Digital Marketing Platform</p>
      <p>CS@ventraka.id | 0812-3456-7890</p>
    </footer>

    <script src="../JS/script.js"></script>
  </body>
</html>