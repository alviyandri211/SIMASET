<?php
/**
 * File        : config/Database.php
 * Deskripsi   : Class Database untuk mengelola koneksi PDO ke database MySQL
 *               db_simaset secara aman menggunakan Prepared Statements murni.
 */

declare(strict_types=1);

/**
 * Class Database
 * Menyediakan objek koneksi PDO tunggal yang telah dikonfigurasi
 * dengan mode error exception dan emulasi prepare dinonaktifkan.
 */
class Database
{
    /** @var string Host server database MySQL */
    private string $host = 'localhost';

    /** @var string Nama database target */
    private string $dbName = 'db_simaset';

    /** @var string Username database MySQL */
    private string $username = 'root';

    /** @var string Password database MySQL (kosong untuk konfigurasi XAMPP standar) */
    private string $password = '';

    /** @var string Charset koneksi database */
    private string $charset = 'utf8mb4';

    /** @var PDO|null Menyimpan instance koneksi PDO yang aktif */
    private ?PDO $connection = null;

    /**
     * Membuka atau mengembalikan koneksi PDO ke database db_simaset.
     *
     * @return PDO Instance PDO yang siap digunakan untuk query CRUD.
     * @throws RuntimeException Jika koneksi ke server database gagal.
     */
    public function getConnection(): PDO
    {
        // Gunakan kembali koneksi yang sudah dibuat agar tidak boros sumber daya
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        // Susun DSN (Data Source Name) lengkap dengan charset utf8mb4
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $this->host,
            $this->dbName,
            $this->charset
        );

        // Opsi keamanan dan perilaku PDO sesuai spesifikasi
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            // Hindari menampilkan kredensial atau detail sensitif langsung ke browser
            throw new RuntimeException('Gagal terhubung ke database db_simaset. Pastikan layanan MySQL aktif.', 0, $e);
        }

        return $this->connection;
    }
}
