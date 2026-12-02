-- ======================================
-- Database Sistem Reservasi Klinik
-- ======================================
CREATE DATABASE IF NOT EXISTS db_klinik;
USE db_klinik;

-- Tabel Dokter
CREATE TABLE dokter (
    id_dokter    INT AUTO_INCREMENT PRIMARY KEY,
    nama_dokter  VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(100) NOT NULL,
    no_telepon   VARCHAR(15)
);

-- Tabel Jadwal Praktik
CREATE TABLE jadwal_praktik (
    id_jadwal    INT AUTO_INCREMENT PRIMARY KEY,
    id_dokter    INT NOT NULL,
    hari         VARCHAR(10) NOT NULL,
    jam_mulai    TIME NOT NULL,
    jam_selesai  TIME NOT NULL,
    kuota_harian INT NOT NULL DEFAULT 10,
    FOREIGN KEY (id_dokter) REFERENCES dokter(id_dokter)
);

-- Tabel Pasien
CREATE TABLE pasien (
    id_pasien     INT AUTO_INCREMENT PRIMARY KEY,
    nik           VARCHAR(16) NOT NULL UNIQUE,
    nama_pasien   VARCHAR(100) NOT NULL,
    no_telepon    VARCHAR(15) NOT NULL,
    alamat        TEXT,
    tanggal_lahir DATE,
    jenis_kelamin CHAR(1)
);

-- Tabel Reservasi
CREATE TABLE reservasi (
    id_reservasi      INT AUTO_INCREMENT PRIMARY KEY,
    id_jadwal         INT NOT NULL,
    id_pasien         INT NOT NULL,
    tanggal_reservasi DATE NOT NULL,
    nomor_antrean     INT NOT NULL,
    status            VARCHAR(20) NOT NULL DEFAULT 'menunggu',
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_jadwal) REFERENCES jadwal_praktik(id_jadwal),
    FOREIGN KEY (id_pasien) REFERENCES pasien(id_pasien)
);