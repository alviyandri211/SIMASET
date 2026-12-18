<?php
/**
 * File        : create_pengguna.php
 * Deskripsi   : Halaman form dan pemrosesan penambahan data pengguna baru
 *               dengan validasi sisi server, PDO Prepared Statements, dan SweetAlert2.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Pengguna.php';

// Nilai awal input form agar isian tetap terjaga saat terjadi error validasi
$nama   = '';
$email  = '';
$errors = [];

// Memproses pengiriman form saat metode HTTP adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    try {
        $database      = new Database();
        $pdo           = $database->getConnection();
        $penggunaModel = new Pengguna($pdo);

        // Jalankan validasi input di sisi server
        $errors = $penggunaModel->validate([
            'nama'  => $nama,
            'email' => $email,
        ]);

        // Simpan ke database hanya jika seluruh validasi lolos
        if (empty($errors)) {
            $result = $penggunaModel->create($nama, $email);

            if ($result['success']) {
                setFlash('success', 'Berhasil', $result['message']);
                redirect('index.php');
            }

            // Simpan pesan gagal (misalnya email duplikat) untuk ditampilkan di form & SweetAlert2
            $errors[] = $result['message'];
        }
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna - SIMASET Universitas IPWIJA</title>
    <link rel="icon" type="image/png" href="assets/img/logo-ipwija.png">
    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Stylesheet kustom tema Universitas IPWIJA -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigasi Utama dengan Logo Universitas IPWIJA dan Jam Sekarang -->
    <nav class="navbar navbar-dark navbar-ipwija py-3 mb-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a class="navbar-brand d-flex align-items-center gap-3 m-0 text-decoration-none" href="index.php">
                <span class="logo-ipwija-wrap">
                    <img src="assets/img/logo-ipwija.png" alt="Logo Universitas IPWIJA" class="logo-ipwija-img">
                </span>
                <span>
                    <span class="d-block brand-title text-white">SIMASET</span>
                    <span class="d-block brand-subtitle">Universitas IPWIJA &middot; Tambah Data Pengguna</span>
                </span>
            </a>

            <!-- Widget Jam Sekarang Real-Time -->
            <div class="clock-widget" aria-label="Jam sekarang">
                <div id="simaset-clock-date" class="clock-date">Memuat tanggal...</div>
                <div class="clock-time-row">
                    <span class="clock-dot" aria-hidden="true"></span>
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <span id="simaset-clock-time">--:--:--</span>
                </div>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card card-simaset form-card-pengguna">
                    <div class="card-header py-3 px-4">
                        <h1 class="h5 mb-0 fw-bold text-ipwija">
                            <i class="bi bi-person-plus-fill me-2"></i>Form Tambah Pengguna
                        </h1>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($errors)): ?>
                            <!-- Daftar pesan kesalahan validasi sisi server -->
                            <div class="alert alert-danger border-0 rounded-3" role="alert">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= e($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <!-- Atribut novalidate memastikan seluruh validasi diproses konsisten oleh server -->
                        <form method="POST" action="create_pengguna.php" novalidate>
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-medium">Nama <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nama"
                                    name="nama"
                                    value="<?= e($nama) ?>"
                                    placeholder="Masukkan nama lengkap pengguna"
                                    autocomplete="off"
                                >
                                <div class="form-text">Wajib diisi, maksimal 100 karakter.</div>
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    value="<?= e($email) ?>"
                                    placeholder="contoh@domain.com"
                                    autocomplete="off"
                                >
                                <div class="form-text">Gunakan format email yang valid dan belum terdaftar.</div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 justify-content-end">
                                <a href="index.php" class="btn btn-outline-secondary px-4 rounded-3">Batal</a>
                                <button type="submit" class="btn btn-ipwija px-4 rounded-3">
                                    <i class="bi bi-check-circle me-1"></i>Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Ringkas -->
    <footer class="footer-simaset py-3 mt-auto">
        <div class="container text-center">
            SIMASET &middot; Universitas IPWIJA
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Skrip Jam Sekarang Real-Time -->
    <script src="assets/js/clock.js"></script>
    <?php if (!empty($errors)): ?>
        <script>
            /**
             * Menampilkan notifikasi error SweetAlert2 ketika validasi atau penyimpanan gagal.
             */
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan Pengguna',
                html: <?= json_encode(implode('<br>', array_map('e', $errors)), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                confirmButtonText: 'OK'
            });
        </script>
    <?php endif; ?>
</body>
</html>
