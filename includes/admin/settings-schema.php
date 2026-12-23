<?php
/**
 * Everything the admin can edit with a form: website sections (own menu item) and Pengaturan tabs.
 *
 * 'menu' => true  : website section with its own address, /admin/<key> (in the sidebar or inside Pengaturan, see views/layout.php)
 * no 'menu'       : tab inside /admin/pengaturan?tab=<key>
 *
 * Field key = path inside the $company array (config/data.php). Saved values override data.php.
 * Field: [label, type, required, help, options].
 * Types: heading, text, textarea, url, link, date, number [min, max], select [value => label],
 *        toggle, image, repeat, code.
 */
declare(strict_types=1);

const LINK_HELP  = 'Kosongkan = membuka WhatsApp. Bisa juga #kontak, #layanan, atau https://…';
const TITLE_HELP = 'Apit kata dengan bintang untuk memberi warna, mis. *saling percaya*.';

const SETTINGS_TABS = [
    /* ===================== Konten website (menu sendiri) ===================== */
    'banner' => [
        'label' => 'Beranda', 'icon' => 'home', 'menu' => true, 'anchor' => 'beranda',
        'fields' => [
            'hero_image'        => ['Gambar Background', 'image', false, 'Foto lanskap min. 1600 px lebar, JPG/WebP maks. 2 MB. Objek utama sebaiknya di tengah-kanan (sisi kiri tertutup teks).'],
            'ui.hero.badge'     => ['Label Kecil di Atas Judul', 'text', false, 'Kosongkan untuk menyembunyikan.'],
            'ui.hero.eyebrow'   => ['Teks Pembuka', 'text', false, 'Baris kecil tepat di atas judul.'],
            'ui.hero.title'     => ['Judul Besar', 'text', true, '{perusahaan} otomatis diganti nama perusahaan.'],
            'field'             => ['Keterangan', 'textarea', true, 'Tagline perusahaan tampil setelah teks ini (ubah di Pengaturan > Umum).'],
            'h1'                => ['Tombol', 'heading', false, ''],
            'ui.hero.btn1_text' => ['Teks Tombol Utama', 'text', false, 'Kosongkan untuk menyembunyikan tombol.'],
            'ui.hero.btn1_link' => ['Link Tombol Utama', 'link', false, LINK_HELP],
            'ui.hero.btn2_text' => ['Teks Tombol Kedua', 'text', false, 'Kosongkan untuk menyembunyikan tombol.'],
            'ui.hero.btn2_link' => ['Link Tombol Kedua', 'link', false, LINK_HELP],
        ],
    ],
    'header' => [
        'label' => 'Header & Menu', 'icon' => 'panel-top', 'menu' => true, 'anchor' => '',
        'fields' => [
            'ui.header.topbar_show'  => ['Tampilkan bar gelap paling atas', 'toggle', false, 'Berisi kota, website, dan teks di bawah ini. Hanya tampil di tablet dan desktop.'],
            'ui.header.topbar_right' => ['Teks Kanan Bar Atas', 'text', false, ''],
            'ui.header.call_label'   => ['Label Nomor WhatsApp', 'text', false, ''],
            'ui.header.cta_text'     => ['Teks Tombol', 'text', false, 'Kosongkan untuk menyembunyikan tombol.'],
            'ui.header.cta_link'     => ['Link Tombol', 'link', false, LINK_HELP],
            'h1'                     => ['Nama Menu', 'heading', false, 'Kosongkan untuk menghapus menu tersebut dari header dan footer.'],
            'nav.beranda'            => ['Beranda', 'text', false, ''],
            'nav.tentang'            => ['Tentang', 'text', false, ''],
            'nav.layanan'            => ['Layanan', 'text', false, ''],
            'nav.visi-misi'          => ['Visi & Misi', 'text', false, ''],
            'nav.cara-kerja'         => ['Cara Kerja', 'text', false, 'Bawaan: tidak ditampilkan.'],
            'nav.legalitas'          => ['Legalitas', 'text', false, ''],
            'nav.faq'                => ['FAQ', 'text', false, ''],
            'nav.kontak'             => ['Kontak', 'text', false, ''],
        ],
    ],
    'keunggulan' => [
        'label' => 'Keunggulan', 'icon' => 'award', 'menu' => true, 'anchor' => 'keunggulan',
        'fields' => [
            'ui.strip.show' => ['Tampilkan bagian ini di website', 'toggle', false, ''],
            'highlights'    => ['Keunggulan', 'repeat', false, 'Strip gelap tepat di bawah banner. Idealnya 4 butir.'],
        ],
    ],
    'tentang' => [
        'label' => 'Tentang Kami', 'icon' => 'users', 'menu' => true, 'anchor' => 'tentang',
        'fields' => [
            'ui.about.show'       => ['Tampilkan bagian ini di website', 'toggle', false, ''],
            'ui.about.tag'        => ['Label Kecil', 'text', false, ''],
            'ui.about.title'      => ['Judul', 'text', true, TITLE_HELP],
            'about'               => ['Teks Tentang Perusahaan', 'textarea', true, 'Apit kata dengan bintang untuk huruf miring, mis. *job description*.'],
            'ui.about.list_title' => ['Judul Daftar Centang', 'text', false, ''],
            'ui.about.checklist'  => ['Daftar Centang', 'repeat', false, '{kbli} otomatis diganti nomor KBLI.'],
            'ui.about.btn_text'   => ['Teks Tombol', 'text', false, 'Kosongkan untuk menyembunyikan tombol.'],
            'ui.about.btn_link'   => ['Link Tombol', 'link', false, LINK_HELP],
            'h1'                  => ['Foto', 'heading', false, ''],
            'ui.about.img_main'   => ['Foto Utama', 'image', false, 'Tegak, sekitar 700×880 px.'],
            'ui.about.img_sub'    => ['Foto Kedua (menumpuk)', 'image', false, 'Tegak, sekitar 560×640 px.'],
            'ui.about.img_thumb'  => ['Foto Kecil', 'image', false, 'Lanskap, sekitar 360×220 px.'],
        ],
    ],
    'tampilan-layanan' => [
        'label' => 'Teks & Tampilan Layanan', 'icon' => 'package', 'menu' => true, 'parent' => 'layanan', 'anchor' => 'layanan',
        'fields' => [
            'ui.services.show'        => ['Tampilkan bagian Layanan di website', 'toggle', false, ''],
            'ui.services.tag'         => ['Label Kecil', 'text', false, ''],
            'ui.services.title'       => ['Judul', 'text', true, '{jumlah} otomatis diganti jumlah layanan yang tampil.'],
            'ui.services.lead'        => ['Keterangan', 'textarea', false, ''],
            'h1'                      => ['Tampilan Kartu', 'heading', false, ''],
            'ui.services.limit'       => ['Jumlah Kartu yang Ditampilkan', 'number', true, 'Isi 0 untuk menampilkan semua. Contoh: 8 = hanya 8 layanan teratas (sesuai urutan) yang tampil.', [0, 100]],
            'ui.services.more_show'   => ['Tampilkan tombol untuk membuka sisa layanan', 'toggle', false, 'Bila dimatikan, layanan di luar jumlah di atas tidak muncul sama sekali.'],
            'ui.services.more_text'   => ['Teks Tombol Tersebut', 'text', false, ''],
            'ui.services.columns'     => ['Kartu per Baris di Desktop', 'select', true, 'Di HP kartu tetap digeser ke samping satu per satu.', ['2' => '2 kartu', '3' => '3 kartu', '4' => '4 kartu']],
            'ui.services.search_show' => ['Tampilkan kotak pencarian', 'toggle', false, ''],
            'ui.services.filter_show' => ['Tampilkan tombol kategori', 'toggle', false, ''],
            'ui.services.text_show'   => ['Tampilkan deskripsi di kartu', 'toggle', false, ''],
            'h2'                      => ['Tombol & Pesan', 'heading', false, ''],
            'ui.services.btn_text'    => ['Teks Tombol Kartu', 'text', false, 'Kosongkan untuk menyembunyikan tombol.'],
            'ui.services.wa_text'     => ['Pesan WhatsApp dari Kartu', 'text', false, '{layanan} otomatis diganti nama layanan.'],
            'ui.services.note_text'   => ['Teks Ajakan di Bawah Kartu', 'text', false, 'Kosongkan untuk menyembunyikan.'],
            'ui.services.note_link_text' => ['Teks Link Ajakan', 'text', false, ''],
            'ui.services.note_link'   => ['Link Ajakan', 'link', false, LINK_HELP],
        ],
    ],
    'visi-misi' => [
        'label' => 'Visi & Misi', 'icon' => 'target', 'menu' => true, 'anchor' => 'visi-misi',
        'fields' => [
            'ui.vm.show'         => ['Tampilkan bagian ini di website', 'toggle', false, ''],
            'ui.vm.tag'          => ['Label Kecil', 'text', false, ''],
            'ui.vm.title'        => ['Judul', 'text', true, TITLE_HELP],
            'ui.vm.lead'         => ['Keterangan', 'textarea', false, ''],
            'ui.vm.vision_title' => ['Judul Kartu Visi', 'text', false, ''],
            'vision'             => ['Visi', 'textarea', true, ''],
            'missions'           => ['Misi', 'repeat', true, 'Urutan sesuai tampilan di website.'],
            'ui.vm.img'          => ['Foto', 'image', false, 'Sekitar 660×720 px.'],
        ],
    ],
    'statistik' => [
        'label' => 'Statistik', 'icon' => 'bar-chart', 'menu' => true, 'anchor' => 'statistik',
        'fields' => [
            'ui.stats.show'  => ['Tampilkan bagian ini di website', 'toggle', false, ''],
            'ui.stats.items' => ['Angka', 'repeat', false, 'Boleh diisi angka biasa, mis. 150 atau 98%. Nilai otomatis: {jumlah} layanan, {kategori}, {mitra}, {tahun_berdiri}. Idealnya 4 butir.'],
        ],
    ],
    'banner-ajakan' => [
        'label' => 'Banner Ajakan', 'icon' => 'megaphone', 'menu' => true, 'anchor' => 'ajakan',
        'fields' => [
            'ui.promo.show'  => ['Tampilkan bagian ini di website', 'toggle', false, 'Foto lebar dengan judul di tengah, setelah bagian Statistik.'],
            'ui.promo.img'   => ['Foto', 'image', false, 'Lanskap, sekitar 1600×760 px.'],
            'ui.promo.title' => ['Judul', 'text', true, ''],
            'ui.promo.text'  => ['Keterangan', 'text', false, '{tagline} otomatis diganti tagline perusahaan.'],
            'ui.promo.link'  => ['Link Tombol Bulat', 'link', false, LINK_HELP],
        ],
    ],
    'cara-kerja' => [
        'label' => 'Cara Kerja', 'icon' => 'route', 'menu' => true, 'anchor' => 'cara-kerja',
        'fields' => [
            'ui.steps.show'      => ['Tampilkan bagian ini di website', 'toggle', false, ''],
            'ui.steps.tag'       => ['Label Kecil', 'text', false, ''],
            'ui.steps.title'     => ['Judul', 'text', true, TITLE_HELP],
            'steps'              => ['Langkah Kerja Sama', 'repeat', false, 'Ditampilkan berurutan. Idealnya 3 langkah.'],
            'ui.steps.note_text' => ['Teks Ajakan', 'text', false, 'Kosongkan untuk menyembunyikan.'],
            'ui.steps.note_link_text' => ['Teks Link Ajakan', 'text', false, ''],
            'ui.steps.note_link' => ['Link Ajakan', 'link', false, LINK_HELP],
            'h1'                 => ['Foto Langkah', 'heading', false, 'Persegi, sekitar 320×320 px. Langkah ke-4 dan seterusnya memakai ulang foto ini.'],
            'ui.steps.img1'      => ['Foto Langkah 1', 'image', false, ''],
            'ui.steps.img2'      => ['Foto Langkah 2', 'image', false, ''],
            'ui.steps.img3'      => ['Foto Langkah 3', 'image', false, ''],
        ],
    ],
    'legalitas' => [
        'label' => 'Legalitas & Mitra', 'icon' => 'scale', 'menu' => true, 'anchor' => 'legalitas',
        'fields' => [
            'ui.legal.show'  => ['Tampilkan bagian ini di website', 'toggle', false, ''],
            'ui.legal.tag'   => ['Label Kecil', 'text', false, ''],
            'ui.legal.title' => ['Judul', 'text', true, ''],
            'ui.legal.lead'  => ['Keterangan', 'textarea', false, ''],
            'legal'          => ['Detail Legalitas', 'repeat', true, 'Baris berlabel "NPWP", "NIB", dan "KBLI" juga dipakai di bagian lain website.'],
            'ui.legal.img'   => ['Foto', 'image', false, 'Tegak, sekitar 700×900 px.'],
            'h1'             => ['Mitra', 'heading', false, ''],
            'ui.legal.partner_title' => ['Judul Kolom Mitra', 'text', false, ''],
            'partners'       => ['Mitra Marketplace / Pengadaan', 'repeat', false, ''],
            'qr_image'       => ['Gambar QR Code', 'image', false, 'Persegi, PNG/JPG/WebP maks. 2 MB. Kosong = ikon perisai.'],
            'ui.legal.trust_title' => ['Judul Deretan Kotak', 'text', false, 'Kosongkan untuk menyembunyikan deretan kotak.'],
            'ui.legal.badges' => ['Kotak Tambahan', 'repeat', false, 'Tampil setelah kotak nama mitra.'],
        ],
    ],
    'faq' => [
        'label' => 'FAQ', 'icon' => 'help', 'menu' => true, 'anchor' => 'faq',
        'fields' => [
            'ui.faq.show'       => ['Tampilkan bagian ini di website', 'toggle', false, ''],
            'ui.faq.tag'        => ['Label Kecil', 'text', false, ''],
            'ui.faq.title'      => ['Judul', 'text', true, TITLE_HELP],
            'faqs'              => ['Pertanyaan Umum (FAQ)', 'repeat', false, ''],
            'h1'                => ['Kotak di Samping', 'heading', false, ''],
            'ui.faq.img'        => ['Foto', 'image', false, 'Sekitar 900×760 px.'],
            'ui.faq.card_title' => ['Judul Kotak', 'text', false, 'Kosongkan untuk menyembunyikan kotak.'],
            'ui.faq.btn_text'   => ['Teks Tombol', 'text', false, ''],
            'ui.faq.btn_link'   => ['Link Tombol', 'link', false, LINK_HELP],
        ],
    ],
    'kontak' => [
        'label' => 'Kontak & WhatsApp', 'icon' => 'whatsapp', 'menu' => true, 'anchor' => 'kontak',
        'fields' => [
            'contact.whatsapp_display'      => ['Nomor WhatsApp', 'text', true, 'Tulis seperti biasa, mis. 0881 0107 00789. Link wa.me dibuat otomatis.'],
            'ui.wa_message'                 => ['Pesan WhatsApp Otomatis', 'textarea', false, 'Teks yang sudah terisi saat pengunjung menekan tombol WhatsApp.'],
            'contact.website_url'           => ['Alamat Website', 'url', true, 'Lengkap dengan https://'],
            'h1'                            => ['Alamat', 'heading', false, ''],
            'contact.address.street'        => ['Jalan, RT/RW', 'text', true, ''],
            'contact.address.village'       => ['Kelurahan', 'text', true, ''],
            'contact.address.district'      => ['Kecamatan', 'text', true, ''],
            'contact.address.city'          => ['Kota/Kabupaten', 'text', true, ''],
            'contact.address.province'      => ['Provinsi', 'text', true, ''],
            'contact.address.postal_code'   => ['Kode Pos', 'text', true, ''],
            'ui.contact.map_show'           => ['Tampilkan peta', 'toggle', false, ''],
            'contact.map_query'             => ['Pencarian Google Maps', 'text', true, 'Teks yang dicari di peta. Ubah bila pin peta kurang tepat.'],
            'h2'                            => ['Formulir', 'heading', false, ''],
            'ui.contact.show'               => ['Tampilkan bagian Kontak di website', 'toggle', false, ''],
            'ui.contact.tag'                => ['Label Kecil', 'text', false, ''],
            'ui.contact.title'              => ['Judul Formulir', 'text', true, ''],
            'ui.contact.lead'               => ['Keterangan', 'textarea', false, ''],
            'ui.contact.btn_text'           => ['Teks Tombol Kirim', 'text', true, ''],
            'ui.contact.note'               => ['Catatan di Bawah Tombol', 'textarea', false, ''],
        ],
    ],
    'footer' => [
        'label' => 'Footer', 'icon' => 'panel-bottom', 'menu' => true, 'anchor' => 'footer',
        'fields' => [
            'ui.footer.address_title'  => ['Judul Kolom Alamat', 'text', false, ''],
            'ui.footer.contact_title'  => ['Judul Kontak', 'text', false, ''],
            'ui.footer.menu_title'     => ['Judul Kolom Menu', 'text', false, ''],
            'ui.footer.services_title' => ['Judul Kolom Layanan', 'text', false, ''],
            'ui.footer.copyright'      => ['Teks Hak Cipta', 'text', false, '{tahun} dan {perusahaan} terisi otomatis.'],
            'ui.footer.bottom_right'   => ['Teks Kanan Bawah', 'text', false, '{tagline} dan {nib} terisi otomatis.'],
            'h1'                       => ['Tombol WhatsApp Melayang', 'heading', false, ''],
            'ui.footer.float_show'     => ['Tampilkan tombol melayang di pojok layar', 'toggle', false, ''],
            'ui.footer.float_text'     => ['Teks Tombol', 'text', false, 'Di HP hanya ikonnya yang tampil.'],
        ],
    ],

    /* ===================== Pengaturan (tab) ===================== */
    'umum' => [
        'label' => 'Umum', 'icon' => 'building',
        'fields' => [
            'brand'   => ['Nama Brand', 'text', true, 'Nama singkat, mis. "Benda". Dipakai di teks website dan pesan WhatsApp.'],
            'name'    => ['Nama Perusahaan', 'text', true, 'Nama resmi badan usaha.'],
            'tagline' => ['Tagline', 'text', true, ''],
            'founded' => ['Tanggal Berdiri', 'date', false, 'Dipakai di data Google dan angka statistik.'],
            'logo'    => ['Logo', 'image', false, 'Logo lengkap dengan nama perusahaan, sebaiknya PNG berlatar transparan. Maks. 2 MB.'],
        ],
    ],
    'seo' => [
        'label' => 'SEO', 'icon' => 'search',
        'fields' => [
            'seo.title'       => ['Judul Halaman (meta title)', 'text', true, 'Ideal 50–60 karakter.'],
            'seo.description' => ['Deskripsi (meta description)', 'textarea', true, 'Ideal 140–160 karakter.'],
            'seo.keywords'    => ['Kata Kunci', 'text', false, 'Pisahkan dengan koma.'],
            'seo.og_image'    => ['Gambar Share (Open Graph)', 'image', false, 'Ukuran 1200×630 px. Tampil saat link dibagikan di WhatsApp/Facebook.'],
        ],
    ],
    'script' => [
        'label' => 'Insert Header & Footer', 'icon' => 'code',
        'notice' => 'Tempel kode dari layanan seperti Google Analytics, Tag Manager, Meta Pixel, Search Console, atau live chat. Kode berjalan di website (tidak di panel admin), jadi pakai hanya kode dari sumber yang Anda percaya.',
        'fields' => [
            'scripts.head'   => ['Script Header', 'code', false, 'Dipasang di dalam <head>. Untuk Analytics, Pixel, dan meta tag verifikasi.'],
            'scripts.body'   => ['Script Setelah <body>', 'code', false, 'Dipasang tepat setelah <body> dibuka. Biasanya untuk bagian <noscript> Tag Manager.'],
            'scripts.footer' => ['Script Footer', 'code', false, 'Dipasang sebelum </body> ditutup. Untuk live chat dan script lain yang boleh dimuat terakhir.'],
        ],
    ],
];

/** Columns of each repeat field: [label, type (text|textarea|icon), required]. */
const SETTINGS_REPEATS = [
    'highlights' => ['icon' => ['Ikon', 'icon', true], 'title' => ['Judul', 'text', true], 'text' => ['Keterangan', 'text', true]],
    'missions'   => ['_'    => ['Butir Misi', 'textarea', true]],
    'legal'      => ['label' => ['Label', 'text', true], 'value' => ['Nilai', 'text', true]],
    'partners'   => ['name' => ['Nama Mitra', 'text', true], 'text' => ['Keterangan', 'text', false]],
    'steps'      => ['title' => ['Judul', 'text', true], 'text' => ['Keterangan', 'textarea', true], 'tag' => ['Label Bawah', 'text', false]],
    'faqs'       => ['q' => ['Pertanyaan', 'text', true], 'a' => ['Jawaban', 'textarea', true]],
    'ui.about.checklist' => ['_' => ['Butir', 'text', true]],
    'ui.stats.items'     => ['icon' => ['Ikon', 'icon', true], 'value' => ['Angka', 'text', true], 'label' => ['Keterangan', 'text', true]],
    'ui.legal.badges'    => ['icon' => ['Ikon', 'icon', true], 'text' => ['Teks', 'text', true]],
];

/** Admin path of a section page or settings tab. */
function tab_path(string $tab): string
{
    return match (true) {
        $tab === 'tampilan-layanan'        => 'layanan/tampilan',
        !empty(SETTINGS_TABS[$tab]['menu']) => $tab,
        default                             => 'pengaturan?tab=' . $tab,
    };
}
