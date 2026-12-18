/**
 * File        : assets/js/clock.js
 * Deskripsi   : Skrip JavaScript untuk menampilkan tanggal dan jam sekarang
 *               secara real-time (diperbarui setiap 1 detik) pada header SIMASET.
 */

(function () {
    'use strict';

    // Nama hari dan bulan singkat dalam bahasa Indonesia
    const daftarHari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const daftarBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /**
     * Menambahkan awalan nol pada angka satu digit (misalnya 7 -> "07").
     *
     * @param {number} nilai Angka jam, menit, detik, atau tanggal.
     * @returns {string} String dua digit.
     */
    function padDuaDigit(nilai) {
        return String(nilai).padStart(2, '0');
    }

    /**
     * Menentukan label zona waktu Indonesia berdasarkan offset perangkat pengguna.
     *
     * @param {Date} waktu Objek Date saat ini.
     * @returns {string} Label zona waktu (WIB, WITA, WIT, atau kosong).
     */
    function getLabelZonaWaktu(waktu) {
        const offset = waktu.getTimezoneOffset();
        if (offset === -420) {
            return 'WIB';
        }
        if (offset === -480) {
            return 'WITA';
        }
        if (offset === -540) {
            return 'WIT';
        }
        return '';
    }

    /**
     * Memperbarui elemen tanggal dan jam real-time di DOM.
     */
    function perbaruiJamSekarang() {
        const elemenTanggal = document.getElementById('simaset-clock-date');
        const elemenWaktu   = document.getElementById('simaset-clock-time');

        if (!elemenTanggal || !elemenWaktu) {
            return;
        }

        const sekarang = new Date();
        const hari     = daftarHari[sekarang.getDay()];
        const tanggal  = padDuaDigit(sekarang.getDate());
        const bulan    = daftarBulan[sekarang.getMonth()];
        const tahun    = sekarang.getFullYear();

        const jam   = padDuaDigit(sekarang.getHours());
        const menit = padDuaDigit(sekarang.getMinutes());
        const detik = padDuaDigit(sekarang.getSeconds());
        const zona  = getLabelZonaWaktu(sekarang);

        elemenTanggal.textContent = hari + ', ' + tanggal + ' ' + bulan + ' ' + tahun;
        elemenWaktu.textContent   = jam + ':' + menit + ':' + detik + (zona ? ' ' + zona : '');
    }

    // Jalankan segera saat halaman siap lalu perbarui setiap 1000 milidetik (1 detik)
    perbaruiJamSekarang();
    setInterval(perbaruiJamSekarang, 1000);
})();
