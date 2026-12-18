# SIMASET — Sistem Manajemen Multi-Tabel Sederhana

Aplikasi web CRUD multi-tabel (`pengguna` dan `produk`) berbasis **PHP Native 8+ (OOP)**, **MySQL/MariaDB (PDO Prepared Statements)**, **Bootstrap 5**, dan **SweetAlert2** dengan tema **Universitas IPWIJA**.

## Fitur Utama
- **Manajemen Data Pengguna (`pengguna`)**: Tambah, tampil, ubah, dan hapus data pengguna dengan validasi nama, format email (`FILTER_VALIDATE_EMAIL`), serta penanganan email duplikat (`UNIQUE`).
- **Manajemen Data Produk (`produk`)**: Tambah, tampil, ubah, dan hapus data produk dengan format harga Rupiah (`Rp`) serta validasi bilangan bulat `>= 0` untuk harga dan stok.
- **Keamanan**:
  - Koneksi database PDO dengan `PDO::ATTR_EMULATE_PREPARES => false` dan Prepared Statements pada seluruh query CRUD (anti SQL Injection).
  - Sanitasi output HTML dengan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` melalui helper `e()` (anti XSS).
  - Whitelist nama tabel pada endpoint `delete.php`.
- **Antarmuka**:
  - Bootstrap 5 responsif bertema Universitas IPWIJA (logo & jam digital real-time).
  - Notifikasi sukses/gagal dan konfirmasi hapus menggunakan SweetAlert2.

## Struktur Proyek
```text
simaset/
├── assets/
│   ├── css/style.css
│   ├── img/logo-ipwija.png
│   └── js/clock.js
├── classes/
│   ├── Pengguna.php
│   └── Produk.php
├── config/
│   └── Database.php
├── includes/
│   └── helpers.php
├── create_pengguna.php
├── create_produk.php
├── delete.php
├── index.php
├── README.md
├── simaset.sql
├── update_pengguna.php
└── update_produk.php
```

## Cara Menjalankan di XAMPP Lokal
1. Salin folder proyek ke `C:\xampp\htdocs\simaset`.
2. Nyalakan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Impor file `simaset.sql` ke MySQL/phpMyAdmin untuk membuat database `db_simaset` beserta tabel `pengguna` dan `produk`.
4. Sesuaikan konfigurasi koneksi di `config/Database.php` bila perlu (default: host `localhost`, database `db_simaset`, user `root`, password kosong).
5. Buka `http://localhost/simaset/` di browser.
