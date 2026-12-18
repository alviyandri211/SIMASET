<?php
/**
 * File        : classes/Pengguna.php
 * Deskripsi   : Class model Pengguna untuk mengelola validasi dan seluruh
 *               operasi CRUD pada tabel pengguna menggunakan PDO Prepared Statements.
 */

declare(strict_types=1);

/**
 * Class Pengguna
 * Menangani operasi baca, validasi, tambah, ubah, dan hapus data pengguna.
 */
class Pengguna
{
    /** @var PDO Koneksi PDO ke database db_simaset */
    private PDO $pdo;

    /**
     * Konstruktor class Pengguna.
     *
     * @param PDO $pdo Instance koneksi PDO aktif.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Mengambil seluruh data pengguna yang tersimpan, diurutkan berdasarkan ID.
     *
     * @return array<int, array<string, mixed>> Daftar seluruh baris pengguna.
     */
    public function getAll(): array
    {
        $sql = 'SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Mengambil satu data pengguna berdasarkan id_pengguna.
     *
     * @param int $id ID pengguna yang dicari.
     * @return array<string, mixed>|null Data pengguna jika ditemukan, atau null jika tidak ada.
     */
    public function getById(int $id): ?array
    {
        $sql = 'SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = :id LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Memvalidasi data input form pengguna di sisi server.
     *
     * @param array<string, mixed> $data Data input mentah (nama dan email).
     * @return array<int, string> Daftar pesan kesalahan validasi (kosong jika seluruh input valid).
     */
    public function validate(array $data): array
    {
        $errors = [];

        $nama  = trim((string) ($data['nama'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));

        // Validasi nama: wajib diisi dan maksimal 100 karakter
        if ($nama === '') {
            $errors[] = 'Nama pengguna wajib diisi.';
        } elseif (mb_strlen($nama, 'UTF-8') > 100) {
            $errors[] = 'Nama pengguna maksimal 100 karakter.';
        }

        // Validasi email: wajib diisi, maksimal 100 karakter, dan sesuai format email standar
        if ($email === '') {
            $errors[] = 'Email pengguna wajib diisi.';
        } elseif (mb_strlen($email, 'UTF-8') > 100) {
            $errors[] = 'Email pengguna maksimal 100 karakter.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Format email tidak valid (contoh yang benar: nama@domain.com).';
        }

        return $errors;
    }

    /**
     * Menyimpan data pengguna baru ke tabel pengguna dengan Prepared Statement.
     *
     * @param string $nama  Nama lengkap pengguna.
     * @param string $email Alamat email unik pengguna.
     * @return array{success: bool, message: string} Status keberhasilan dan pesan hasil operasi.
     */
    public function create(string $nama, string $email): array
    {
        $sql = 'INSERT INTO pengguna (nama, email) VALUES (:nama, :email)';

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':nama', trim($nama), PDO::PARAM_STR);
            $stmt->bindValue(':email', trim($email), PDO::PARAM_STR);
            $stmt->execute();

            return [
                'success' => true,
                'message' => 'Data pengguna berhasil ditambahkan.',
            ];
        } catch (PDOException $e) {
            // Tangani pelanggaran constraint UNIQUE pada kolom email (MySQL error 1062 / SQLSTATE 23000)
            if ($e->getCode() === '23000' || (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062)) {
                return [
                    'success' => false,
                    'message' => 'Email tersebut sudah terdaftar. Silakan gunakan alamat email lain.',
                ];
            }

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data pengguna.',
            ];
        }
    }

    /**
     * Memperbarui data pengguna yang sudah ada berdasarkan id_pengguna.
     *
     * @param int    $id    ID pengguna yang akan diperbarui.
     * @param string $nama  Nama pengguna baru.
     * @param string $email Alamat email pengguna baru.
     * @return array{success: bool, message: string} Status keberhasilan dan pesan hasil operasi.
     */
    public function update(int $id, string $nama, string $email): array
    {
        $sql = 'UPDATE pengguna SET nama = :nama, email = :email WHERE id_pengguna = :id';

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':nama', trim($nama), PDO::PARAM_STR);
            $stmt->bindValue(':email', trim($email), PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return [
                'success' => true,
                'message' => 'Data pengguna berhasil diperbarui.',
            ];
        } catch (PDOException $e) {
            // Tangani error email duplikat agar pesan tetap ramah bagi admin
            if ($e->getCode() === '23000' || (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062)) {
                return [
                    'success' => false,
                    'message' => 'Email tersebut sudah digunakan oleh pengguna lain. Silakan gunakan email berbeda.',
                ];
            }

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data pengguna.',
            ];
        }
    }

    /**
     * Menghapus satu data pengguna berdasarkan id_pengguna.
     *
     * @param int $id ID pengguna yang akan dihapus.
     * @return bool True jika ada baris yang terhapus, false jika ID tidak ditemukan.
     */
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM pengguna WHERE id_pengguna = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
