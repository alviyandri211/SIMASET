<?php
/**
 * File        : index.php
 * Deskripsi   : Halaman utama aplikasi SIMASET yang menampilkan seluruh data
 *               tabel pengguna dan tabel produk dalam tampilan Bootstrap 5
 *               responsif lengkap dengan logo Universitas IPWIJA, jam sekarang
 *               real-time, serta notifikasi & konfirmasi hapus SweetAlert2.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Pengguna.php';
require_once __DIR__ . '/classes/Produk.php';

// Inisialisasi daftar data dan pesan error koneksi jika terjadi kendala database
$daftarPengguna = [];
$daftarProduk   = [];
$dbError        = null;

try {
    // Membuka koneksi PDO ke db_simaset dan mengambil seluruh data kedua tabel
    $database      = new Database();
    $pdo           = $database->getConnection();
    $penggunaModel = new Pengguna($pdo);
    $produkModel   = new Produk($pdo);

    $daftarPengguna = $penggunaModel->getAll();
    $daftarProduk   = $produkModel->getAll();
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

// Mengambil pesan flash satu kali pakai untuk ditampilkan lewat SweetAlert2
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMASET - Universitas IPWIJA</title>
    <link rel="icon" type="image/png" href="assets/img/logo-ipwija.png">
    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (CDN) untuk ikon antarmuka -->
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
                    <span class="d-block brand-subtitle">Universitas IPWIJA &middot; Sistem Manajemen Multi-Tabel</span>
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
        <?php if ($dbError !== null): ?>
            <!-- Peringatan jika koneksi database bermasalah -->
            <div class="alert alert-danger shadow-sm border-0 rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Kesalahan Koneksi:</strong> <?= e($dbError) ?>
            </div>
        <?php endif; ?>

        <!-- Ringkasan Jumlah Data -->
        <section class="row g-3 mb-4">
            <div class="col-12 col-sm-6">
                <div class="card stat-card stat-card-pengguna h-100">
                    <div class="card-body d-flex align-items-center justify-content-between gap-3 py-3 px-4">
                        <div>
                            <div class="text-muted small fw-medium">Total Data Pengguna</div>
                            <div class="fs-3 fw-bold text-ipwija mb-0"><?= count($daftarPengguna) ?></div>
                        </div>
                        <div class="stat-icon stat-icon-pengguna">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <div class="card stat-card stat-card-produk h-100">
                    <div class="card-body d-flex align-items-center justify-content-between gap-3 py-3 px-4">
                        <div>
                            <div class="text-muted small fw-medium">Total Data Produk</div>
                            <div class="fs-3 fw-bold text-success mb-0"><?= count($daftarProduk) ?></div>
                        </div>
                        <div class="stat-icon stat-icon-produk">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bagian 1: Tabel Data Pengguna -->
        <section class="card card-simaset mb-4">
            <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-lines-fill fs-5 text-ipwija"></i>
                    <div>
                        <h2 class="h5 mb-0 fw-bold text-ipwija">Daftar Pengguna</h2>
                        <small class="text-muted">Kelola data pengguna terdaftar pada tabel <code>pengguna</code></small>
                    </div>
                </div>
                <a href="create_pengguna.php" class="btn btn-ipwija btn-sm px-3 py-2 rounded-3">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Pengguna
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-simaset align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4" style="width: 90px;">ID</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Email</th>
                                <th scope="col" class="text-center pe-4" style="width: 190px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftarPengguna)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Tidak ada data pengguna.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftarPengguna as $pengguna): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge-id">#<?= e($pengguna['id_pengguna']) ?></span>
                                        </td>
                                        <td class="fw-medium"><?= e($pengguna['nama']) ?></td>
                                        <td><?= e($pengguna['email']) ?></td>
                                        <td class="text-center pe-4 text-nowrap">
                                            <a
                                                href="update_pengguna.php?id=<?= e($pengguna['id_pengguna']) ?>"
                                                class="btn btn-warning btn-sm me-1 rounded-2"
                                            >
                                                <i class="bi bi-pencil-square me-1"></i>Ubah
                                            </a>
                                            <button
                                                type="button"
                                                class="btn btn-danger btn-sm btn-hapus rounded-2"
                                                data-table="pengguna"
                                                data-id="<?= e($pengguna['id_pengguna']) ?>"
                                                data-label="<?= e($pengguna['nama']) ?>"
                                            >
                                                <i class="bi bi-trash me-1"></i>Hapus
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Bagian 2: Tabel Data Produk -->
        <section class="card card-simaset">
            <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-box-seam fs-5 text-success"></i>
                    <div>
                        <h2 class="h5 mb-0 fw-bold text-success">Daftar Produk</h2>
                        <small class="text-muted">Kelola katalog harga dan stok pada tabel <code>produk</code></small>
                    </div>
                </div>
                <a href="create_produk.php" class="btn btn-success btn-sm px-3 py-2 rounded-3">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Produk
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-simaset align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4" style="width: 90px;">ID</th>
                                <th scope="col">Nama Produk</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Stok</th>
                                <th scope="col" class="text-center pe-4" style="width: 190px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftarProduk)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Tidak ada data produk.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftarProduk as $produk): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge-id">#<?= e($produk['id_produk']) ?></span>
                                        </td>
                                        <td class="fw-medium"><?= e($produk['nama_produk']) ?></td>
                                        <td class="text-nowrap fw-semibold text-success"><?= e(formatRupiah((int) $produk['harga'])) ?></td>
                                        <td>
                                            <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">
                                                <?= e($produk['stok']) ?>
                                            </span>
                                        </td>
                                        <td class="text-center pe-4 text-nowrap">
                                            <a
                                                href="update_produk.php?id=<?= e($produk['id_produk']) ?>"
                                                class="btn btn-warning btn-sm me-1 rounded-2"
                                            >
                                                <i class="bi bi-pencil-square me-1"></i>Ubah
                                            </a>
                                            <button
                                                type="button"
                                                class="btn btn-danger btn-sm btn-hapus rounded-2"
                                                data-table="produk"
                                                data-id="<?= e($produk['id_produk']) ?>"
                                                data-label="<?= e($produk['nama_produk']) ?>"
                                            >
                                                <i class="bi bi-trash me-1"></i>Hapus
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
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
    <script>
        /**
         * Menangani klik tombol Hapus pada tabel Pengguna maupun Produk
         * dengan menampilkan dialog konfirmasi SweetAlert2 sebelum mengarahkan ke delete.php.
         */
        document.querySelectorAll('.btn-hapus').forEach(function (button) {
            button.addEventListener('click', function () {
                const table = this.getAttribute('data-table');
                const id    = this.getAttribute('data-id');
                const label = this.getAttribute('data-label') || 'data ini';

                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: 'Apakah Anda yakin ingin menghapus data ' + table + ' "' + label + '"?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        window.location.href = 'delete.php?table=' + encodeURIComponent(table) + '&id=' + encodeURIComponent(id);
                    }
                });
            });
        });

        <?php if ($flash !== null): ?>
        /**
         * Menampilkan notifikasi SweetAlert2 berdasarkan pesan flash dari session.
         */
        Swal.fire({
            icon: <?= json_encode($flash['icon'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            title: <?= json_encode($flash['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            text: <?= json_encode($flash['text'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            confirmButtonText: 'OK'
        });
        <?php elseif ($dbError !== null): ?>
        /**
         * Menampilkan notifikasi error SweetAlert2 apabila koneksi database gagal.
         */
        Swal.fire({
            icon: 'error',
            title: 'Koneksi Gagal',
            text: <?= json_encode($dbError, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            confirmButtonText: 'OK'
        });
        <?php endif; ?>
    </script>
</body>
</html>
