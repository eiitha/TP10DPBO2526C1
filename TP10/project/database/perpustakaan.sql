CREATE DATABASE IF NOT EXISTS perpus_mvvm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpus_mvvm;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS detail_peminjaman;
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS anggota;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE anggota (
    id_anggota INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telepon VARCHAR(24) NOT NULL,
    tanggal_daftar DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE buku (
    id_buku INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(180) NOT NULL,
    penulis VARCHAR(120) NOT NULL,
    kategori VARCHAR(80) NOT NULL,
    tahun_terbit SMALLINT UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
    id_peminjaman INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT UNSIGNED NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    status ENUM('Dipinjam', 'Dikembalikan', 'Terlambat') NOT NULL DEFAULT 'Dipinjam',
    CONSTRAINT fk_peminjaman_anggota FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_peminjaman (
    id_detail INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_peminjaman INT UNSIGNED NOT NULL,
    id_buku INT UNSIGNED NOT NULL,
    jumlah INT UNSIGNED NOT NULL DEFAULT 1,
    denda DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
    CONSTRAINT fk_detail_peminjaman FOREIGN KEY (id_peminjaman) REFERENCES peminjaman(id_peminjaman)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_detail_buku FOREIGN KEY (id_buku) REFERENCES buku(id_buku)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO anggota (nama, email, telepon, tanggal_daftar) VALUES
('Nadia Putri', 'nadia@example.com', '081234567890', '2026-01-12'),
('Raka Pratama', 'raka@example.com', '081298765432', '2026-02-03');

INSERT INTO buku (judul, penulis, kategori, tahun_terbit, stok) VALUES
('Laut Bercerita', 'Leila S. Chudori', 'Fiksi', 2017, 8),
('Filosofi Teras', 'Henry Manampiring', 'Pengembangan diri', 2018, 5),
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Sastra', 1980, 4);

INSERT INTO peminjaman (id_anggota, tanggal_pinjam, tanggal_jatuh_tempo, status) VALUES
(1, '2026-12-01', '2026-12-15', 'Dipinjam'),
(2, '2026-11-05', '2026-11-19', 'Dikembalikan');

INSERT INTO detail_peminjaman (id_peminjaman, id_buku, jumlah, denda) VALUES
(1, 1, 1, 0),
(2, 2, 1, 0);
