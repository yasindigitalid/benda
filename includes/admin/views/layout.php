<?php
/**
 * Admin layout — sidebar (desktop) / top bar with toggle (mobile), flash messages.
 * @var string $content @var array $admin @var string $pageTitle @var array $company
 */
$page = static fn (string $key): array => [SETTINGS_TABS[$key]['label'], SETTINGS_TABS[$key]['icon']];
$nav = [
    ''           => ['Dashboard', 'dashboard'],
    'banner'     => $page('banner'),
    'artikel'    => ['Artikel', 'newspaper'],
    'tentang'    => $page('tentang'),
    'layanan'    => ['Layanan', 'package'], // with Kategori as a tab
    'visi-misi'  => $page('visi-misi'),
    'legalitas'  => $page('legalitas'),
    'pesan'      => ['Pesan Masuk', 'mail'],
    'pengaturan' => ['Pengaturan', 'settings'],
    'akun'       => ['Akun Saya', 'user'],
];
// Menu inside Pengaturan. Group heading => admin path => [label, icon].
$settingsNav = [
    'Website' => [
        'pengaturan?tab=umum'   => $page('umum'),
        'pengaturan?tab=seo'    => $page('seo'),
        'pengaturan?tab=script' => $page('script'),
    ],
    'Bagian Lainnya' => [
        'header'        => $page('header'),
        'keunggulan'    => $page('keunggulan'),
        'statistik'     => $page('statistik'),
        'banner-ajakan' => $page('banner-ajakan'),
        'cara-kerja'    => $page('cara-kerja'),
        'faq'           => $page('faq'),
        'kontak'        => $page('kontak'),
        'footer'        => $page('footer'),
    ],
];
$current = trim(substr((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), strlen(admin_base())), '/');
$matches = static fn (string $p): bool => $p === '' ? $current === '' : ($current === $p || str_starts_with($current, $p . '/'));
// Open item of the Pengaturan menu; null on pages outside Pengaturan.
$settingsActive = $current === 'pengaturan' ? 'pengaturan?tab=' . ($tab ?? 'umum') : null;
foreach (array_keys($settingsNav['Bagian Lainnya']) as $p) {
    if ($matches($p)) {
        $settingsActive = $p;
    }
}
$isActive = static fn (string $p): bool => $matches($p) || ($p === 'pengaturan' && $settingsActive !== null) || ($p === 'layanan' && $matches('kategori'));
$unread  = (int) Db::scalar("SELECT COUNT(*) FROM inquiries WHERE status = 'baru'");
$success = flash_get('success');

// One nature background for the whole admin (Unsplash, free licence)
$bgImg = admin_asset('assets/img/admin/bg.webp');
// Menu position, used to pick the direction of the page-change animation
$navIndex = 0;
foreach (array_keys($nav) as $i => $p) { if ($isActive($p)) { $navIndex = $i * 100; } }
if ($settingsActive !== null) { $navIndex += (int) array_search($settingsActive, array_keys(array_merge(...array_values($settingsNav))), true); }
$hour = (int) date('G');
$greeting = match (true) { $hour < 11 => 'Selamat pagi', $hour < 15 => 'Selamat siang', $hour < 18 => 'Selamat sore', default => 'Selamat malam' };
$error   = flash_get('error');
?>
<!DOCTYPE html>
<html lang="id" data-nav-index="<?= $navIndex ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> – Admin <?= e($company['brand']) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="<?= admin_asset('assets/img/favicon.png') ?>" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
<link rel="stylesheet" href="<?= admin_asset('assets/css/admin.css') ?>">
<link rel="preload" as="image" href="<?= $bgImg ?>" fetchpriority="high">
<script src="<?= admin_asset('assets/js/admin-transitions.js') ?>"></script>
</head>
<body class="admin">
<div class="page-progress" aria-hidden="true"></div>
<div class="admin-bg" aria-hidden="true"><img src="<?= $bgImg ?>" alt="" width="1600" height="1000" fetchpriority="high"></div>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="admin-sidebar__top">
      <a href="<?= e(admin_url()) ?>" class="admin-brand">
        <img class="<?= logo_class() ?>" src="<?= admin_asset(logo_for('light')) ?>" alt="<?= e($company['brand']) ?>" width="467" height="295">
        <small>Panel Admin</small>
      </a>
      <button type="button" class="icon-btn admin-menu-toggle" data-admin-toggle aria-controls="admin-menu" aria-expanded="false" aria-label="Buka menu">
        <?= icon('menu', 'icon menu-open') ?><?= icon('x', 'icon menu-close') ?>
      </button>
    </div>
    <nav id="admin-menu" class="admin-nav" aria-label="Menu admin">
      <?php foreach ($nav as $path => [$label, $ic]): ?>
        <a href="<?= e(admin_url($path)) ?>" class="<?= $isActive($path) ? 'is-active' : '' ?>" <?= $isActive($path) ? 'aria-current="page"' : '' ?>>
          <?php if ($isActive($path)): ?><span class="nav-pill" aria-hidden="true"></span><?php endif; ?>
          <?= icon($ic) ?> <span class="grow"><?= e($label) ?></span>
          <?php if ($path === 'pesan' && $unread): ?><span class="badge badge-accent" title="Pesan baru"><?= $unread ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
      <hr>
      <a href="<?= e(site_url()) ?>" target="_blank" rel="noopener"><?= icon('external') ?> <span class="grow">Lihat Website</span></a>
      <form action="<?= e(admin_url('logout')) ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="admin-nav__logout"><?= icon('logout') ?> Keluar</button>
      </form>
    </nav>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <div class="admin-topbar__title">
        <p class="admin-topbar__greet"><?= e($greeting) ?>, <strong><?= e($admin['nama'] ?? 'Admin') ?></strong></p>
        <h1><?= e($pageTitle) ?></h1>
      </div>
      <p class="admin-topbar__clock"><time data-clock datetime="<?= e(date('c')) ?>"><?= e(fmt_date(date('Y-m-d H:i:s'))) ?></time></p>
    </header>
    <main class="admin-content">
      <?php if ($success): ?><div class="alert alert-success" role="status"><?= icon('check') ?><span><?= e($success) ?></span></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-error" role="alert"><span><?= e($error) ?></span></div><?php endif; ?>
      <?php if ($settingsActive !== null): ?>
        <div class="settings-layout">
          <?php require __DIR__ . '/_settings-nav.php'; ?>
          <div class="settings-layout__main"><?= $content ?></div>
        </div>
      <?php else: ?>
        <?= $content ?>
      <?php endif; ?>
    </main>
  </div>
</div>
<p class="scene-caption" aria-hidden="true"><?= icon('map-pin') ?> Bromo Tengger Semeru, Jawa Timur</p>
<script src="<?= admin_asset('assets/js/admin.js') ?>" defer></script>
</body>
</html>
