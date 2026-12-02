<?php

class Pasien
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM pasien");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE id_pasien = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByNik($nik)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pasien WHERE nik = ?");
        $stmt->execute([$nik]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($nik, $nama, $no_telepon, $alamat, $tanggal_lahir, $jk)
    {

        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            return "NIK harus 16 digit angka!";
        }

        if (!preg_match('/^08[0-9]{8,12}$/', $no_telepon)) {
            return "Nomor telepon tidak valid!";
        }

        $cek = $this->getByNik($nik);
        if ($cek) {
            return "NIK sudah terdaftar!";
        }

        $sql = "INSERT INTO pasien
                (nik, nama_pasien, no_telepon, alamat, tanggal_lahir, jenis_kelamin)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nik, $nama, $no_telepon, $alamat, $tanggal_lahir, $jk]);

        return $this->pdo->lastInsertId(); 
    }

    public function edit($id, $nama, $no_telepon, $alamat, $tanggal_lahir, $jk)
    {
        $sql = "UPDATE pasien
                SET nama_pasien = ?, no_telepon = ?, alamat = ?,
                    tanggal_lahir = ?, jenis_kelamin = ?
                WHERE id_pasien = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nama, $no_telepon, $alamat, $tanggal_lahir, $jk, $id]);
    }

    public function hapus($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM pasien WHERE id_pasien = ?");
        return $stmt->execute([$id]);
    }
}