<?php

class Reservasi
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT r.*, p.nama_pasien, p.no_telepon,
                       d.nama_dokter, j.hari, j.jam_mulai
                FROM reservasi r
                JOIN pasien p          ON r.id_pasien = p.id_pasien
                JOIN jadwal_praktik j  ON r.id_jadwal = j.id_jadwal
                JOIN dokter d          ON j.id_dokter = d.id_dokter
                ORDER BY r.tanggal_reservasi DESC, r.nomor_antrean ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT r.*, p.nama_pasien, p.nik, p.no_telepon,
                       d.nama_dokter, j.hari, j.jam_mulai, j.jam_selesai
                FROM reservasi r
                JOIN pasien p          ON r.id_pasien = p.id_pasien
                JOIN jadwal_praktik j  ON r.id_jadwal = j.id_jadwal
                JOIN dokter d          ON j.id_dokter = d.id_dokter
                WHERE r.id_reservasi = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByJadwalTanggal($id_jadwal, $tanggal)
    {
        $sql = "SELECT r.*, p.nama_pasien
                FROM reservasi r
                JOIN pasien p ON r.id_pasien = p.id_pasien
                WHERE r.id_jadwal = ? AND r.tanggal_reservasi = ?
                ORDER BY r.nomor_antrean ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id_jadwal, $tanggal]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cekSisaKuota($id_jadwal, $tanggal)
    {
        // Ambil kuota dari jadwal
        $stmt = $this->pdo->prepare(
            "SELECT kuota_harian FROM jadwal_praktik WHERE id_jadwal = ?"
        );
        $stmt->execute([$id_jadwal]);
        $jadwal = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$jadwal) {
            return 0;
        }

        // Hitung yang sudah reservasi (yang tidak batal)
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) AS total FROM reservasi
             WHERE id_jadwal = ? AND tanggal_reservasi = ? AND status != 'batal'"
        );
        $stmt->execute([$id_jadwal, $tanggal]);
        $terpakai = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        return $jadwal['kuota_harian'] - $terpakai;
    }

    public function buatReservasi($id_jadwal, $id_pasien, $tanggal)
    {
        $sisa = $this->cekSisaKuota($id_jadwal, $tanggal);
        if ($sisa <= 0) {
            return "Maaf, kuota harian sudah penuh.";
        }

        // Cek pasien sudah reservasi di jadwal + tanggal yang sama atau belum
        $stmt = $this->pdo->prepare(
            "SELECT * FROM reservasi
             WHERE id_jadwal = ? AND id_pasien = ? AND tanggal_reservasi = ?
             AND status != 'batal'"
        );
        $stmt->execute([$id_jadwal, $id_pasien, $tanggal]);
        if ($stmt->fetch()) {
            return "Pasien sudah reservasi di tanggal ini.";
        }

        // Ambil nomor antrean berikutnya (nomor terakhir + 1)
        $stmt = $this->pdo->prepare(
            "SELECT MAX(nomor_antrean) AS terakhir FROM reservasi
             WHERE id_jadwal = ? AND tanggal_reservasi = ?"
        );
        $stmt->execute([$id_jadwal, $tanggal]);
        $row   = $stmt->fetch(PDO::FETCH_ASSOC);
        $nomor = ($row['terakhir'] == null) ? 1 : $row['terakhir'] + 1;

        // Simpan reservasi
        $stmt = $this->pdo->prepare(
            "INSERT INTO reservasi
             (id_jadwal, id_pasien, tanggal_reservasi, nomor_antrean, status)
             VALUES (?, ?, ?, ?, 'menunggu')"
        );
        $stmt->execute([$id_jadwal, $id_pasien, $tanggal, $nomor]);

        return $this->pdo->lastInsertId();
    }

    public function ubahStatus($id_reservasi, $status)
    {
        $daftar_status = ['menunggu', 'dipanggil', 'selesai', 'batal'];
        if (!in_array($status, $daftar_status)) {
            return "Status tidak valid.";
        }

        $stmt = $this->pdo->prepare(
            "UPDATE reservasi SET status = ? WHERE id_reservasi = ?"
        );
        return $stmt->execute([$status, $id_reservasi]);
    }

    // Tandai pasien selesai diperiksa
    public function selesaiDiperiksa($id_reservasi)
    {
        return $this->ubahStatus($id_reservasi, 'selesai');
    }

    public function batalkan($id_reservasi)
    {
        return $this->ubahStatus($id_reservasi, 'batal');
    }
}