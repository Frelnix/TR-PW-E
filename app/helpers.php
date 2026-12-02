<?php

/**
 *Format tanggal dari database dari '2026-11-29' menjadi '29 November 2026'
 */
function formatTanggalIndo($tanggal) {
    if (empty($tanggal)) return "-";
    
    $bulanIndo = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $pecah = explode('-', date('Y-m-d', strtotime($tanggal)));
    $tahun = $pecah[0];
    $bulan = (int)$pecah[1];
    $hari  = (int)$pecah[2];
    
    return $hari . ' ' . $bulanIndo[$bulan] . ' ' . $tahun;
}

/**
 * Konversi nama hari dari Inggris (PHP) ke Indonesia (Database).
 * Contoh: 'Monday' menjadi 'Senin'
 */
function getHariIndo($tanggal) {
    $hariInggris = date('l', strtotime($tanggal));
    $mapping = [
        'Sunday'    => 'Minggu',
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu'
    ];
    return $mapping[$hariInggris] ?? $hariInggris;
}

/**
 * Bersihkan input dari user.
 */
function bersihkanInput($data) {
    if ($data === null) return '';
    $data = trim($data);              // Hapus spasi di awal/akhir
    $data = stripslashes($data);      // Hapus backslash (\)
    $data = htmlspecialchars($data);  // Ubah < > menjadi &lt; &gt; agar script mati
    return $data;
}

/**
 * Hitung umur dari tanggal lahir.
 */
function hitungUmur($tanggal_lahir) {
    if (empty($tanggal_lahir)) return 0;
    $lahir = new DateTime($tanggal_lahir);
    $hariIni = new DateTime();
    $umur = $hariIni->diff($lahir);
    return $umur->y; // Ambil tahunnya saja
}

/**
 * Helper untuk mengirim respon JSON (Khusus API routesServices).
 * Supaya kita tidak perlu nulis header dan json_encode berulang-ulang.
 */
function kirimJson($status, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'status'  => $status,
        'message' => $message,
        'data'    => $data
    ]);
    exit;
}