<?php

class Dokter
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql  = "SELECT * FROM dokter";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql  = "SELECT * FROM dokter WHERE id_dokter = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($nama, $spesialisasi, $no_telepon)
    {
        $sql  = "INSERT INTO dokter (nama_dokter, spesialisasi, no_telepon)
                 VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nama, $spesialisasi, $no_telepon]);
        return $this->pdo->lastInsertId();
    }

    public function edit($id, $nama, $spesialisasi, $no_telepon)
    {
        $sql  = "UPDATE dokter
                 SET nama_dokter = ?, spesialisasi = ?, no_telepon = ?
                 WHERE id_dokter = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nama, $spesialisasi, $no_telepon, $id]);
    }

    public function hapus($id)
    {
        $sql  = "DELETE FROM dokter WHERE id_dokter = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}