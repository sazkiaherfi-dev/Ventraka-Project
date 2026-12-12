<?php
include '../../admin/cek_Admin.php';
include '../../koneksi.php';

// Ambil data produk, pesanan, dan promo
$query_produk = $conn->query("SELECT * FROM products ORDER BY id DESC");
$query_orders = $conn->query("SELECT orders.*, users.name AS customer_name FROM orders JOIN users ON orders.user_id = users.id ORDER BY orders.id DESC");
$query_promos = $conn->query("SELECT * FROM promotions ORDER BY id DESC");

// Cek apakah admin sedang mengedit produk
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id_edit);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VENTRAKA | Admin Panel</title>
    <link rel="stylesheet" href="../CSS/style.css" />
  </head>
  <body class="admin-page">
    <aside class="admin-sidebar">
      <div class="sidebar-brand">
        <div class="brand-mark">V</div>
        <div>
          <h2>VENTRAKA</h2>
          <p>Commerce & Marketing</p>
        </div>
      </div>

      <div class="admin-profile">
        <div class="admin-avatar">A</div>
        <div>
          <h3><?= htmlspecialchars($_SESSION['name'] ?? 'Admin Ventraka'); ?></h3>
          <span>Administrator</span>
        </div>
      </div>

      <nav class="admin-menu" aria-label="Menu admin">
        <p class="menu-title">Navigasi</p>
        <ul>
          <li><a href="index.php">Lihat Katalog Toko</a></li>
          <li class="menu-active"><a href="#kelola-produk">Pengelolaan Produk</a></li>
          <li><a href="#pesanan-masuk">Pesanan Masuk</a></li>
          <li><a href="#kampanye-promosi">Kampanye Promosi</a></li>
        </ul>
      </nav>

      <div style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; background: #1e293b; color: white; padding: 10px 14px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.25); font-family: sans-serif; font-size: 13px; display: flex; gap: 8px; align-items: center;">
    <span>Mode:</span>
    <a href="../../auth/switch_role.php?to=customer" style="background: #3b82f6; color: white; padding: 5px 10px; border-radius: 6px; text-decoration: none; font-weight: bold;">Customer</a>
    <a href="../../auth/switch_role.php?to=admin" style="background: #10b981; color: white; padding: 5px 10px; border-radius: 6px; text-decoration: none; font-weight: bold;">Admin</a>
</div>

      <a href="../../auth/logout.php" class="logout-btn" style="text-align:center; text-decoration:none; display:block;">Logout</a>
    </aside>

    <main class="admin-main">
      <header class="admin-topbar">
        <div>
          <p class="topbar-label">Panel Administrator</p>
          <h1>Dashboard Manajemen Ventraka</h1>
        </div>
        <span class="session-status">Sesi Aktif</span>
      </header>

      <!-- 1. FORM TAMBAH / EDIT PRODUK -->
       <?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
        <link rel="stylesheet" href="../CSS/style.css" />
        <div class="alert-toast" id="statusAlert">
          <div class="alert-content">
            <div class="alert-icon">✓</div>
              <div>
              <strong>Perubahan Berhasil Disimpan!</strong>
              <div style="font-size: 13px; margin-top: 2px;">
               Data produk telah diperbarui di dalam katalog.
              </div>
            </div>
          </div>
          <button class="alert-close" onclick="closeAlert()" title="Tutup">&times;</button>
        </div>
      <?php endif; ?>


      <section class="inventory-panel" id="kelola-produk" style="margin-bottom: 0;">
        <div class="panel-head">
          <div>
            <h2><?= $edit_data ? 'Edit Produk: ' . htmlspecialchars($edit_data['name']) : 'Tambah Produk Baru'; ?></h2>
            <p>Kelola katalog dan stok produk secara terstruktur.</p>
          </div>
          <?php if ($edit_data): ?>
            <a href="admin.php" class="mini-btn delete-btn" style="text-decoration:none;">Batal Edit</a>
          <?php endif; ?>
        </div>

        <form action="<?= $edit_data ? '../../admin/proses_edit_produk.php' : '../../admin/proses_tambah_produk.php'; ?>" method="POST" enctype="multipart/form-data">
          <?php if ($edit_data): ?>
            <input type="hidden" name="id" value="<?= $edit_data['id']; ?>" />
          <?php endif; ?>

          <div class="toolbar" style="flex-wrap: wrap; justify-content: flex-start;">
            <input type="text" name="name" placeholder="Nama Produk" value="<?= htmlspecialchars($edit_data['name'] ?? ''); ?>" required />

            <select name="category" required>
              <option value="">-- Pilih Kategori --</option>
              <option value="Pakaian" <?= ($edit_data['category'] ?? '') == 'Pakaian' ? 'selected' : ''; ?>>Pakaian</option>
              <option value="Sepatu" <?= ($edit_data['category'] ?? '') == 'Sepatu' ? 'selected' : ''; ?>>Sepatu</option>
              <option value="Aksesoris" <?= ($edit_data['category'] ?? '') == 'Aksesoris' ? 'selected' : ''; ?>>Aksesoris</option>
            </select>

            <input type="number" name="price" placeholder="Harga (Rp)" value="<?= $edit_data['price'] ?? ''; ?>" required />
            <input type="number" name="stock" placeholder="Stok (pcs)" value="<?= $edit_data['stock'] ?? ''; ?>" required />
            <input type="text" name="description" placeholder="Deskripsi singkat" value="<?= htmlspecialchars($edit_data['description'] ?? ''); ?>" />
            <input type="file" name="image" accept="image/*" <?= $edit_data ? '' : 'required'; ?> />

            <button class="primary-btn" type="submit" name="<?= $edit_data ? 'update' : 'tambah'; ?>">
              <?= $edit_data ? 'Simpan Perubahan' : '+ Tambah Produk'; ?>
            </button>
          </div>
        </form>

        <div class="table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($query_produk && $query_produk->num_rows > 0): ?>
                <?php while ($row = $query_produk->fetch_assoc()): ?>
                  <tr>
                    <td>PRD-<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT); ?></td>
                    <td>
                      <?php if (!empty($row['image_path'])): ?>
                        <img src="../../image/<?= htmlspecialchars($row['image_path']); ?>" alt="<?= htmlspecialchars($row['name']); ?>" style="width:44px; height:44px; object-fit:cover; border-radius:8px;" />
                      <?php else: ?>
                        <div class="table-thumb">IMG</div>
                      <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['category']); ?></td>
                    <td>Rp<?= number_format($row['price'], 0, ',', '.'); ?></td>
                    <td><?= $row['stock']; ?> pcs</td>
                    <td>
                      <a href="admin.php?edit=<?= $row['id']; ?>#kelola-produk" class="mini-btn edit-btn" style="text-decoration:none; display:inline-block;">Edit</a>
                      <a href="../../admin/hapus_produk.php?id=<?= $row['id']; ?>" class="mini-btn delete-btn" style="text-decoration:none; display:inline-block;" onclick="return confirm('Yakin hapus produk ini?');">Hapus</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="7" style="text-align:center;">Belum ada data produk.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- 2. PESANAN MASUK -->
      <section class="inventory-panel" id="pesanan-masuk" style="margin-bottom: 0;">
        <div class="panel-head">
          <div>
            <h2>Pesanan Masuk</h2>
            <p>Pantau transaksi pelanggan dan perbarui status pengiriman.</p>
          </div>
        </div>

        <div class="table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>No. Order</th>
                <th>Pelanggan</th>
                <th>Total Bayar</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Ubah Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($query_orders && $query_orders->num_rows > 0): ?>
                <?php while ($ord = $query_orders->fetch_assoc()): ?>
                  <tr>
                    <td><strong><?= htmlspecialchars($ord['order_number']); ?></strong></td>
                    <td><?= htmlspecialchars($ord['customer_name']); ?></td>
                    <td>Rp<?= number_format($ord['total_amount'], 0, ',', '.'); ?></td>
                    <td><?= strtoupper(htmlspecialchars($ord['payment_method'])); ?></td>
                    <td><?= strtoupper(htmlspecialchars($ord['status'])); ?></td>
                    <td>
                      <form action="../../admin/update_status_order.php" method="POST" style="display:flex; gap:6px;">
                        <input type="hidden" name="order_id" value="<?= $ord['id']; ?>" />
                        <select name="status" style="padding:6px 8px; border-radius:8px; border:1px solid #dfe7f1;">
                          <option value="pending" <?= $ord['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                          <option value="paid" <?= $ord['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                          <option value="processing" <?= $ord['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                          <option value="shipped" <?= $ord['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                          <option value="completed" <?= $ord['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                          <option value="cancelled" <?= $ord['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status" class="mini-btn edit-btn">Simpan</button>
                      </form>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="6" style="text-align:center;">Belum ada pesanan masuk.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- 3. KAMPANYE PROMOSI -->
      <section class="inventory-panel" id="kampanye-promosi">
        <div class="panel-head">
          <div>
            <h2>Kampanye Promosi</h2>
            <p>Buat dan kelola kode voucher diskon Ventraka.</p>
          </div>
        </div>

        <form action="../../admin/proses_tambah_promo.php" method="POST">
          <div class="toolbar" style="flex-wrap: wrap; justify-content: flex-start;">
            <input type="text" name="code" placeholder="Kode Promo (misal: HEMAT20)" required />
            <input type="text" name="name" placeholder="Nama Kampanye" required />
            <select name="discount_type" required>
              <option value="percentage">Persentase (%)</option>
              <option value="fixed">Potongan Tetap (Rp)</option>
            </select>
            <input type="number" name="discount_value" placeholder="Nilai Diskon" required />
            <input type="number" name="min_purchase" placeholder="Min. Belanja (Rp)" value="0" required />
            <input type="datetime-local" name="starts_at" required />
            <input type="datetime-local" name="ends_at" required />
            <button type="submit" name="tambah_promo" class="primary-btn">+ Buat Promo</button>
          </div>
        </form>

        <div class="table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama Kampanye</th>
                <th>Diskon</th>
                <th>Min. Belanja</th>
                <th>Berlaku Sampai</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($query_promos && $query_promos->num_rows > 0): ?>
                <?php while ($prm = $query_promos->fetch_assoc()): ?>
                  <tr>
                    <td><strong><?= htmlspecialchars($prm['code']); ?></strong></td>
                    <td><?= htmlspecialchars($prm['name'] ?? '-'); ?></td>
                    <td>
                      <?= $prm['discount_type'] == 'percentage'
                          ? $prm['discount_value'] . '%'
                          : 'Rp' . number_format($prm['discount_value'], 0, ',', '.'); ?>
                    </td>
                    <td>Rp<?= number_format($prm['min_purchase'], 0, ',', '.'); ?></td>
                    <td><?= htmlspecialchars($prm['ends_at']); ?></td>
                    <td>
                      <a href="../../admin/hapus_promo.php?id=<?= $prm['id']; ?>" class="mini-btn delete-btn" style="text-decoration:none; display:inline-block;" onclick="return confirm('Hapus promo ini?');">Hapus</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="6" style="text-align:center;">Belum ada kampanye promo.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>

    <script src="../JS/script.js"></script>

  </body>
</html>