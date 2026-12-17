-- Database: db_manajemen_user
-- Import file ini melalui phpMyAdmin.
CREATE DATABASE IF NOT EXISTS db_manajemen_user
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_manajemen_user;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'pegawai', 'pengurus') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun demo. Password disimpan dalam bentuk hash bcrypt.
-- Admin: admin / Admin123!
-- Pegawai: pegawai / Pegawai123!
-- Pengurus: pengurus / Pengurus123!
INSERT INTO users (nama, username, password_hash, role) VALUES
('Administrator', 'admin', '$2y$12$ZBuo0kC3Ggnn1b/ZofTsX.WLjOpAu2.4NgxzB1G4Qc7fRa/1Q7sza', 'admin'),
('Staf Pegawai', 'pegawai', '$2y$12$OD4hZVKTD8u6b2buOsolruxB/rPAZJJV99UVN2Rue4/wzRHhOa/C2', 'pegawai'),
('Staf Pengurus', 'pengurus', '$2y$12$.LKspgztFfhjlNdYxFPOXOmNCQFwp5MyzJCR9k3yHmtiiZKKOEmWa', 'pengurus')
ON DUPLICATE KEY UPDATE
  nama = VALUES(nama),
  password_hash = VALUES(password_hash),
  role = VALUES(role);
