<?php
/** @var array $company */
if (!ui_on('legal.show')) {
    return;
}
$qrFile = __DIR__ . '/../../' . $company['qr_image'];
?>
<section class="section section--flush" id="legalitas" aria-labelledby="legalitas-title">
  <div class="container-wide trio">
    <div class="trio__col trio__col--dark" data-reveal>
      <?php if (ui('legal.tag') !== ''): ?><p class="tag tag--light"><?= e(ui('legal.tag')) ?></p><?php endif; ?>
      <h2 class="section-title" id="legalitas-title"><?= ui_title('legal.title') ?></h2>
      <?php if (ui('legal.lead') !== ''): ?><p class="trio__lead"><?= e(ui('legal.lead')) ?></p><?php endif; ?>
      <dl class="legal-list">
        <?php foreach ($company['legal'] as $row): ?>
          <div class="legal-list__row">
            <dt><?= e($row['label']) ?></dt>
            <dd><?= e($row['value']) ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>

    <div class="trio__col trio__col--accent" data-reveal>
      <div class="qr-badge">
        <?php if (is_file($qrFile)): ?>
          <img class="qr-badge__img" src="<?= e($company['qr_image']) ?>" alt="QR code <?= e($company['name']) ?>" width="160" height="160" loading="lazy">
        <?php else: ?>
          <span class="qr-badge__shield" role="img" aria-label="Badan usaha terverifikasi"><?= icon('shield-check') ?></span>
        <?php endif; ?>
      </div>
      <?php if (ui('legal.partner_title') !== ''): ?><h3 class="trio__title"><span class="trio__plus" aria-hidden="true"><?= icon('plus') ?></span> <?= e(ui('legal.partner_title')) ?></h3><?php endif; ?>
      <ul class="trio__list">
        <?php foreach ($company['partners'] as $p): ?>
          <li><?= icon('check') ?> <span><strong><?= e($p['name']) ?></strong><?php if (!empty($p['text'])): ?> &ndash; <?= e($p['text']) ?><?php endif; ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <figure class="trio__col trio__col--photo" data-reveal>
      <img src="<?= asset(ui('legal.img')) ?>" alt="" width="700" height="900" loading="lazy" decoding="async">
    </figure>
  </div>

  <?php if (ui('legal.trust_title') !== ''): ?>
  <div class="container trust" data-reveal>
    <p class="trust__title"><span><?= e(ui('legal.trust_title')) ?></span></p>
    <ul class="trust__list">
      <?php foreach ($company['partners'] as $p): ?>
        <li class="trust__item"><?= icon('store') ?> <?= e($p['name']) ?></li>
      <?php endforeach; ?>
      <?php foreach (ui_list('legal.badges') as $b): ?>
        <li class="trust__item"><?= icon($b['icon'] ?? 'check') ?> <?= e(fill($b['text'] ?? '')) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>
</section>
