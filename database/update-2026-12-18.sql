-- Pembaruan untuk database yang sudah berjalan (data lama tetap aman).
-- Import sekali lewat phpMyAdmin. Instalasi baru cukup memakai schema.sql.
-- Bila server memakai MySQL (bukan MariaDB), hapus "IF NOT EXISTS" pada dua baris ALTER TABLE.
SET NAMES utf8mb4;

ALTER TABLE service_categories ADD COLUMN IF NOT EXISTS gambar VARCHAR(255) NULL AFTER nama;
ALTER TABLE services ADD COLUMN IF NOT EXISTS gambar VARCHAR(255) NULL AFTER ikon;

-- Artikel: hanya ditulis dan dibaca di panel admin, tidak ditampilkan di website.
CREATE TABLE IF NOT EXISTS articles (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul            VARCHAR(255) NOT NULL,
  slug             VARCHAR(220) NOT NULL,
  ringkasan        VARCHAR(500) NOT NULL DEFAULT '',
  isi              MEDIUMTEXT   NOT NULL,
  gambar           VARCHAR(255) NULL,
  meta_title       VARCHAR(70)  NOT NULL DEFAULT '',
  meta_description VARCHAR(170) NOT NULL DEFAULT '',
  waktu_baca       SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  status           ENUM('draf','terbit') NOT NULL DEFAULT 'draf',
  published_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_slug (slug),
  KEY idx_status (status, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
