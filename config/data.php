<?php
/**
 * Company content. Every text on the website comes from this file,
 * so updating the company profile never requires touching the templates.
 */
declare(strict_types=1);

return [
    'brand'     => 'Benda',
    'name'      => 'CV Berkah Nusantara Damai',
    'legal_name'=> 'CV Berkah Nusantara Damai',
    'tagline'   => 'We Trust Each Other',
    'field'     => 'Perusahaan yang bergerak pada barang dan jasa.',
    'founded'   => '2025-11-17',

    'about' => 'Berkah Nusantara Damai perusahaan yang bergerak di bidang barang dan jasa yang dikelola oleh SDM yang profesional, berpengalaman lagi kompeten di bidangnya masing-masing, dengan pola kerja team *collective collegial* tapi tetap mengutamakan *job description* dan *job specification* sesuai SOP.',

    'highlights' => [
        ['icon' => 'users',        'title' => 'SDM Profesional',      'text' => 'Dikelola tenaga berpengalaman dan kompeten di bidangnya.'],
        ['icon' => 'handshake',    'title' => 'Collective Collegial', 'text' => 'Pola kerja tim yang solid dan saling mendukung.'],
        ['icon' => 'shield-check', 'title' => 'Berbasis SOP',         'text' => 'Job description & job specification yang jelas.'],
        ['icon' => 'award',        'title' => 'Harga Kompetitif',     'text' => 'Kualitas terjaga dengan harga yang bersaing.'],
    ],

    'vision' => 'Menjadi Penyedia Barang dan Jasa yang Unggul dan Berkualitas dengan Pelayanan Efektif lagi Efisien dalam Hubungan Kepercayaan',

    'missions' => [
        'Menjadi mitra pilihan bagi berbagai lembaga, instansi maupun perorangan dalam pengadaan barang dan jasa.',
        'Menyediakan barang dan jasa berbasis pada kebutuhan konsumen & mitra.',
        'Menjaga kualitas barang dan jasa dengan harga kompetitif.',
        'Memberikan pelayanan secara profesional yang efektif lagi efisien.',
        'Menjalin hubungan dan saling menjaga kepercayaan satu sama lain.',
    ],

    // "Cara Kerja Sama" – three steps shown with photos on the home page.
    'steps' => [
        ['title' => 'Konsultasi Kebutuhan', 'text' => 'Sampaikan kebutuhan barang atau jasa Anda melalui WhatsApp atau formulir kontak.', 'tag' => 'Via WhatsApp / Formulir'],
        ['title' => 'Penawaran & Kesepakatan', 'text' => 'Kami menyiapkan penawaran harga dan spesifikasi untuk Anda pelajari dan setujui.', 'tag' => 'Sesuai Spesifikasi'],
        ['title' => 'Pengadaan & Serah Terima', 'text' => 'Barang atau jasa disiapkan sesuai SOP, lalu diserahkan kepada Anda.', 'tag' => 'Dikerjakan Sesuai SOP'],
    ],

    'faqs' => [
        ['q' => 'Bagaimana cara memesan barang atau jasa di Benda?', 'a' => 'Hubungi kami melalui WhatsApp atau isi formulir kontak di halaman ini. Ceritakan kebutuhan Anda, lalu tim kami akan menyiapkan penawarannya.'],
        ['q' => 'Siapa saja yang bisa menjadi pelanggan Benda?', 'a' => 'Kami melayani lembaga, instansi, sekolah, maupun perorangan yang membutuhkan pengadaan barang dan jasa.'],
        ['q' => 'Apakah sekolah bisa berbelanja melalui SIPLah?', 'a' => 'Bisa. Benda terdaftar sebagai mitra penyedia di SIPLah Toko LADANG dan SIPLah Blibli.'],
        ['q' => 'Apakah Benda berbadan usaha resmi?', 'a' => 'Ya. Benda berbentuk CV dengan akta notaris, terdaftar di Kemenkumham, dan memiliki NIB. Rinciannya ada di bagian Legalitas.'],
        ['q' => 'Bidang apa saja yang dilayani?', 'a' => 'Perdagangan eceran, teknologi & digital, event & kreatif, serta jasa penunjang. Daftar lengkapnya ada di bagian Layanan.'],
    ],

    /*
     * Section texts, images and display options (Admin > Konten Website).
     * Placeholders such as {jumlah} or {brand} are filled in by ui(), see includes/content.php.
     * '1' / '0' = shown / hidden. Empty links open WhatsApp.
     */
    'ui' => [
        'wa_message' => 'Halo Benda, saya ingin berkonsultasi mengenai pengadaan barang/jasa.',
        'header' => [
            'topbar_show' => '1', 'topbar_right' => 'Mitra SIPLah · NIB terdaftar',
            'call_label'  => 'Hubungi Kami',
            'cta_text'    => 'Minta Penawaran', 'cta_link' => '',
        ],
        'hero' => [
            'badge'     => 'Badan usaha resmi · NIB terdaftar',
            'eyebrow'   => 'Company Profile –',
            'title'     => '{perusahaan}',
            'btn1_text' => 'Konsultasi Sekarang', 'btn1_link' => '',
            'btn2_text' => 'Lihat Layanan',       'btn2_link' => '#layanan',
        ],
        'strip' => ['show' => '1'],
        'about' => [
            'show' => '1', 'tag' => 'Tentang Kami',
            'title' => 'Mitra pengadaan barang & jasa yang *saling percaya*',
            'list_title' => 'Keunggulan kami',
            'checklist' => [
                'Melayani lembaga, instansi, sekolah & perorangan',
                'Mitra resmi SIPLah untuk pengadaan sekolah',
                'Bekerja sesuai SOP, KBLI {kbli}',
            ],
            'btn_text' => 'Lihat Layanan', 'btn_link' => '#layanan',
            'img_main' => 'assets/img/site/about-main.webp',
            'img_sub'  => 'assets/img/site/about-sub.webp',
            'img_thumb'=> 'assets/img/site/about-thumb.webp',
        ],
        'services' => [
            'show' => '1', 'tag' => 'Layanan Kami',
            'title' => '{jumlah} bidang usaha untuk setiap kebutuhan pengadaan',
            'lead'  => 'Barang dan jasa untuk lembaga, instansi, sekolah, hingga perorangan.',
            'limit' => '0', 'more_show' => '1', 'more_text' => 'Lihat Semua Layanan',
            'columns' => '4', 'search_show' => '1', 'filter_show' => '1', 'text_show' => '1',
            'btn_text' => 'Tanya Layanan',
            'wa_text'  => 'Halo Benda, saya ingin bertanya tentang layanan: {layanan}',
            'note_text' => 'Butuh barang atau jasa yang tidak ada di daftar?',
            'note_link_text' => 'Minta Penawaran', 'note_link' => '',
        ],
        'vm' => [
            'show' => '1', 'tag' => 'Visi & Misi',
            'title' => 'Arah dan komitmen kami dalam melayani',
            'lead'  => 'Landasan kami dalam bekerja bersama setiap mitra dan pelanggan.',
            'vision_title' => 'Visi Kami',
            'img' => 'assets/img/site/visi.webp',
        ],
        'stats' => [
            'show' => '1',
            'items' => [
                ['icon' => 'package', 'value' => '{jumlah}',        'label' => 'Bidang usaha'],
                ['icon' => 'layers',  'value' => '{kategori}',      'label' => 'Kategori layanan'],
                ['icon' => 'store',   'value' => '{mitra}',         'label' => 'Mitra SIPLah'],
                ['icon' => 'award',   'value' => '{tahun_berdiri}', 'label' => 'Tahun berdiri'],
            ],
        ],
        'promo' => [
            'show' => '1', 'title' => 'Bersama membangun hubungan kerja yang saling percaya',
            'text' => '“{tagline}”', 'link' => '', 'img' => 'assets/img/site/banner.webp',
        ],
        'steps' => [
            'show' => '1', 'tag' => 'Cara Kerja Sama',
            'title' => 'Tiga langkah mudah bekerja sama dengan {brand}',
            'note_text' => 'Siap memulai kerja sama?', 'note_link_text' => 'Hubungi Kami', 'note_link' => '#kontak',
            'img1' => 'assets/img/site/step-1.webp', 'img2' => 'assets/img/site/step-2.webp', 'img3' => 'assets/img/site/step-3.webp',
        ],
        'legal' => [
            'show' => '1', 'tag' => 'Legalitas',
            'title' => 'Terdaftar resmi & dapat diverifikasi',
            'lead'  => 'Data badan usaha kami terbuka agar Anda dapat bekerja sama dengan tenang.',
            'partner_title' => 'Mitra resmi penyedia pengadaan sekolah',
            'img' => 'assets/img/site/legal.webp',
            'trust_title' => 'Terdaftar & bermitra dengan',
            'badges' => [
                ['icon' => 'scale',       'text' => 'Kemenkumham RI'],
                ['icon' => 'badge-check', 'text' => 'NIB Terdaftar'],
            ],
        ],
        'faq' => [
            'show' => '1', 'tag' => 'FAQ', 'title' => 'Pertanyaan yang sering diajukan',
            'card_title' => 'Masih punya pertanyaan?', 'btn_text' => 'Tanya via WhatsApp', 'btn_link' => '',
            'img' => 'assets/img/site/faq.webp',
        ],
        'contact' => [
            'show' => '1', 'tag' => 'Kontak', 'map_show' => '1',
            'title' => 'Kirim Pesan',
            'lead'  => 'Pesan Anda akan diteruskan ke WhatsApp kami agar dapat segera ditindaklanjuti.',
            'btn_text' => 'Kirim via WhatsApp',
            'note'  => 'Kolom bertanda * wajib diisi. Data Anda hanya digunakan untuk menindaklanjuti pesan ini.',
        ],
        'footer' => [
            'address_title' => 'Alamat', 'contact_title' => 'Kontak',
            'menu_title' => 'Perusahaan', 'services_title' => 'Bidang Layanan',
            'copyright' => '© {tahun} {perusahaan}. Seluruh hak cipta dilindungi.',
            'bottom_right' => '“{tagline}” · NIB {nib}',
            'float_show' => '1', 'float_text' => 'Chat Kami',
        ],
    ],

    // Code pasted in Admin > Pengaturan > Insert Header & Footer.
    'scripts' => ['head' => '', 'body' => '', 'footer' => ''],

    'contact' => [
        'whatsapp_display' => '0881 0107 00789',
        'whatsapp_intl'    => '62881010700789',
        'phone_e164'       => '+62881010700789',
        'website_display'  => 'www.berkahnusantaradamai.com',
        'website_url'      => 'https://www.berkahnusantaradamai.com',
        'address' => [
            'street'      => 'JL Husein Sastra Negara, RT. 004/010',
            'village'     => 'Kel. Benda',
            'district'    => 'Kec. Benda',
            'city'        => 'Kota Tangerang',
            'province'    => 'Banten',
            'postal_code' => '15125',
            'country'     => 'ID',
        ],
        'map_query' => 'Jl. Husein Sastranegara, Benda, Kota Tangerang, Banten 15125',
    ],

    'partners' => [
        ['name' => 'SIPLah Toko LADANG', 'text' => 'Mitra penyedia pada Sistem Informasi Pengadaan Sekolah.'],
        ['name' => 'SIPLah Blibli',      'text' => 'Mitra penyedia pada marketplace pengadaan sekolah Blibli.'],
    ],

    'legal' => [
        ['label' => 'Badan Usaha',   'value' => 'CV Berkah Nusantara Damai (Usaha Mikro)'],
        ['label' => 'Akta Notaris',  'value' => 'No. 10'],
        ['label' => 'Tanggal Akta',  'value' => '17 November 2025'],
        ['label' => 'NPWP',          'value' => '1000 0000 0659 3483'],
        ['label' => 'No. Kemenkumham', 'value' => 'AHU-0099300-AH.01.14'],
        ['label' => 'NIB',           'value' => '0412250068354'],
        ['label' => 'KBLI',          'value' => '82302'],
    ],

    // Put a real QR image at this path to replace the placeholder (PNG/SVG, square).
    'qr_image' => 'assets/img/qr-code.png',

    'service_categories' => [
        'perdagangan' => 'Perdagangan Eceran',
        'teknologi'   => 'Teknologi & Digital',
        'event'       => 'Event & Kreatif',
        'jasa'        => 'Jasa Penunjang',
    ],

    'services' => [
        ['title' => 'Perdagangan Eceran Kertas, Kertas Karton Dan Barang Dari Kertas/Karton', 'category' => 'perdagangan', 'icon' => 'file-text',
         'text' => 'Kertas HVS, karton, map, amplop, hingga kebutuhan ATK berbahan kertas.'],
        ['title' => 'Aktivitas Pengembangan Aplikasi Perdagangan Melalui Internet (E-Commerce)', 'category' => 'teknologi', 'icon' => 'shopping-cart',
         'text' => 'Pembuatan toko online dan platform transaksi digital yang andal.'],
        ['title' => 'Perdagangan Eceran Peralatan Listrik Rumah Tangga Dan Peralatan Penerangan Dan Perlengkapannya', 'category' => 'perdagangan', 'icon' => 'lightbulb',
         'text' => 'Elektronik rumah tangga, lampu, dan perlengkapan instalasi penerangan.'],
        ['title' => 'Perdagangan Eceran Barang Pecah Belah Dan Perlengkapan Dapur Dari Plastik, Batu, Tanah Liat, Kayu, Bambu Atau Rotan', 'category' => 'perdagangan', 'icon' => 'utensils',
         'text' => 'Peralatan makan dan dapur dari beragam material berkualitas.'],
        ['title' => 'Perdagangan Eceran Peralatan Dan Perlengkapan Rumah Tangga Lainnya YTDL', 'category' => 'perdagangan', 'icon' => 'home',
         'text' => 'Kebutuhan rumah tangga dan kantor lainnya sesuai permintaan.'],
        ['title' => 'Perdagangan Eceran Alat Musik', 'category' => 'perdagangan', 'icon' => 'music',
         'text' => 'Alat musik untuk sekolah, sanggar, komunitas, maupun perorangan.'],
        ['title' => 'Jasa Boga Untuk Suatu Event Tertentu (Event Catering)', 'category' => 'event', 'icon' => 'chef-hat',
         'text' => 'Layanan katering untuk rapat, seminar, dan acara khusus.'],
        ['title' => 'Perdagangan Eceran Furnitur', 'category' => 'perdagangan', 'icon' => 'sofa',
         'text' => 'Meja, kursi, lemari, dan furnitur kantor maupun sekolah.'],
        ['title' => 'Perdagangan Eceran Bahan Dan Barang Konstruksi Lainnya', 'category' => 'perdagangan', 'icon' => 'hammer',
         'text' => 'Material dan perlengkapan konstruksi untuk proyek renovasi.'],
        ['title' => 'Perdagangan Eceran Piranti Lunak (Software)', 'category' => 'teknologi', 'icon' => 'app-window',
         'text' => 'Lisensi perangkat lunak resmi untuk kebutuhan kantor dan pendidikan.'],
        ['title' => 'Perdagangan Eceran Komputer Dan Perlengkapannya', 'category' => 'teknologi', 'icon' => 'monitor',
         'text' => 'Komputer, laptop, printer, dan aksesori pendukungnya.'],
        ['title' => 'Aktivitas Pemrograman Komputer Lainnya', 'category' => 'teknologi', 'icon' => 'code',
         'text' => 'Pengembangan sistem informasi dan aplikasi sesuai kebutuhan.'],
        ['title' => 'Aktivitas Fotografi', 'category' => 'event', 'icon' => 'camera',
         'text' => 'Dokumentasi foto kegiatan, produk, dan acara resmi.'],
        ['title' => 'Aktivitas Biro Perjalanan Lainnya', 'category' => 'jasa', 'icon' => 'plane',
         'text' => 'Pengaturan perjalanan dinas, studi banding, dan wisata rombongan.'],
        ['title' => 'Jasa Penyelenggara Event Khusus (Special Event)', 'category' => 'event', 'icon' => 'sparkles',
         'text' => 'Perencanaan dan penyelenggaraan acara dari awal hingga selesai.'],
        ['title' => 'Kegiatan Penunjang Pendidikan', 'category' => 'jasa', 'icon' => 'graduation-cap',
         'text' => 'Sarana, media pembelajaran, dan kegiatan pendukung pendidikan.'],
        ['title' => 'Perdagangan Eceran Khusus Barang Baru Lainnya YTDL', 'category' => 'perdagangan', 'icon' => 'package',
         'text' => 'Pengadaan berbagai barang baru lainnya sesuai spesifikasi Anda.'],
        ['title' => 'Perdagangan Eceran Sayuran', 'category' => 'perdagangan', 'icon' => 'leaf',
         'text' => 'Sayuran segar untuk kebutuhan dapur, katering, dan institusi.'],
    ],

    'nav' => [
        'beranda'   => 'Beranda',
        'tentang'   => 'Tentang',
        'layanan'   => 'Layanan',
        'visi-misi' => 'Visi & Misi',
        'cara-kerja'=> '',
        'legalitas' => 'Legalitas',
        'faq'       => 'FAQ',
        'kontak'    => 'Kontak',
    ],
];
