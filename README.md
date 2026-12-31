# Arkana Marketplace

**Arkana Marketplace** adalah platform e-commerce multi-toko (multi-vendor marketplace) berbasis **Laravel 12**, **Tailwind CSS**, dan **Alpine.js** yang dirancang untuk menghubungkan **Pembeli (Buyer)**, **Penjual (Seller)**, dan **Administrator (Admin)** dalam satu ekosistem transaksi yang aman, cepat, dan modern.

---

## Fitur Utama

### Pembeli (Buyer) & Etalase Publik
- **Beranda & Katalog Modern:** Banner promosi, jelajah kategori, voucher aktif (salin satu klik), produk terlaris, toko pilihan, filter multi-kriteria (kategori, rentang harga, rating minimum, stok tersedia), sorting nyata, dan pagination.
- **Pencarian Multi-Hasil:** Pencarian produk berdasarkan nama, deskripsi, kategori, maupun nama toko dengan sorting dan pagination.
- **Halaman Produk & Toko Publik (`/stores/{slug}`):** Detail spesifikasi, berat, stok riil, ringkasan distribusi rating (1–5 bintang), produk serupa, serta halaman profil toko resmi.
- **Wishlist & Keranjang Persisten (Database):** Tersimpan di database (`wishlists` & `cart_items`), dikelompokkan per toko, dengan validasi stok & tracker gratis ongkir (minimal Rp 500.000).
- **Checkout & Pembayaran:** Formulir alamat pengiriman, pilihan kurir (Reguler / Ekspres / Instan), penerapan kode voucher diskon secara real-time, pilihan pembayaran lokal (**Transfer Bank VA**, **E-Wallet QRIS**, **COD**) serta dukungan opsional **Stripe Checkout + Webhook**.
- **Pelacakan Pesanan & Invoice:** Timeline status 5 tahap, konfirmasi pembayaran simulasi, pembatalan transaksional (mengembalikan stok otomatis), konfirmasi pesanan diterima, cetak/simpan invoice, dan **ulasan pembeli terverifikasi**.

### Penjual (Seller Center)
- **Dashboard Analitik Riil:** Total pendapatan toko, jumlah unit terjual, status toko aktual, peringatan stok menipis, dan daftar pesanan masuk terbaru.
- **Manajemen Toko & Produk:** Pengaturan profil & logo toko (terlindungi `StorePolicy` dari IDOR), CRUD produk dengan harga aman, manajemen stok, upload gambar aman (tanpa SVG), serta status moderasi admin.
- **Pemenuhan Pesanan (Order Fulfillment):** Kelola pesanan masuk per item toko, input nomor resi pengiriman, dan ubah status menjadi dikirim yang tersinkronisasi otomatis ke pesanan pembeli.

### Administrator (Admin Control Panel)
- **Dashboard Platform:** Total GMV, statistik pesanan aktif, jumlah buyer/seller/toko, antrean moderasi produk, serta distribusi produk per kategori.
- **Moderasi Produk:** Setujui, tolak (dengan alasan penolakan), tandai sebagai produk unggulan, atau hapus produk.
- **Manajemen Pesanan, Pengguna, Kategori & Voucher:** Ubah status pesanan & resi, kelola peran dan aktivasi akun pengguna, CRUD kategori, serta buat/nonaktifkan kode voucher promo.

---

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- PHP `>= 8.2` (ekstensi `pdo_sqlite` / `pdo_mysql`, `mbstring`, `gd`, `xml`, `curl`)
- Composer `>= 2.x`
- Node.js `>= 20.x` & npm

### Langkah Setup
```bash
# 1. Salin environment config
cp .env.example .env

# 2. Instal dependensi PHP & JavaScript
composer install
npm install

# 3. Generate application key & storage symlink
php artisan key:generate
php artisan storage:link

# 4. Siapkan database SQLite (atau atur DB_CONNECTION=mysql di .env)
touch database/database.sqlite

# 5. Jalankan migrasi & data demo
php artisan migrate:fresh --seed

# 6. Build aset frontend
npm run build

# 7. Jalankan server pengembangan
php artisan serve
```

### Akun Demo (Setelah Seeding)
Semua akun demo menggunakan kata sandi: `password`

| Peran | Email | Password |
|---|---|---|
| **Admin** | `admin@example.com` | `password` |
| **Seller 1** (Arkana Tech Official) | `seller@example.com` | `password` |
| **Seller 2** (Nusantara Style & Sport) | `fashion@example.com` | `password` |
| **Buyer** | `buyer@example.com` | `password` |

**Kode Voucher Promo Demo:** `ARKANA10` (Diskon 10%, min. Rp 100.000) & `HEMAT50K` (Potongan Rp 50.000, min. Rp 300.000).

---

## Menjalankan Pengujian Otomatis

```bash
php artisan test
```
