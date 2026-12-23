<?php
/**
 * Admin front controller. admin/.htaccess sends every /admin/* request here.
 */
declare(strict_types=1);

require __DIR__ . '/../includes/admin/bootstrap.php';
require __DIR__ . '/../includes/admin/controllers.php';
require __DIR__ . '/../includes/admin/articles.php';

if (!Db::available()) {
    http_response_code(503);
    exit('Panel admin membutuhkan database. Import database/schema.sql lalu isi DB_* di config/config.php.');
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path   = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path   = trim(substr(rawurldecode($path), strlen(admin_base())), '/');
if ($path === 'index.php') {
    $path = '';
}

$routes = [
    ['GET',  '',                         'dashboard_index'],
    ['GET',  'login',                    'auth_form'],
    ['POST', 'login',                    'auth_login'],
    ['POST', 'logout',                   'auth_logout'],

    ['GET',  'layanan',                  'services_index'],
    ['GET',  'layanan/tambah',           'services_form'],
    ['POST', 'layanan/tambah',           'services_save'],
    ['GET',  'layanan/(\d+)/edit',       'services_form'],
    ['POST', 'layanan/(\d+)/edit',       'services_save'],
    ['POST', 'layanan/(\d+)/hapus',      'services_delete'],
    ['POST', 'layanan/(\d+)/status',     'services_toggle'],

    ['GET',  'kategori',                 'categories_index'],
    ['GET',  'kategori/tambah',          'categories_form'],
    ['POST', 'kategori/tambah',          'categories_save'],
    ['GET',  'kategori/(\d+)/edit',      'categories_form'],
    ['POST', 'kategori/(\d+)/edit',      'categories_save'],
    ['POST', 'kategori/(\d+)/hapus',     'categories_delete'],

    ['GET',  'artikel',                  'articles_index'],
    ['POST', 'artikel/gambar',           'articles_upload'],
    ['GET',  'artikel/tulis',            'articles_form'],
    ['POST', 'artikel/tulis',            'articles_save'],
    ['GET',  'artikel/tampilan',         'articles_list_preview'],
    ['GET',  'artikel/(\d+)',            'articles_show'],
    ['GET',  'artikel/(\d+)/edit',       'articles_form'],
    ['POST', 'artikel/(\d+)/edit',       'articles_save'],
    ['POST', 'artikel/(\d+)/hapus',      'articles_delete'],

    ['GET',  'pesan',                    'messages_index'],
    ['GET',  'pesan/export',             'messages_export'],
    ['GET',  'pesan/(\d+)',              'messages_show'],
    ['POST', 'pesan/(\d+)/status',       'messages_status'],
    ['POST', 'pesan/(\d+)/hapus',        'messages_delete'],

    ['GET',  'pengaturan',               'settings_index'],
    ['POST', 'pengaturan',               'settings_save'],

    ['GET',  'akun',                     'account_index'],
    ['POST', 'akun/profil',              'account_profile'],
    ['POST', 'akun/password',            'account_password'],
];

// Website sections with their own menu item (settings-schema.php): /admin/banner, /admin/faq, …
foreach (SETTINGS_TABS as $key => $t) {
    if (!empty($t['menu'])) {
        $routes[] = ['GET', preg_quote(tab_path($key), '#'), static fn () => section_page($key)];
    }
}

foreach ($routes as [$verb, $pattern, $handler]) {
    if ($verb === $method && preg_match('#^' . $pattern . '$#', $path, $m)) {
        $public = in_array($handler, ['auth_form', 'auth_login'], true);
        if (!$public) {
            require_login();
        }
        if ($method === 'POST') {
            require_csrf();
        }
        $handler(...array_map('intval', array_slice($m, 1)));
        exit;
    }
}

http_response_code(404);
require_login();
render('not-found', [], 'Halaman tidak ditemukan');
