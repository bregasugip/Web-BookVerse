# 📚 Bookverse - Marketplace Toko Buku Online Modern

<p align="center">
  <img src="public/logo.png" alt="Bookverse Logo" width="150" style="border-radius: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);"/>
</p>

<p align="center">
  <strong>Tugas Akhir Mata Kuliah Web Programming</strong><br>
  Sebuah platform E-Commerce (Marketplace) Buku berbasis web yang responsif, dinamis, dan terstruktur dengan arsitektur multi-role.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-v12.0-red?style=for-the-badge&logo=laravel" alt="Laravel 12">
  <img src="https://img.shields.io/badge/Tailwind_CSS-v3.0+-blue?style=for-the-badge&logo=tailwind-css" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/PHP-v8.2+-purple?style=for-the-badge&logo=php" alt="PHP 8.2">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License">
</p>

---

## 📖 Deskripsi Proyek

**Bookverse** adalah aplikasi marketplace toko buku online yang dirancang untuk mempertemukan penulis/penerbit (Seller) dengan pembaca (Buyer), serta dikelola secara terpusat oleh Administrator (Admin). Aplikasi ini dibangun menggunakan framework **Laravel 12** dan **Tailwind CSS** untuk menyajikan antarmuka modern, berkinerja tinggi, dan ramah pengguna (user-friendly).

Proyek ini dibuat untuk memenuhi tugas akhir mata kuliah **Web Programming** dengan menerapkan praktik terbaik pengembangan aplikasi web (Clean Code, MVC Architecture, Database Seeding, Route Middleware, dan Security Practices).

---

## 🛠️ Fitur Utama Aplikasi

### 👨‍💼 1. Panel Administrator (Admin)
*   **Dashboard Finansial & Penjualan**: Statistik total transaksi, total pengguna, total buku terjual, dan nominal sirkulasi uang di platform.
*   **Manajemen Pengguna (User Management)**: Melihat, mengedit, dan mengelola akun terdaftar (Admin, Seller, Buyer).
*   **Manajemen Kategori Buku**: Membuat, memperbarui, dan menghapus kategori buku yang tersedia di katalog.
*   **Manajemen Buku & Transaksi**: Memantau seluruh daftar buku yang diunggah seller dan status pemesanan (Order) di sistem.
*   **Pengaturan Sistem**: Konfigurasi parameter platform secara dinamis.

### 🏪 2. Panel Penjual (Seller)
*   **Dashboard Performa Toko**: Menampilkan performa toko secara ringkas.
*   **Profil Toko (Store Profile)**: Mengelola detail toko seperti nama toko, nomor telepon, alamat, dan status verifikasi.
*   **Manajemen Inventori Buku (CRUD)**:
    *   Menambahkan buku baru (judul, deskripsi, harga, diskon promo, cover buku, stok).
    *   Mengedit detail informasi buku.
    *   Menghapus buku dari toko pribadi.

### 🛒 3. Fitur Pembeli (Buyer)
*   **Katalog Interaktif**: Telusuri buku dengan fitur pencarian instan, paginasi, filter kategori, dan rentang harga.
*   **Detail Produk Dinamis**: Informasi detail buku, diskon promo, rating, review, dan informasi stok.
*   **Sistem Keranjang Belanja (Shopping Cart)**:
    *   Menambah/mengurangi kuantitas secara interaktif.
    *   Penghitungan otomatis subtotal dan total harga.
    *   Validasi stok buku saat menambah item.
*   **Checkout & Pembayaran**: Proses pemesanan buku terintegrasi dengan simulasi invoice pembayaran.
*   **Riwayat Pemesanan**: Lacak status pesanan secara real-time dari Dashboard Buyer.

---

## ⚙️ Spesifikasi Teknologi (Tech Stack)

*   **Backend Framework**: [Laravel 12.x](https://laravel.com/)
*   **Language**: PHP >= 8.2
*   **Frontend Library**: Tailwind CSS & Alpine.js
*   **Authentication**: Laravel Breeze
*   **Database**: MySQL / MariaDB
*   **Icons**: [Lucide Icons](https://lucide.dev/) (via `blade-lucide-icons`)
*   **Package Manager**: Composer (PHP) & NPM (JS/CSS)

---

## 🚀 Petunjuk Instalasi Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek Bookverse di komputer lokal Anda:

### 1. Prasyarat (Prerequisites)
Pastikan Anda sudah menginstal:
*   PHP >= 8.2
*   Composer
*   Node.js & NPM
*   MySQL Database Server (misal melalui XAMPP/Laragon)

### 2. Kloning Repositori
```bash
git clone https://github.com/haidarparras/BookStore.git
cd BookStore
```

### 3. Instal Dependensi Backend
```bash
composer install
```

### 4. Instal & Compile Dependensi Frontend
```bash
npm install
npm run build
```

### 5. Konfigurasi Environment File
Salin file `.env.example` menjadi `.env`:
```bash
copy .env.example .env
```
Buka file `.env` di text editor Anda, lalu sesuaikan koneksi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookverse
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Generate Application Key
```bash
php artisan key:generate
```

### 7. Migrasi Database dan Seed Data Awal
Jalankan migrasi tabel beserta data awal (users, categories, books) untuk pengujian:
```bash
php artisan migrate --seed
```

### 8. Jalankan Local Server
Jalankan server Laravel dan Vite secara bersamaan:
```bash
# Jalankan Laravel Development Server
php artisan serve

# Di terminal baru, jalankan Vite untuk aset frontend
npm run dev
```
Aplikasi kini dapat diakses melalui browser di alamat: `http://localhost:8000`

---

## 🔑 Akun Demo Pengujian

Setelah menjalankan database seeder (`--seed`), Anda dapat menggunakan kredensial berikut untuk menguji masing-masing role:

| Role | Email | Password | Kegunaan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@bookverse.com` | `password` | Mengelola kategori, user, dan dashboard sistem |
| **Seller (Penjual)** | `seller1@bookverse.com` | `password` | Mengunggah buku baru dan memantau stok toko |
| **Buyer (Pembeli)** | `buyer1@bookverse.com` | `password` | Mencari buku, checkout, & melacak pesanan |

---

## 📂 Struktur Direktori Utama

```text
bookverse/
├── app/
│   ├── Http/Controllers/    # Logika bisnis aplikasi (Admin, Seller, Buyer, Cart, Checkout)
│   ├── Http/Middleware/     # Proteksi akses berdasarkan Role (RoleMiddleware)
│   └── Models/              # Representasi tabel database (Book, User, Cart, Order, dll)
├── database/
│   ├── migrations/          # Schema rancangan tabel database
│   └── seeders/             # Data awal untuk testing (Users, Books, Categories)
├── resources/
│   ├── views/               # Template Blade (Antarmuka pengguna)
│   └── css/app.css          # Styling kustom Tailwind CSS
├── routes/
│   ├── web.php              # Rute utama aplikasi web
│   └── auth.php             # Rute otentikasi (Breeze)
└── tailwind.config.js       # Konfigurasi Tailwind CSS
```

---

## 📝 Lisensi
Proyek ini dilisensikan di bawah **[MIT License](LICENSE)**. Bebas dikembangkan dan dimodifikasi untuk kepentingan edukasi/akademik.
