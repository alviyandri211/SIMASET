<?php
/**
 * File        : update_produk.php
 * Deskripsi   : Halaman form dan pemrosesan pembaruan data produk berdasarkan
 *               parameter GET ?id=... dengan validasi angka bulat >= 0 dan SweetAlert2.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Produk.php';

// Validasi parameter ID dari query string (?id=...)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id <= 0) {
    setFlash('error', 'Data Tidak Ditemukan', 'Parameter ID produk tidak valid.');
    redirect('index.php');
}

try {
    $database    = new Database();
    $pdo         = $database->getConnection();
    $produkModel = new Produk($pdo);

    // Pastikan data produk dengan ID tersebut benar-benar tersedia di database
    $produkData = $produkModel->getById($id);
    if ($produkData === null) {
        setFlash('error', 'Data Tidak Ditemukan', 'Data produk dengan ID ' . $id . ' tidak ditemukan.');
        redirect('index.php');
    }
} catch (Throwable $e) {
    setFlash('error', 'Kesalahan Sistem', $e->getMessage());
    redirect('index.php');
}

// Nilai awal form diambil dari data tersimpan di database
$namaProduk = (string) $produkData['nama_produk'];
$harga      = (string) $produkData['harga'];
$stok       = (string) $produkData['stok'];
$errors     = [];

// Memproses perubahan data saat form dikirim dengan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = trim((string) ($_POST['nama_produk'] ?? ''));
    $harga      = trim((string) ($_POST['harga'] ?? ''));
    $stok       = trim((string) ($_POST['stok'] ?? ''));

    // Jalankan validasi sisi server untuk seluruh field produk
    $errors = $produkModel->validate([
        'nama_produk' => $namaProduk,
        'harga'       => $harga,
        'stok'        => $stok,
    ]);

    // Simpan perubahan ke database hanya jika seluruh validasi lolos
    if (empty($errors)) {
        $result = $produkModel->update($id, $namaProduk, (int) $harga, (int) $stok);

        if ($result['success']) {
            setFlash('success', 'Berhasil', $result['message']);
            redirect('index.php');
        }

        $errors[] = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Produk - SIMASET Universitas IPWIJA</title>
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
                    <span class="d-block brand-subtitle">Universitas IPWIJA &middot; Ubah Data Produk</span>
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
                <div class="card card-simaset form-card-produk">
                    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                        <h1 class="h5 mb-0 fw-bold text-success">
                            <i class="bi bi-pencil-square me-2"></i>Form Ubah Produk
                        </h1>
                        <span class="badge-id">ID #<?= e($id) ?></span>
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

                        <!-- Atribut novalidate memastikan pengujian validasi server & SweetAlert2 berjalan penuh -->
                        <form method="POST" action="update_produk.php?id=<?= e($id) ?>" novalidate>
                            <div class="mb-3">
                                <label for="nama_produk" class="form-label fw-medium">Nama Produk <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nama_produk"
                                    name="nama_produk"
                                    value="<?= e($namaProduk) ?>"
                                    placeholder="Masukkan nama produk"
                                    autocomplete="off"
                                >
                                <div class="form-text">Wajib diisi, maksimal 100 karakter (boleh huruf dan angka).</div>
                            </div>

                            <div class="mb-3">
                                <label for="harga" class="form-label fw-medium">Harga (Rp) <span class="text-danger">*</span></label>
                                <!-- Menggunakan type="text" inputmode="numeric" agar input teks/negatif divalidasi penuh oleh server -->
                                <input
                                    type="text"
                                    inputmode="numeric"
                                    class="form-control"
                                    id="harga"
                                    name="harga"
                                    value="<?= e($harga) ?>"
                                    placeholder="Contoh: 15000"
                                    autocomplete="off"
                                >
                                <div class="form-text">Masukkan angka bulat minimal 0 tanpa titik atau koma.</div>
                            </div>

                            <div class="mb-4">
                                <label for="stok" class="form-label fw-medium">Stok <span class="text-danger">*</span></label>
                                <!-- Menggunakan type="text" inputmode="numeric" agar input teks/negatif divalidasi penuh oleh server -->
                                <input
                                    type="text"
                                    inputmode="numeric"
                                    class="form-control"
                                    id="stok"
                                    name="stok"
                                    value="<?= e($stok) ?>"
                                    placeholder="Contoh: 25"
                                    autocomplete="off"
                                >
                                <div class="form-text">Masukkan angka bulat minimal 0.</div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 justify-content-end">
                                <a href="index.php" class="btn btn-outline-secondary px-4 rounded-3">Batal</a>
                                <button type="submit" class="btn btn-success px-4 rounded-3">
                                    <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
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
             * Menampilkan notifikasi error SweetAlert2 ketika validasi atau pembaruan gagal.
             */
            Swal.fire({
                icon: 'error',
                title: 'Gagal Memperbarui Produk',
                html: <?= json_encode(implode('<br>', array_map('e', $errors)), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                confirmButtonText: 'OK'
            });
        </script>
    <?php endif; ?>
</body>
</html>
