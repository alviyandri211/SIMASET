<?php
/**
 * File        : delete.php
 * Deskripsi   : Skrip endpoint untuk menghapus satu baris data dari tabel
 *               pengguna atau produk berdasarkan parameter ?table=...&id=...
 *               dengan whitelist tabel, validasi ID, dan Prepared Statements.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Pengguna.php';
require_once __DIR__ . '/classes/Produk.php';

// Daftar whitelist nama tabel yang diizinkan untuk operasi hapus
$allowedTables = ['pengguna', 'produk'];

// Ambil dan validasi parameter table dan id dari query string
$table = isset($_GET['table']) ? trim((string) $_GET['table']) : '';
$id    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Tolak permintaan apabila parameter table tidak ada di whitelist atau ID tidak valid
if (!in_array($table, $allowedTables, true) || $id === false || $id === null || $id <= 0) {
    setFlash(
        'error',
        'Permintaan Tidak Valid',
        'Parameter tabel atau ID tidak valid. Penghapusan dibatalkan.'
    );
    redirect('index.php');
}

try {
    // Membuka koneksi PDO ke database db_simaset
    $database = new Database();
    $pdo      = $database->getConnection();

    // Memilih model yang sesuai dengan whitelist tabel dan menjalankan operasi hapus
    if ($table === 'pengguna') {
        $model   = new Pengguna($pdo);
        $deleted = $model->delete($id);
    } else {
        $model   = new Produk($pdo);
        $deleted = $model->delete($id);
    }

    // Menetapkan notifikasi SweetAlert2 sesuai hasil penghapusan
    if ($deleted) {
        setFlash(
            'success',
            'Berhasil Dihapus',
            'Data ' . $table . ' dengan ID ' . $id . ' berhasil dihapus.'
        );
    } else {
        setFlash(
            'error',
            'Data Tidak Ditemukan',
            'Data ' . $table . ' dengan ID ' . $id . ' tidak ditemukan atau sudah terhapus.'
        );
    }
} catch (Throwable $e) {
    setFlash(
        'error',
        'Gagal Menghapus Data',
        'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
    );
}

// Kembali ke halaman utama index.php untuk menampilkan notifikasi SweetAlert2
redirect('index.php');
