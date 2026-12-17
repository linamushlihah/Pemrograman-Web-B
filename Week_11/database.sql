CREATE DATABASE IF NOT EXISTS ppdb_smknusantara
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ppdb_smknusantara;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS majors (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS applicants (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  nisn VARCHAR(20) NULL,
  address VARCHAR(255) NULL,
  gender ENUM('Laki-laki','Perempuan') NULL,
  religion VARCHAR(30) NULL,
  previous_school VARCHAR(120) NULL,
  major_id INT UNSIGNED NULL,
  status ENUM('draft','submitted','verified','rejected') NOT NULL DEFAULT 'draft',
  admin_note TEXT NULL,
  submitted_at DATETIME NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_applicant_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_applicant_major FOREIGN KEY (major_id) REFERENCES majors(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS documents (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  applicant_id INT UNSIGNED NOT NULL,
  document_type ENUM('photo','family_card','birth_certificate','diploma') NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(100) NOT NULL,
  uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_applicant_document (applicant_id, document_type),
  CONSTRAINT fk_document_applicant FOREIGN KEY (applicant_id) REFERENCES applicants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO majors (name, description) VALUES
('Rekayasa Perangkat Lunak (RPL)', 'Belajar pengembangan aplikasi dan perangkat lunak.'),
('Teknik Komputer dan Jaringan (TKJ)', 'Belajar jaringan komputer dan infrastruktur teknologi.'),
('Akuntansi', 'Belajar pencatatan dan pengelolaan keuangan.');
