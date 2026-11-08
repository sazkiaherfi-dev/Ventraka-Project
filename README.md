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
   git clone [link-repository-github-kalian]
   ```

2. **Pindahkan ke Folder Server Lokal**
   Pindahkan folder proyek `Ventraka` ke dalam direktori server Anda:
   * Jika menggunakan **XAMPP**: Pindahkan ke `C:/xampp/htdocs/`
   * Jika menggunakan **Laragon**: Pindahkan ke `C:/laragon/www/`

3. **Konfigurasi Database (MySQL)**
   * Buka panel kontrol server lokal Anda (misal: XAMPP Control Panel) dan jalankan **Apache** serta **MySQL**.
   * Buka browser dan akses `http://localhost/phpmyadmin`.
   * Buat database baru dengan nama `ventraka_db` (atau sesuai nama di file koneksi PHP Anda).
   * Import file database yang telah disediakan (misalnya `database.sql`) ke dalam database yang baru dibuat. File ini berisi 4 tabel utama: `users`, `products`, `orders`, dan `promotions`.

4. **Jalankan Aplikasi**
   Buka browser dan akses URL berikut:
   ```
   http://localhost/Ventraka-Project (Sementara)
   ```

## Pembagian Tugas Anggota Kelompok

Proyek ini disusun dan dikembangkan oleh:

| Nama Lengkap | NIM | Peran & Tugas yang Dikerjakan |
| :--- | :--- | :--- |
| **Shakila Rafifah Isda Putri** | `2510101018` | *(tugas: Front-end developer, UI/UX, Quality Assurance )* |
| **Sazkia Herfi Sakinah** | `2510101033` | *(tugas: Back-end developer, PHP Logic,perancangan database, CRUD Produk)* |

---
*Dibuat untuk memenuhi tugas mata kuliah Sistem Pemrograman Web*  
**Dosen Pengampu:** Master Edison Siregar, S.T., M.Kom.  
**Universitas Pradita - Information Technology 2026**
