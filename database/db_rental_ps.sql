-- ============================================================
-- Database  : db_rental_ps
-- Sistem    : Sistem Informasi Rental PS
-- DBMS      : MySQL / MariaDB (Laragon)
-- Role user : admin, kasir
-- ============================================================

DROP DATABASE IF EXISTS db_rental_ps;
CREATE DATABASE db_rental_ps
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE db_rental_ps;

-- ------------------------------------------------------------
-- Tabel: users
-- ------------------------------------------------------------
CREATE TABLE users (
  id_user   INT          NOT NULL AUTO_INCREMENT,
  nama      VARCHAR(100) NOT NULL,
  username  VARCHAR(50)  NOT NULL,
  password  VARCHAR(255) NOT NULL,
  role      ENUM('admin','kasir') NOT NULL DEFAULT 'kasir',
  PRIMARY KEY (id_user),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: pelanggan
-- ------------------------------------------------------------
CREATE TABLE pelanggan (
  id_pelanggan INT          NOT NULL AUTO_INCREMENT,
  nama         VARCHAR(100) NOT NULL,
  no_hp        VARCHAR(20)  DEFAULT NULL,
  alamat       TEXT         DEFAULT NULL,
  PRIMARY KEY (id_pelanggan)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: ps
-- ------------------------------------------------------------
CREATE TABLE ps (
  id_ps         INT           NOT NULL AUTO_INCREMENT,
  kode_ps       VARCHAR(20)   NOT NULL,
  tipe          ENUM('PS3','PS4','PS5') NOT NULL,
  tarif_per_jam DECIMAL(10,2) NOT NULL,
  status        ENUM('tersedia','dipakai','servis') NOT NULL DEFAULT 'tersedia',
  PRIMARY KEY (id_ps),
  UNIQUE KEY uq_ps_kode (kode_ps)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: transaksi
-- ------------------------------------------------------------
CREATE TABLE transaksi (
  id_transaksi      INT           NOT NULL AUTO_INCREMENT,
  id_user           INT           NOT NULL,
  id_pelanggan      INT           NOT NULL,
  id_ps             INT           NOT NULL,
  tanggal_transaksi DATE          NOT NULL,
  waktu_mulai       DATETIME      NOT NULL,
  waktu_selesai     DATETIME      DEFAULT NULL,
  durasi_menit      INT           DEFAULT 0,
  total_bayar       DECIMAL(12,2) DEFAULT 0.00,
  metode_bayar      VARCHAR(30)   DEFAULT NULL,
  status_bayar      VARCHAR(20)   NOT NULL DEFAULT 'belum lunas',
  PRIMARY KEY (id_transaksi),
  KEY idx_transaksi_tanggal (tanggal_transaksi),
  KEY idx_transaksi_user (id_user),
  KEY idx_transaksi_pelanggan (id_pelanggan),
  KEY idx_transaksi_ps (id_ps),
  CONSTRAINT fk_transaksi_user
    FOREIGN KEY (id_user) REFERENCES users (id_user)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transaksi_pelanggan
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan (id_pelanggan)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transaksi_ps
    FOREIGN KEY (id_ps) REFERENCES ps (id_ps)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: laporan_keuangan
-- ------------------------------------------------------------
CREATE TABLE laporan_keuangan (
  id_laporan        INT           NOT NULL AUTO_INCREMENT,
  id_user           INT           NOT NULL,
  tanggal_laporan   DATE          NOT NULL,
  periode_awal      DATE          NOT NULL,
  periode_akhir     DATE          NOT NULL,
  total_transaksi   INT           NOT NULL DEFAULT 0,
  total_pendapatan  DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id_laporan),
  KEY idx_laporan_user (id_user),
  CONSTRAINT fk_laporan_user
    FOREIGN KEY (id_user) REFERENCES users (id_user)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: detail_laporan
-- ------------------------------------------------------------
CREATE TABLE detail_laporan (
  id_detail    INT NOT NULL AUTO_INCREMENT,
  id_laporan   INT NOT NULL,
  id_transaksi INT NOT NULL,
  PRIMARY KEY (id_detail),
  UNIQUE KEY uq_detail (id_laporan, id_transaksi),
  KEY idx_detail_transaksi (id_transaksi),
  CONSTRAINT fk_detail_laporan
    FOREIGN KEY (id_laporan) REFERENCES laporan_keuangan (id_laporan)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_transaksi
    FOREIGN KEY (id_transaksi) REFERENCES transaksi (id_transaksi)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- DATA DUMMY
-- Password semua user: password  (tersimpan dalam bentuk hash bcrypt)
-- ============================================================

INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Kasir Satu',    'kasir', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir');

INSERT INTO pelanggan (nama, no_hp, alamat) VALUES
('Andi Saputra',  '081234567801', 'Jl. Perintis Kemerdekaan, Makassar'),
('Budi Santoso',  '081234567802', 'Jl. Urip Sumoharjo, Makassar'),
('Citra Lestari', '081234567803', 'Jl. Pettarani, Makassar'),
('Dewi Anggraini','081234567804', 'Jl. Hertasning, Makassar');

INSERT INTO ps (kode_ps, tipe, tarif_per_jam, status) VALUES
('PS3-01', 'PS3', 4000.00,  'tersedia'),
('PS4-01', 'PS4', 6000.00,  'tersedia'),
('PS5-01', 'PS5', 10000.00, 'tersedia'),
('PS5-02', 'PS5', 10000.00, 'servis');

INSERT INTO transaksi
(id_user, id_pelanggan, id_ps, tanggal_transaksi, waktu_mulai, waktu_selesai, durasi_menit, total_bayar, metode_bayar, status_bayar) VALUES
(2, 1, 1, '2026-12-01', '2026-12-01 09:00:00', '2026-12-01 11:00:00', 120,  8000.00, 'tunai',    'lunas'),
(2, 2, 2, '2026-12-01', '2026-12-01 13:00:00', '2026-12-01 14:30:00',  90,  9000.00, 'tunai',    'lunas'),
(2, 3, 3, '2026-12-02', '2026-12-02 15:00:00', '2026-12-02 18:00:00', 180, 30000.00, 'transfer', 'lunas'),
(2, 1, 2, '2026-12-03', '2026-12-03 19:00:00', '2026-12-03 20:00:00',  60,  6000.00, 'tunai',    'lunas'),
(2, 4, 3, '2026-12-04', '2026-12-04 20:00:00', '2026-12-04 21:30:00',  90, 15000.00, 'tunai',    'lunas');

INSERT INTO laporan_keuangan
(id_user, tanggal_laporan, periode_awal, periode_akhir, total_transaksi, total_pendapatan) VALUES
(1, '2026-12-05', '2026-12-01', '2026-12-04', 5, 68000.00);

INSERT INTO detail_laporan (id_laporan, id_transaksi) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5);
