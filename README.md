# Ventraka: Integrated E-Commerce & Digital Marketing Management System

## Deskripsi Aplikasi

**Ventraka** adalah sebuah platform berbasis web yang mengintegrasikan sistem penjualan produk online (e-commerce) dengan modul manajemen pemasaran digital dalam satu wadah terpadu. Aplikasi ini dibangun untuk membantu pelaku usaha dan tim pemasaran agar dapat mengelola data produk, transaksi penjualan, pesanan masuk, serta kampanye promosi secara lebih efisien dan responsif. Sistem ini memfasilitasi dua sisi pengguna, yaitu Pelanggan (Customer) dan Pengelola Usaha (Admin/Seller).

## Daftar Fitur

Aplikasi Ventraka memiliki fitur-fitur utama yang terbagi untuk Pelanggan dan Admin:

**Fitur Umum:**
* **Autentikasi Aman:** Pendaftaran dan proses masuk (Login/Register) dengan sistem manajemen sesi (*session management*) dan keamanan enkripsi kata sandi menggunakan `password_hash()`.

**Fitur Pelanggan (Customer):**
* **Katalog Produk:** Menjelajahi daftar produk yang tersedia untuk dibeli.
* **Pemesanan Interaktif:** Melakukan pemesanan dengan kalkulasi total harga yang berjalan secara otomatis (*real-time*).
* **Klaim Promo/Diskon:** Menggunakan kode promo pemasaran yang valid untuk mendapatkan potongan harga secara langsung saat pemesanan.

**Fitur Admin/Seller:**
* **Manajemen Produk (CRUD):** Menambahkan (*Create*), melihat (*Read*), mengubah (*Update*), dan menghapus (*Delete*) data produk, termasuk stok dan gambar.
* **Manajemen Pesanan:** Memantau pesanan yang masuk dan memperbarui status pembayaran/pengiriman pelanggan.
* **Manajemen Kampanye Pemasaran:** Mengatur kode promo diskon dan membatalkan promosi yang sudah tidak berlaku.

## Teknologi yang Digunakan

Aplikasi ini dibangun secara mandiri (*full-stack native*) tanpa menggunakan *framework*, dengan tujuan memenuhi kriteria teknis operasional dan keamanan data:
* **Frontend:** HTML5 Semantik, CSS3 Murni (Responsif dengan Media Queries), dan JavaScript Native (Manipulasi DOM & Validasi Form).
* **Backend:** Native PHP (Logika transaksi & Manajemen Sesi).
* **Database:** MySQL (Relasi tabel menggunakan *Primary Key* dan *Foreign Key*).
* **Keamanan:** Prepared Statements (Mencegah SQL Injection), Sanitasi Input, dan Hashing Password.

## Cara Instalasi & Menjalankan Aplikasi Secara Lokal

Karena aplikasi ini menggunakan Native PHP dan MySQL, ikuti langkah-langkah berikut menggunakan lokal server seperti **XAMPP**, **MAMP**, atau **Laragon**:

1. **Clone atau Unduh Repository**
   Buka terminal dan jalankan perintah berikut, atau unduh sebagai ZIP:
   ```bash
   git clone https://github.com/sazkiaherfi-dev/Ventraka-Project.git
   ```

2. **Pindahkan ke Folder Server Lokal**
   Pindahkan folder proyek `Ventraka` ke dalam direktori server Anda:
   * Jika menggunakan **XAMPP**: Pindahkan ke `C:/xampp/htdocs/`
   * Jika menggunakan **Laragon**: Pindahkan ke `C:/laragon/www/`

3. **Konfigurasi Database (MySQL/MariaDB)**
   * Jalankan **Apache** dan **MySQL** dari XAMPP.
   * Import `database.sql` melalui phpMyAdmin. Skrip membuat database `ventraka_db` dan tabel `users`, `products`, `promotions`, `orders`, dan `order_items`.
   * Koneksi memakai PDO. Nilai bawaan untuk XAMPP: host `127.0.0.1`, database `ventraka_db`, user `root`, kata sandi kosong. Atur environment variable `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` bila konfigurasi Anda berbeda.
   * Daftarkan akun lewat endpoint register, lalu jadikan admin melalui phpMyAdmin (ganti alamat email):
     ```sql
     UPDATE users SET role = 'admin' WHERE email = 'admin@contoh.com';
     ```

4. **Jalankan Aplikasi**
   Buka browser dan akses URL berikut:
   ```
   http://localhost/Ventraka-Project/
   ```

## Backend API

Semua endpoint mengembalikan JSON. Untuk request bertipe JSON, kirim header `Content-Type: application/json`. Login membuat sesi PHP; endpoint bertanda **Admin** memerlukan sesi ber-role admin.

| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| `POST` | `auth/register.php` | Daftar customer (`name`, `email`, `password`, opsional `phone`) |
| `POST` | `auth/login.php` | Login dan membuat sesi |
| `POST` | `auth/logout.php` | Mengakhiri sesi |
| `GET` | `api/products.php` | Katalog; mendukung `q`, `category`, `page`, dan `limit` |
| `POST` | `api/promotions.php` | Validasi promo (`code`, `subtotal`) |
| `GET`, `POST` | `api/orders.php` | Lihat pesanan sendiri atau checkout (`items`, `shipping_address`, `courier`, `payment_method`, opsional `promo_code`) |
| `GET`, `POST`, `PUT`, `DELETE` | `api/admin/products.php` | **Admin:** kelola produk |
| `GET`, `POST`, `PUT`, `DELETE` | `api/admin/promotions.php` | **Admin:** kelola promo |
| `GET`, `PATCH` | `api/admin/orders.php` | **Admin:** pantau pesanan dan ubah status berurutan |

Nilai `courier` checkout: `ventraka_express`, `jne_regular`, atau `sicepat`. Nilai `payment_method`: `virtual_account`, `e_wallet`, atau `cod`. Harga, diskon, dan stok selalu dihitung/diambil ulang di server; pembuatan order mengunci stok dan menyimpan order beserta item dalam satu transaksi database.

## Pembagian Tugas Anggota Kelompok

Proyek ini disusun dan dikembangkan oleh:

| Nama Lengkap | NIM | Peran & Tugas yang Dikerjakan |
| :--- | :--- | :--- |
| **Shakila Rafifah Isda Putri** | `2510101018` | * Front-end developer, UI/UX, Quality Assurance * |
| **Sazkia Herfi Sakinah** | `2510101033` | * Back-end developer, PHP Logic, perancangan database * |

---
*Dibuat untuk memenuhi tugas mata kuliah Sistem Pemrograman Web*  
**Dosen Pengampu:** Master Edison Siregar, S.T., M.Kom.  
**Universitas Pradita - Information Technology 2026**
