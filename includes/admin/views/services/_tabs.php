<?php /** Tabs above the Layanan pages. @var string $active */ ?>
<nav class="admin-tabs mb-6" aria-label="Menu layanan">
  <?php foreach (['daftar' => ['layanan', 'Daftar Layanan', 'package'], 'kategori' => ['kategori', 'Kategori', 'layers'], 'tampilan' => ['layanan/tampilan', 'Teks & Tampilan', 'settings']] as $key => [$path, $label, $ic]): ?>
    <a href="<?= e(admin_url($path)) ?>" class="admin-tab <?= $active === $key ? 'is-active' : '' ?>" <?= $active === $key ? 'aria-current="page"' : '' ?>><?= icon($ic, 'icon tab-icon') ?><?= e($label) ?></a>
  <?php endforeach; ?>
</nav>
