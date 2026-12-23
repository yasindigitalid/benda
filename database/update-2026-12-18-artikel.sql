-- Hanya bila update-2026-12-18.sql versi lama SUDAH pernah di-import (tabel articles belum punya kolom slug).
-- Jalankan sekali. Artikel yang sudah ditulis tidak hilang.
ALTER TABLE articles MODIFY status ENUM('draf','selesai','terbit') NOT NULL DEFAULT 'draf', ADD slug VARCHAR(220) NULL AFTER judul, ADD meta_title VARCHAR(70) NOT NULL DEFAULT '' AFTER gambar, ADD meta_description VARCHAR(170) NOT NULL DEFAULT '' AFTER meta_title, ADD waktu_baca SMALLINT UNSIGNED NOT NULL DEFAULT 1 AFTER meta_description, ADD published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER status;
UPDATE articles SET slug=CONCAT('artikel-',id), published_at=created_at, updated_at=updated_at, status=IF(status='selesai','terbit',status);
ALTER TABLE articles MODIFY slug VARCHAR(220) NOT NULL, MODIFY status ENUM('draf','terbit') NOT NULL DEFAULT 'draf', ADD UNIQUE KEY uq_slug (slug), DROP KEY idx_status, ADD KEY idx_status (status, published_at);
