-- =====================================================================
--  Benda – CV Berkah Nusantara Damai : database schema + seed data
--  Import via phpMyAdmin (cPanel) or:
--    mysql -u root --default-character-set=utf8mb4 < database/schema.sql
--  WARNING: drops and recreates the tables below.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS benda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE benda;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS articles, services, service_categories, inquiries, settings, admin_users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admin_users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama          VARCHAR(100) NOT NULL,
  username      VARCHAR(50)  NOT NULL,
  email         VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  aktif         TINYINT(1)   NOT NULL DEFAULT 1,
  last_login_at DATETIME     NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_username (username),
  UNIQUE KEY uq_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Values edited in Admin > Pengaturan. Key = path in config/data.php, value = JSON.
CREATE TABLE settings (
  kunci      VARCHAR(100) NOT NULL,
  nilai      MEDIUMTEXT   NOT NULL,
  updated_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (kunci)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE service_categories (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug       VARCHAR(60)  NOT NULL,
  nama       VARCHAR(100) NOT NULL,
  gambar     VARCHAR(255) NULL,
  urutan     INT          NOT NULL DEFAULT 0,
  updated_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE services (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  category_id INT UNSIGNED NOT NULL,
  judul       VARCHAR(255) NOT NULL,
  deskripsi   VARCHAR(500) NOT NULL DEFAULT '',
  ikon        VARCHAR(40)  NOT NULL DEFAULT 'package',
  gambar      VARCHAR(255) NULL,
  urutan      INT          NOT NULL DEFAULT 0,
  aktif       TINYINT(1)   NOT NULL DEFAULT 1,
  updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_category (category_id),
  CONSTRAINT fk_services_category FOREIGN KEY (category_id) REFERENCES service_categories (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE inquiries (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  created_at  DATETIME     NOT NULL,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL DEFAULT '',
  phone       VARCHAR(20)  NOT NULL,
  message     TEXT         NOT NULL,
  ip_address  VARCHAR(45)  NOT NULL DEFAULT '',
  status      ENUM('baru','dibaca','dibalas') NOT NULL DEFAULT 'baru',
  PRIMARY KEY (id),
  KEY idx_status (status),
  KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Artikel: hanya ditulis dan dibaca di panel admin, tidak ditampilkan di website.
CREATE TABLE articles (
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

-- ---------------------------------------------------------------------
-- Seed
-- Default admin login: username "admin"  (CHANGE IT after first login)
-- ---------------------------------------------------------------------
INSERT INTO admin_users (nama, username, email, password_hash) VALUES
  ('Administrator', 'admin', 'admin@berkahnusantaradamai.com', '$2y$12$Xpox.THXEeaHrNibca/Pvu1SyfSWgq0Op0VL5z88odpyilDqlMp66');

INSERT INTO service_categories (id, slug, nama, urutan) VALUES
  (1, 'perdagangan', 'Perdagangan Eceran', 1),
  (2, 'teknologi', 'Teknologi & Digital', 2),
  (3, 'event', 'Event & Kreatif', 3),
  (4, 'jasa', 'Jasa Penunjang', 4);

INSERT INTO services (category_id, judul, deskripsi, ikon, urutan) VALUES
  (1, 'Perdagangan Eceran Kertas, Kertas Karton Dan Barang Dari Kertas/Karton', 'Kertas HVS, karton, map, amplop, hingga kebutuhan ATK berbahan kertas.', 'file-text', 1),
  (2, 'Aktivitas Pengembangan Aplikasi Perdagangan Melalui Internet (E-Commerce)', 'Pembuatan toko online dan platform transaksi digital yang andal.', 'shopping-cart', 2),
  (1, 'Perdagangan Eceran Peralatan Listrik Rumah Tangga Dan Peralatan Penerangan Dan Perlengkapannya', 'Elektronik rumah tangga, lampu, dan perlengkapan instalasi penerangan.', 'lightbulb', 3),
  (1, 'Perdagangan Eceran Barang Pecah Belah Dan Perlengkapan Dapur Dari Plastik, Batu, Tanah Liat, Kayu, Bambu Atau Rotan', 'Peralatan makan dan dapur dari beragam material berkualitas.', 'utensils', 4),
  (1, 'Perdagangan Eceran Peralatan Dan Perlengkapan Rumah Tangga Lainnya YTDL', 'Kebutuhan rumah tangga dan kantor lainnya sesuai permintaan.', 'home', 5),
  (1, 'Perdagangan Eceran Alat Musik', 'Alat musik untuk sekolah, sanggar, komunitas, maupun perorangan.', 'music', 6),
  (3, 'Jasa Boga Untuk Suatu Event Tertentu (Event Catering)', 'Layanan katering untuk rapat, seminar, dan acara khusus.', 'chef-hat', 7),
  (1, 'Perdagangan Eceran Furnitur', 'Meja, kursi, lemari, dan furnitur kantor maupun sekolah.', 'sofa', 8),
  (1, 'Perdagangan Eceran Bahan Dan Barang Konstruksi Lainnya', 'Material dan perlengkapan konstruksi untuk proyek renovasi.', 'hammer', 9),
  (2, 'Perdagangan Eceran Piranti Lunak (Software)', 'Lisensi perangkat lunak resmi untuk kebutuhan kantor dan pendidikan.', 'app-window', 10),
  (2, 'Perdagangan Eceran Komputer Dan Perlengkapannya', 'Komputer, laptop, printer, dan aksesori pendukungnya.', 'monitor', 11),
  (2, 'Aktivitas Pemrograman Komputer Lainnya', 'Pengembangan sistem informasi dan aplikasi sesuai kebutuhan.', 'code', 12),
  (3, 'Aktivitas Fotografi', 'Dokumentasi foto kegiatan, produk, dan acara resmi.', 'camera', 13),
  (4, 'Aktivitas Biro Perjalanan Lainnya', 'Pengaturan perjalanan dinas, studi banding, dan wisata rombongan.', 'plane', 14),
  (3, 'Jasa Penyelenggara Event Khusus (Special Event)', 'Perencanaan dan penyelenggaraan acara dari awal hingga selesai.', 'sparkles', 15),
  (4, 'Kegiatan Penunjang Pendidikan', 'Sarana, media pembelajaran, dan kegiatan pendukung pendidikan.', 'graduation-cap', 16),
  (1, 'Perdagangan Eceran Khusus Barang Baru Lainnya YTDL', 'Pengadaan berbagai barang baru lainnya sesuai spesifikasi Anda.', 'package', 17),
  (1, 'Perdagangan Eceran Sayuran', 'Sayuran segar untuk kebutuhan dapur, katering, dan institusi.', 'leaf', 18);
