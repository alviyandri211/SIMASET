<?php
/**
 * File        : classes/Produk.php
 * Deskripsi   : Class model Produk untuk mengelola validasi dan seluruh
 *               operasi CRUD pada tabel produk menggunakan PDO Prepared Statements.
 */

declare(strict_types=1);

/**
 * Class Produk
 * Menangani operasi baca, validasi, tambah, ubah, dan hapus data produk.
 */
class Produk
{
    /** @var PDO Koneksi PDO ke database db_simaset */
    private PDO $pdo;

    /** @var int Batas maksimum nilai tipe INT bertanda di MySQL */
    private const MAX_INT = 2147483647;

    /**
     * Konstruktor class Produk.
     *
     * @param PDO $pdo Instance koneksi PDO aktif.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Mengambil seluruh data produk yang tersimpan, diurutkan berdasarkan ID.
     *
     * @return array<int, array<string, mixed>> Daftar seluruh baris produk.
     */
    public function getAll(): array
    {
        $sql = 'SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Mengambil satu data produk berdasarkan id_produk.
     *
     * @param int $id ID produk yang dicari.
     * @return array<string, mixed>|null Data produk jika ditemukan, atau null jika tidak ada.
     */
    public function getById(int $id): ?array
    {
        $sql = 'SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = :id LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Memvalidasi data input form produk di sisi server.
     * Memastikan nama produk terisi (maks 100 karakter) serta harga dan stok
     * berupa bilangan bulat valid bernilai minimal 0 dan tidak melebihi MAX_INT.
     *
     * @param array<string, mixed> $data Data input mentah (nama_produk, harga, stok).
     * @return array<int, string> Daftar pesan kesalahan validasi (kosong jika seluruh input valid).
     */
    public function validate(array $data): array
    {
        $errors = [];

        $namaProduk = trim((string) ($data['nama_produk'] ?? ''));
        $hargaRaw   = trim((string) ($data['harga'] ?? ''));
        $stokRaw    = trim((string) ($data['stok'] ?? ''));

        // Validasi nama produk: wajib diisi dan maksimal 100 karakter
        if ($namaProduk === '') {
            $errors[] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($namaProduk, 'UTF-8') > 100) {
            $errors[] = 'Nama produk maksimal 100 karakter.';
        }

        // Validasi harga: wajib angka bulat valid (>= 0)
        if ($hargaRaw === '') {
            $errors[] = 'Harga produk wajib diisi.';
        } else {
            $hargaValid = filter_var($hargaRaw, FILTER_VALIDATE_INT);
            if ($hargaValid === false) {
                $errors[] = 'Harga produk harus berupa angka bulat yang valid (contoh: 10000).';
            } elseif ($hargaValid < 0) {
                $errors[] = 'Harga produk tidak boleh bernilai negatif (minimal 0).';
            } elseif ($hargaValid > self::MAX_INT) {
                $errors[] = 'Harga produk melebihi batas maksimum (2.147.483.647).';
            }
        }

        // Validasi stok: wajib angka bulat valid (>= 0)
        if ($stokRaw === '') {
            $errors[] = 'Stok produk wajib diisi.';
        } else {
            $stokValid = filter_var($stokRaw, FILTER_VALIDATE_INT);
            if ($stokValid === false) {
                $errors[] = 'Stok produk harus berupa angka bulat yang valid (contoh: 10).';
            } elseif ($stokValid < 0) {
                $errors[] = 'Stok produk tidak boleh bernilai negatif (minimal 0).';
            } elseif ($stokValid > self::MAX_INT) {
                $errors[] = 'Stok produk melebihi batas maksimum (2.147.483.647).';
            }
        }

        return $errors;
    }

    /**
     * Menyimpan data produk baru ke tabel produk dengan Prepared Statement.
     *
     * @param string $namaProduk Nama produk.
     * @param int    $harga      Harga satuan produk (>= 0).
     * @param int    $stok       Jumlah stok tersedia (>= 0).
     * @return array{success: bool, message: string} Status keberhasilan dan pesan hasil operasi.
     */
    public function create(string $namaProduk, int $harga, int $stok): array
    {
        $sql = 'INSERT INTO produk (nama_produk, harga, stok) VALUES (:nama_produk, :harga, :stok)';

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':nama_produk', trim($namaProduk), PDO::PARAM_STR);
            $stmt->bindValue(':harga', $harga, PDO::PARAM_INT);
            $stmt->bindValue(':stok', $stok, PDO::PARAM_INT);
            $stmt->execute();

            return [
                'success' => true,
                'message' => 'Data produk berhasil ditambahkan.',
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data produk.',
            ];
        }
    }

    /**
     * Memperbarui data produk yang sudah ada berdasarkan id_produk.
     *
     * @param int    $id         ID produk yang akan diperbarui.
     * @param string $namaProduk Nama produk baru.
     * @param int    $harga      Harga produk baru (>= 0).
     * @param int    $stok       Stok produk baru (>= 0).
     * @return array{success: bool, message: string} Status keberhasilan dan pesan hasil operasi.
     */
    public function update(int $id, string $namaProduk, int $harga, int $stok): array
    {
        $sql = 'UPDATE produk SET nama_produk = :nama_produk, harga = :harga, stok = :stok WHERE id_produk = :id';

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':nama_produk', trim($namaProduk), PDO::PARAM_STR);
            $stmt->bindValue(':harga', $harga, PDO::PARAM_INT);
            $stmt->bindValue(':stok', $stok, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return [
                'success' => true,
                'message' => 'Data produk berhasil diperbarui.',
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data produk.',
            ];
        }
    }

    /**
     * Menghapus satu data produk berdasarkan id_produk.
     *
     * @param int $id ID produk yang akan dihapus.
     * @return bool True jika ada baris yang terhapus, false jika ID tidak ditemukan.
     */
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM produk WHERE id_produk = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
