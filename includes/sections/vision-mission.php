<?php
/** Visi & Misi, statistics and the wide photo banner. @var array $company */
$showVm    = ui_on('vm.show');
$stats     = ui_on('stats.show') ? ui_list('stats.items') : [];
?>
<?php if ($showVm || $stats): ?>
<section class="section"<?= $showVm ? ' id="visi-misi" aria-labelledby="visi-misi-title"' : '' ?>>
  <div class="container">
    <?php if ($showVm): ?>
    <header class="section-head section-head--split" data-reveal>
      <div>
        <?php if (ui('vm.tag') !== ''): ?><p class="tag"><?= e(ui('vm.tag')) ?></p><?php endif; ?>
        <h2 class="section-title" id="visi-misi-title"><?= ui_title('vm.title') ?></h2>
      </div>
      <?php if (ui('vm.lead') !== ''): ?><p class="section-lead"><?= e(ui('vm.lead')) ?></p><?php endif; ?>
    </header>

    <div class="vm">
      <figure class="vm__media" data-reveal>
        <img src="<?= asset(ui('vm.img')) ?>" alt="" width="660" height="720" loading="lazy" decoding="async">
        <figcaption><?= icon('handshake') ?> <?= e($company['tagline']) ?></figcaption>
      </figure>

      <div class="vm__grid">
        <article class="vm-card vm-card--vision" data-reveal>
          <span class="vm-card__icon"><?= icon('eye') ?></span>
          <span class="vm-card__num" aria-hidden="true">Visi</span>
          <h3 class="vm-card__title"><?= e(ui('vm.vision_title')) ?></h3>
          <p class="vm-card__text"><?= e($company['vision']) ?></p>
        </article>
        <?php foreach ($company['missions'] as $i => $m): ?>
          <article class="vm-card" data-reveal>
            <span class="vm-card__icon"><?= icon('target') ?></span>
            <span class="vm-card__num" aria-hidden="true">/<?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <h3 class="sr-only">Misi <?= $i + 1 ?></h3>
            <p class="vm-card__text"><?= e($m) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($stats): ?>
    <ul class="stats<?= $showVm ? '' : ' stats--alone' ?>" id="statistik" aria-label="<?= e($company['brand']) ?> dalam angka">
      <?php foreach ($stats as $st): $num = fill((string) ($st['value'] ?? '')); ?>
        <li class="stat" data-reveal>
          <span class="stat__icon"><?= icon($st['icon'] ?? 'award') ?></span>
          <strong class="stat__num"<?= preg_match('/^\d{1,9}$/', $num) ? ' data-count="' . e($num) . '"' : '' ?>><?= e($num) ?></strong>
          <span class="stat__label"><?= e($st['label'] ?? '') ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if (ui_on('promo.show')): ?>
<section class="banner" id="ajakan" aria-labelledby="banner-title">
  <div class="banner__inner" data-reveal>
    <img class="banner__img" src="<?= asset(ui('promo.img')) ?>" alt="" width="1600" height="760" loading="lazy" decoding="async">
    <div class="banner__content">
      <a class="banner__play" <?= link_attrs(ui('promo.link')) ?> aria-label="<?= ui('promo.link') === '' ? 'Hubungi via WhatsApp' : 'Selengkapnya' ?>"><?= icon(ui('promo.link') === '' ? 'wa-logo' : 'arrow-right') ?></a>
      <h2 class="banner__title" id="banner-title"><?= e(ui('promo.title')) ?></h2>
      <?php if (ui('promo.text') !== ''): ?><p class="banner__text"><?= e(ui('promo.text')) ?></p><?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>
