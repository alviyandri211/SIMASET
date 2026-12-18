-- ============================================================================
-- File        : simaset.sql
-- Deskripsi   : Skrip DDL pembuatan database db_simaset beserta tabel
--               pengguna dan produk untuk aplikasi SIMASET
--               (Sistem Manajemen Multi-Tabel Sederhana).
-- ============================================================================

-- Membuat database db_simaset jika belum tersedia dengan charset utf8mb4
CREATE DATABASE IF NOT EXISTS `db_simaset`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Memilih database db_simaset sebagai database aktif
USE `db_simaset`;

-- ============================================================================
-- Tabel: pengguna
-- Menyimpan data pengguna dengan email bersifat unik (UNIQUE).
-- ============================================================================
CREATE TABLE IF NOT EXISTS `pengguna` (
    `id_pengguna` INT PRIMARY KEY AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Tabel: produk
-- Menyimpan data produk beserta harga dan jumlah stok.
-- ============================================================================
CREATE TABLE IF NOT EXISTS `produk` (
    `id_produk` INT PRIMARY KEY AUTO_INCREMENT,
    `nama_produk` VARCHAR(100) NOT NULL,
    `harga` INT NOT NULL,
    `stok` INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
