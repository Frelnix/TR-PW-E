<?php

class JadwalPraktik
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT j.*, d.nama_dokter, d.spesialisasi
                FROM jadwal_praktik j
                JOIN dokter d ON j.id_dokter = d.id_dokter
                ORDER BY j.hari, j.jam_mulai";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT j.*, d.nama_dokter
                FROM jadwal_praktik j
                JOIN dokter d ON j.id_dokter = d.id_dokter
                WHERE j.id_jadwal = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByHari($hari)
    {
        $sql = "SELECT j.*, d.nama_dokter
                FROM jadwal_praktik j
                JOIN dokter d ON j.id_dokter = d.id_dokter
                WHERE j.hari = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$hari]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambah($id_dokter, $hari, $jam_mulai, $jam_selesai, $kuota)
    {
        $sql = "INSERT INTO jadwal_praktik
                (id_dokter, hari, jam_mulai, jam_selesai, kuota_harian)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id_dokter, $hari, $jam_mulai, $jam_selesai, $kuota]);
        return $this->pdo->lastInsertId();
    }

    public function edit($id, $id_dokter, $hari, $jam_mulai, $jam_selesai, $kuota)
    {
        $sql = "UPDATE jadwal_praktik
                SET id_dokter = ?, hari = ?, jam_mulai = ?,
                    jam_selesai = ?, kuota_harian = ?
                WHERE id_jadwal = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id_dokter, $hari, $jam_mulai, $jam_selesai, $kuota, $id]);
    }

    public function hapus($id)
    {
        $sql = "DELETE FROM jadwal_praktik WHERE id_jadwal = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}