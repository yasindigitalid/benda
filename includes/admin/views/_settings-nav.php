<?php
/**
 * Menu inside Pengaturan: a list beside the form (desktop), a tap-to-open picker (mobile & tablet).
 * @var array $settingsNav @var string $settingsActive
 */
[$activeLabel, $activeIcon] = array_merge(...array_values($settingsNav))[$settingsActive];
?>
<details class="settings-picker">
  <summary class="settings-picker__current">
    <span class="settings-picker__icon"><?= icon($activeIcon) ?></span>
    <span class="grow">
      <span class="block small muted">Bagian pengaturan</span>
      <strong class="block"><?= e($activeLabel) ?></strong>
    </span>
    <span class="settings-picker__hint">Ganti <?= icon('chevron-down') ?></span>
  </summary>
  <nav aria-label="Bagian pengaturan">
    <?php foreach ($settingsNav as $heading => $items): ?>
      <p class="settings-picker__heading"><?= e($heading) ?></p>
      <div class="settings-picker__grid">
        <?php foreach ($items as $path => [$label, $ic]): ?>
          <a href="<?= e(admin_url($path)) ?>" class="settings-tile <?= $path === $settingsActive ? 'is-active' : '' ?>" <?= $path === $settingsActive ? 'aria-current="page"' : '' ?>><?= icon($ic) ?><span><?= e($label) ?></span></a>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </nav>
</details>

<nav class="settings-side" aria-label="Bagian pengaturan">
  <?php foreach ($settingsNav as $heading => $items): ?>
    <p class="settings-side__heading"><?= e($heading) ?></p>
    <?php foreach ($items as $path => [$label, $ic]): ?>
      <a href="<?= e(admin_url($path)) ?>" class="<?= $path === $settingsActive ? 'is-active' : '' ?>" <?= $path === $settingsActive ? 'aria-current="page"' : '' ?>><?= icon($ic) ?> <span><?= e($label) ?></span></a>
    <?php endforeach; ?>
  <?php endforeach; ?>
</nav>
