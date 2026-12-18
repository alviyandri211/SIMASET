<?php
/**
 * File        : includes/helpers.php
 * Deskripsi   : Kumpulan fungsi helper global untuk sanitasi XSS, manajemen
 *               pesan flash SweetAlert2 berbasis session, redirect HTTP,
 *               serta pemformatan nilai Rupiah.
 */

declare(strict_types=1);

// Memulai session PHP jika belum berjalan agar fitur pesan flash dapat digunakan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Melakukan sanitasi string untuk mencegah serangan Cross-Site Scripting (XSS)
 * sebelum ditampilkan ke dokumen HTML.
 *
 * @param mixed $value Nilai yang akan ditampilkan ke HTML.
 * @return string String yang aman untuk dirender di HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Menyimpan pesan notifikasi sementara (flash message) ke dalam session
 * untuk ditampilkan satu kali melalui SweetAlert2 pada halaman tujuan.
 *
 * @param string $icon  Jenis ikon SweetAlert2 ('success', 'error', 'warning', 'info').
 * @param string $title Judul dialog notifikasi.
 * @param string $text  Isi pesan notifikasi.
 * @return void
 */
function setFlash(string $icon, string $title, string $text): void
{
    $_SESSION['flash'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text,
    ];
}

/**
 * Mengambil pesan flash dari session lalu langsung menghapusnya
 * agar tidak muncul berulang saat halaman dimuat ulang.
 *
 * @return array{icon: string, title: string, text: string}|null Data pesan flash atau null jika tidak ada.
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Mengalihkan browser ke URL tujuan dan segera menghentikan eksekusi skrip.
 *
 * @param string $url Alamat halaman tujuan redirect.
 * @return never
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Memformat angka bulat menjadi format mata uang Rupiah Indonesia.
 *
 * @param int $nominal Nilai nominal harga dalam satuan Rupiah.
 * @return string Nominal terformat, contoh: "Rp 15.000".
 */
function formatRupiah(int $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}
