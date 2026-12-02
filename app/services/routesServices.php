<?php

// Atur header untuk JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Biar aman kalau diakses dari localhost

require '../../config/koneksi.php';

require '../helpers.php';

require '../models/Dokter.php';
require '../models/JadwalPraktik.php';
require '../models/Pasien.php';
require '../models/Reservasi.php';

// INISIALISASI MODEL
$dokterModel    = new Dokter($pdo);
$jadwalModel    = new JadwalPraktik($pdo);
$pasienModel    = new Pasien($pdo);
$reservasiModel = new Reservasi($pdo);

// Ambil parameter 'action' dari URL
$action = isset($_GET['action']) ? $_GET['action'] : '';

// ROUTING: Pilih aksi berdasarkan parameter
switch ($action) {

    //Ambil semua jadwal dokter
    case 'get_jadwal':
        $dataJadwal = $jadwalModel->getAll();
        kirimJson('success', 'Data jadwal berhasil diambil', $dataJadwal);
        break;

    //Cek sisa kuota 
    case 'cek_kuota':
        $id_jadwal = isset($_GET['id_jadwal']) ? (int)$_GET['id_jadwal'] : 0;
        $tanggal   = isset($_GET['tanggal']) ? bersihkanInput($_GET['tanggal']) : '';

        if ($id_jadwal == 0 || empty($tanggal)) {
            kirimJson('error', 'Parameter id_jadwal dan tanggal wajib diisi');
        }

        $sisa = $reservasiModel->cekSisaKuota($id_jadwal, $tanggal);
        
        kirimJson('success', 'Sisa kuota berhasil dihitung', [
            'id_jadwal'  => $id_jadwal,
            'tanggal'    => $tanggal,
            'sisa_kuota' => $sisa
        ]);
        break;

    //Buat Reservasi Baru
    case 'buat_reservasi':
        // cari & bersihkan input
        $id_jadwal = isset($_POST['id_jadwal']) ? (int)$_POST['id_jadwal'] : 0;
        $tanggal   = isset($_POST['tanggal']) ? bersihkanInput($_POST['tanggal']) : '';
        $nik       = isset($_POST['nik']) ? bersihkanInput($_POST['nik']) : '';
        $nama      = isset($_POST['nama']) ? bersihkanInput($_POST['nama']) : '';
        $telepon   = isset($_POST['no_telepon']) ? bersihkanInput($_POST['no_telepon']) : '';

        if ($id_jadwal == 0 || empty($tanggal) || empty($nik) || empty($nama)) {
            kirimJson('error', 'Data form tidak lengkap. Pastikan jadwal, tanggal, NIK, dan nama terisi.');
        }

        // validasi: Pasien dengan NIK ini sudah ada atau belum?
        $pasien = $pasienModel->getByNik($nik);

        if ($pasien) {
            // jika sudah ada, pakai ID yang lama
            $id_pasien = $pasien['id_pasien'];
        } else {
            // jika belum ada, daftarkan sebagai pasien baru
            $hasilDaftar = $pasienModel->tambah($nik, $nama, $telepon, "", "", "L");
            
            // Cek apakah pendaftaran gagal
            if (!is_numeric($hasilDaftar)) {
                kirimJson('error', "Gagal mendaftarkan pasien: " . $hasilDaftar);
            }
            $id_pasien = $hasilDaftar;
        }

        // Proses buat reservasi
        $hasilReservasi = $reservasiModel->buatReservasi($id_jadwal, $id_pasien, $tanggal);

        if (is_numeric($hasilReservasi)) {
            // Sukses : Ambil data lengkapnya untuk ditampilkan di kartu
            $dataReservasi = $reservasiModel->getById($hasilReservasi);
            
            // Tambahkan format tanggal indo agar JS tinggal pakai
            $dataReservasi['tanggal_indo'] = formatTanggalIndo($dataReservasi['tanggal_reservasi']);
            
            kirimJson('success', 'Reservasi berhasil dibuat', $dataReservasi);
        } else {
            kirimJson('error', $hasilReservasi);
        }
        break;

    // 4. Tandai Selesai Diperiksa (dipanggil dari dashboard dokter/admin)
    case 'selesai_reservasi':
        $id_reservasi = isset($_POST['id_reservasi']) ? (int)$_POST['id_reservasi'] : 0;

        if ($id_reservasi == 0) {
            kirimJson('error', 'ID Reservasi tidak valid');
        }

        $selesai = $reservasiModel->selesaiDiperiksa($id_reservasi);
        
        if ($selesai) {
            kirimJson('success', 'Status berhasil diubah menjadi selesai');
        } else {
            kirimJson('error', 'Gagal mengubah status reservasi');
        }
        break;

    // 5. Ambil Detail Reservasi (untuk halaman cetak kartu)
    case 'get_detail':
        $id_reservasi = isset($_GET['id_reservasi']) ? (int)$_GET['id_reservasi'] : 0;
        $detail = $reservasiModel->getById($id_reservasi);
        
        if ($detail) {
            $detail['tanggal_indo'] = formatTanggalIndo($detail['tanggal_reservasi']);
            
            kirimJson('success', 'Data ditemukan', $detail);
        } else {
            kirimJson('error', 'Data reservasi tidak ditemukan');
        }
        break;


    default:
        kirimJson('error', 'Action tidak dikenali atau tidak ditemukan');
        break;
}