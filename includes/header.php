<?php
/**
 * @var array $company  from config/data.php
 * @var array $page     title, description, keywords, canonical; optional: base (for pages not at the site root),
 *                      robots, og_image, hero (false = no hero photo to preload)
 */
declare(strict_types=1);

$c        = $company['contact'];
$addr     = $c['address'];
$ogImage  = SITE_URL . '/' . ltrim($company['seo']['og_image'], '/');

// JSON-LD structured data (LocalBusiness + WebSite).
$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'        => ['Organization', 'LocalBusiness'],
            '@id'          => SITE_URL . '/#organization',
            'name'         => $company['legal_name'],
            'alternateName'=> $company['brand'],
            'slogan'       => $company['tagline'],
            'description'  => $page['description'],
            'url'          => SITE_URL . '/',
            'logo'         => SITE_URL . '/' . ltrim($company['logo'], '/'),
            'image'        => $ogImage,
            'telephone'    => $c['phone_e164'],
            'foundingDate' => $company['founded'],
            'taxID'        => preg_replace('/\D+/', '', array_column($company['legal'], 'value', 'label')['NPWP'] ?? ''),
            'address'      => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $addr['street'],
                'addressLocality' => $addr['village'] . ', ' . $addr['district'] . ', ' . $addr['city'],
                'addressRegion'   => $addr['province'],
                'postalCode'      => $addr['postal_code'],
                'addressCountry'  => $addr['country'],
            ],
            'areaServed'   => ['@type' => 'Country', 'name' => 'Indonesia'],
            'contactPoint' => [
                '@type'             => 'ContactPoint',
                'telephone'         => $c['phone_e164'],
                'contactType'       => 'customer service',
                'availableLanguage' => ['Indonesian'],
            ],
            'hasOfferCatalog' => [
                '@type'           => 'OfferCatalog',
                'name'            => 'Layanan Barang dan Jasa ' . $company['brand'],
                'itemListElement' => array_map(
                    static fn (array $s): array => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['title']]],
                    $company['services']
                ),
            ],
        ],
        [
            '@type'     => 'WebSite',
            '@id'       => SITE_URL . '/#website',
            'url'       => SITE_URL . '/',
            'name'      => $company['brand'] . ' – ' . $company['name'],
            'inLanguage'=> 'id-ID',
            'publisher' => ['@id' => SITE_URL . '/#organization'],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <?php if (isset($page['base'])): ?><base href="<?= e($page['base']) ?>"><?php endif; ?>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page['title']) ?></title>
  <meta name="description" content="<?= e($page['description']) ?>">
  <meta name="keywords" content="<?= e($page['keywords']) ?>">
  <meta name="author" content="<?= e($company['name']) ?>">
  <meta name="robots" content="<?= e($page['robots'] ?? 'index, follow, max-image-preview:large') ?>">
  <link rel="canonical" href="<?= e($page['canonical']) ?>">
  <meta name="theme-color" content="#004274">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">
  <meta property="og:site_name" content="<?= e($company['brand'] . ' – ' . $company['name']) ?>">
  <meta property="og:title" content="<?= e($page['title']) ?>">
  <meta property="og:description" content="<?= e($page['description']) ?>">
  <meta property="og:url" content="<?= e($page['canonical']) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="<?= e($company['name'] . ' – ' . $company['tagline']) ?>">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($page['title']) ?>">
  <meta name="twitter:description" content="<?= e($page['description']) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">

  <link rel="icon" href="<?= asset('assets/img/favicon.png') ?>" type="image/png">
  <link rel="apple-touch-icon" href="<?= asset('assets/img/apple-touch-icon.png') ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
  <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
  <?php if (!($page['hero'] ?? true)): /* no hero on this page */ ?>
  <?php elseif ($company['hero_image'] === HERO_DEFAULT): ?>
  <link rel="preload" as="image" href="<?= asset('assets/img/hero-handshake-sm.webp') ?>" media="(max-width: 767px)" fetchpriority="high">
  <link rel="preload" as="image" href="<?= asset('assets/img/hero-handshake.webp') ?>" media="(min-width: 768px)" fetchpriority="high">
  <?php else: ?>
  <link rel="preload" as="image" href="<?= e($company['hero_image']) ?>" fetchpriority="high">
  <?php endif; ?>

  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <?= custom_code('head') ?>
</head>
<body>
<?= custom_code('body') ?>
<a class="skip-link" href="<?= e($page['path'] ?? '') ?>#main">Lewati ke konten utama</a>

<?php if (ui_on('header.topbar_show')): ?>
<div class="topbar">
  <div class="container topbar__inner">
    <p class="topbar__item topbar__item--wide"><?= icon('map-pin') ?> <?= e($addr['city'] . ', ' . $addr['province']) ?></p>
    <p class="topbar__item"><?= icon('globe') ?> <a href="<?= e($c['website_url']) ?>"><?= e($c['website_display']) ?></a></p>
    <?php if (ui('header.topbar_right') !== ''): ?><p class="topbar__item topbar__item--end"><?= icon('badge-check') ?> <?= e(ui('header.topbar_right')) ?></p><?php endif; ?>
  </div>
</div>
<?php endif; ?>

<header class="site-header" id="site-header">
  <div class="container site-header__inner">
    <a class="brand" href="#beranda" aria-label="<?= e($company['brand'] . ' – ' . $company['name']) ?>, kembali ke beranda">
      <img class="brand__logo" src="<?= asset($company['logo']) ?>" alt="" width="467" height="295">
    </a>

    <div class="nav-backdrop"></div>
    <nav class="nav" id="primary-nav" aria-label="Navigasi utama">
      <span class="nav__grip" aria-hidden="true"></span>
      <ul class="nav__list">
        <?php foreach (nav_items() as $id => $label): ?>
          <li><a class="nav__link" href="#<?= e($id) ?>"><?= icon(nav_icon($id), 'icon nav__icon') ?><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="call call--header" <?= link_attrs('') ?>>
        <span class="call__icon"><?= icon('whatsapp') ?></span>
        <span><span class="call__label"><?= e(ui('header.call_label')) ?></span><strong class="call__value"><?= e($c['whatsapp_display']) ?></strong></span>
      </a>
      <?php if (ui('header.cta_text') !== ''): ?><a class="btn-pill btn-pill--accent nav__cta" <?= link_attrs(ui('header.cta_link')) ?>><span><?= e(ui('header.cta_text')) ?></span></a><?php endif; ?>
    </nav>

    <button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="Buka menu">
      <span class="nav-toggle__bars" aria-hidden="true"><i></i><i></i><i></i></span>
    </button>
  </div>
</header>
