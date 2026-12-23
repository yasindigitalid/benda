# Benda – CV Berkah Nusantara Damai

Website company profile + panel admin. PHP 8 native (tanpa framework), MySQL/MariaDB via PDO,
CSS & JS ditulis sendiri (tanpa library).

**[Lihat pratinjau website](https://claude.ai/artifact/GLwaZDAogea7smFwS2cEqQ)** (versi statis: formulir kontak tidak mengirim pesan)

## Tampilan

### Desktop

![Beranda di desktop](docs/desktop-beranda.webp)

![Daftar layanan di desktop](docs/desktop-layanan.webp)

### HP

<p>
  <img src="docs/hp-beranda.webp" width="32%" alt="Beranda di HP">
  <img src="docs/hp-layanan.webp" width="32%" alt="Kartu layanan yang bisa digeser di HP">
  <img src="docs/hp-menu.webp" width="32%" alt="Menu lembar bawah di HP">
</p>

## Struktur

```
index.php                  Halaman utama (SEO meta, memanggil section)
contact.php                Proses form kontak (CSRF, honeypot, rate limit → simpan → WhatsApp)
sitemap.php / sitemap.xml  Sitemap dinamis (/sitemap.xml → sitemap.php), file statis sebagai cadangan
robots.txt, .htaccess      URL bersih, GZIP/Brotli, cache, security header, folder privat diblokir
config/config.php          URL situs, environment, koneksi database   ← EDIT SAAT DEPLOY
config/data.php            Konten bawaan (dipakai bila belum diubah di admin / tanpa database)
includes/                  bootstrap, helper, db.php, content.php, header, footer, sections/*.php
includes/admin/            Panel admin: Auth, Uploader, controllers.php, settings-schema.php, views/
admin/                     Front controller panel admin (/admin)
assets/css|js              style.css + main.js (website), admin.css + admin.js (panel admin)
uploads/                   Gambar dari admin (eksekusi script diblokir)
database/schema.sql        Skema + data awal (18 layanan, 4 kategori, akun admin)
```

## Instalasi (XAMPP)

1. Jalankan Apache + MySQL.
2. Import database (membuat database `benda`; **menghapus & membuat ulang** tabelnya):
   ```bash
   cmd /c "D:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\schema.sql"
   ```
3. Bila `config/config.php` belum ada (hasil clone dari Git), salin `config/config.example.php` menjadi `config/config.php`, lalu isi `DB_*`.
4. Website: `http://localhost/benda/` · Admin: `http://localhost/benda/admin`

### Login admin default

- Username: `admin`
- Password: lihat `config/login-admin.local.txt` di komputer ini (sengaja tidak ikut ke Git)

**Ganti password sebelum online** lewat menu *Akun Saya*.

## Panel admin

| Menu | Fungsi |
|---|---|
| Dashboard | Ringkasan (layanan tampil, kategori, pesan baru, pesan bulan ini), tombol pintas, pesan terbaru |
| Pesan Masuk | Pesan dari form kontak: filter status, cari, balas via WhatsApp/email, ubah status, hapus, export CSV |
| Artikel | Editor lengkap: H2/H3, daftar, perataan, link, gambar, tabel, mode HTML, slug, SEO, jadwal terbit, draft, gambar sampul. **Lihat** menampilkan artikel dengan desain website. Hanya di admin: tidak ada halaman publiknya |
| Pengaturan › Website | **Umum** (nama, tagline, logo), **SEO** (+ gambar share), **Insert Header & Footer** (kode Analytics, Pixel, live chat, dll.) |
| Beranda, Tentang Kami, Layanan (daftar, kategori, teks & tampilan), Visi & Misi, Legalitas & Mitra | Isi tiap bagian website, langsung dari sidebar |
| Pengaturan › Bagian Lainnya | Header & Menu, Keunggulan, Statistik, Banner Ajakan, Cara Kerja, FAQ, Kontak & WhatsApp, Footer |
| Akun Saya | Ubah nama/email & ganti password |

Nilai Pengaturan disimpan di tabel `settings` dan menimpa `config/data.php`. Field yang tidak pernah diubah
tetap memakai nilai dari `data.php`. Tanpa database, website tetap jalan memakai `data.php` dan pesan disimpan
ke `storage/inquiries.csv` (panel admin butuh database).

Field baru cukup ditambahkan di `includes/admin/settings-schema.php` (form) dan `config/data.php` > `ui` (nilai bawaan),
lalu dipanggil di template dengan `ui('bagian.nama')`.

Database yang sudah berjalan: import `database/update-2026-12-18.sql` sekali (menambah tabel artikel dan kolom foto tanpa menghapus data).
Bila file itu sudah pernah di-import sebelum ada editor artikel lengkap, import juga `database/update-2026-12-18-artikel.sql` sekali.

## Keamanan

Kode dari Insert Header & Footer hanya dipasang di halaman publik. Saat terisi, Content-Security-Policy halaman itu
dilonggarkan untuk layanan https pihak ketiga; inline script tetap wajib memakai nonce. Panel admin selalu memakai aturan ketat.

PDO prepared statement (emulate off) · `password_hash`/`password_verify` + rehash otomatis · lockout 5× gagal login
(5 menit) · session regenerate saat login, idle timeout 2 jam, terikat user-agent · CSRF di semua form POST ·
escaping output `htmlspecialchars` · Content-Security-Policy tanpa inline script · upload: cek MIME asli +
`getimagesize` + maks 2 MB + nama acak, SVG ditolak, eksekusi script di `uploads/` diblokir · folder `config/`,
`includes/`, `storage/`, `database/` diblokir via `.htaccess` · admin `noindex` + `no-store`.

## Deploy ke cPanel

1. Buat database & user di *cPanel > MySQL Databases*, lalu import `database/schema.sql` lewat phpMyAdmin
   (hapus dulu baris `CREATE DATABASE` dan `USE benda;` bila nama database dari cPanel berbeda, lalu pilih database tersebut sebelum import).
2. Salin `config/config.example.php` menjadi `config/config.php`, lalu isi `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. Upload semua file (termasuk semua `.htaccess`) ke `public_html/`. Pastikan `uploads/` dan `storage/` bisa ditulis PHP.
4. Setelah SSL aktif, buka komentar blok redirect HTTPS + www di `.htaccess`.
5. Login ke `/admin`, ganti password, lalu daftarkan `https://www.berkahnusantaradamai.com/sitemap.xml` di Google Search Console.
