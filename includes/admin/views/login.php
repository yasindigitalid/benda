<?php
/**
 * Admin login page (standalone, no layout).
 * @var int $locked @var array $company
 */
$error   = flash_get('error');
$success = flash_get('success');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin – <?= e($company['brand']) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="<?= admin_asset('assets/img/favicon.png') ?>" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
<link rel="stylesheet" href="<?= admin_asset('assets/css/admin.css') ?>">
<link rel="preload" as="image" href="<?= admin_asset('assets/img/admin/bg.webp') ?>" fetchpriority="high">
</head>
<body class="login-page">
<div class="admin-bg" aria-hidden="true"><img src="<?= admin_asset('assets/img/admin/bg.webp') ?>" alt="" width="1600" height="1000" fetchpriority="high"></div>
  <main class="login-card">
    <div class="admin-brand admin-brand--dark">
      <img src="<?= admin_asset($company['logo']) ?>" alt="<?= e($company['name']) ?>" width="467" height="295">
    </div>
    <h1>Masuk Panel Admin</h1>
    <p class="muted">Kelola layanan, konten website, dan pesan pelanggan.</p>

    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>

    <form action="<?= e(admin_url('login')) ?>" method="post" class="stack">
      <?= csrf_field() ?>
      <div>
        <label for="username" class="form-label">Username</label>
        <input id="username" name="username" type="text" class="form-input" required autocomplete="username" autofocus value="<?= old('username') ?>">
      </div>
      <div>
        <label for="password" class="form-label">Password</label>
        <input id="password" name="password" type="password" class="form-input" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn btn-navy btn-block" <?= $locked > 0 ? 'disabled' : '' ?>>Masuk</button>
    </form>
    <a href="<?= e(site_url()) ?>" class="back-link">← Kembali ke website</a>
  </main>
  <p class="scene-caption" aria-hidden="true"><?= icon('map-pin') ?> Bromo Tengger Semeru, Jawa Timur</p>
<script src="<?= admin_asset('assets/js/admin.js') ?>" defer></script>
</body>
</html>
