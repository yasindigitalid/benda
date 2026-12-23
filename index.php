<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if (has_custom_code()) {
    send_security_headers(true); // Analytics, Pixel, chat… pasted in Pengaturan > Insert Header & Footer
}

$page = [
    'title'       => $company['seo']['title'],
    'description' => $company['seo']['description'],
    'keywords'    => $company['seo']['keywords'],
    'canonical'   => SITE_URL . '/',
];

$form = [
    'errors'  => flash_get('form_errors', []),
    'old'     => flash_get('form_old', []),
    'success' => flash_get('form_success'),
];

require __DIR__ . '/includes/header.php';
?>
<main id="main">
  <?php
  require __DIR__ . '/includes/sections/hero.php';
  require __DIR__ . '/includes/sections/about.php';
  require __DIR__ . '/includes/sections/services.php';
  require __DIR__ . '/includes/sections/vision-mission.php';
  require __DIR__ . '/includes/sections/steps.php';
  require __DIR__ . '/includes/sections/legal.php';
  require __DIR__ . '/includes/sections/faq.php';
  require __DIR__ . '/includes/sections/contact.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
