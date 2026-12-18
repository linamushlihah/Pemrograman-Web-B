-- ============================================================
-- Database "tutorial" dan tabel "mahasiswa"
-- Cara pakai: buka phpMyAdmin -> tab SQL -> tempel isi file ini -> Go
-- (atau import file ini lewat tab Import)
-- Data di bawah hanya contoh fiktif, ganti dengan data kalian sendiri.
-- ============================================================

CREATE DATABASE IF NOT EXISTS tutorial
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE tutorial;

DROP TABLE IF EXISTS mahasiswa;

CREATE TABLE mahasiswa (
  nim           VARCHAR(10)  NOT NULL,
  nama_lengkap  VARCHAR(100) NOT NULL,
  no_hp         VARCHAR(15)  NOT NULL,
  tanggal_lahir DATE         NOT NULL,
  PRIMARY KEY (nim)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO mahasiswa (nim, nama_lengkap, no_hp, tanggal_lahir) VALUES
('24010001', 'Aditya Pratama',        '081234560001', '2008-03-14'),
('24010002', 'Bunga Citra Lestari',   '081234560002', '2008-07-22'),
('24010003', 'Cahya Nugraha',         '081234560003', '2008-01-09'),
('24010004', 'Dewi Anggraini',        '081234560004', '2007-11-30'),
('24010005', 'Eko Prasetyo',          '081234560005', '2008-05-18'),
('24010006', 'Fitri Handayani',       '081234560006', '2008-09-05'),
('24010007', 'Galih Ramadhan',        '081234560007', '2007-12-27'),
('24010008', 'Hana Permatasari',      '081234560008', '2008-02-11'),
('24010009', 'Ilham Saputra',         '081234560009', '2008-06-02'),
('24010010', 'Jihan Aulia Putri',     '081234560010', '2008-10-16'),
('24010011', 'Kevin Maulana',         '081234560011', '2008-04-25'),
('24010012', 'Lestari Wulandari',     '081234560012', '2007-08-08');
