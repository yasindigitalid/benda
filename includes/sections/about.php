<?php
/** @var array $company */
$c = $company['contact'];
if (!ui_on('about.show')) {
    return;
}
?>
<section class="section" id="tentang" aria-labelledby="tentang-title">
  <div class="container about">
    <div class="about__media" data-reveal>
      <img class="about__img about__img--main" src="<?= asset(ui('about.img_main')) ?>" alt="" width="700" height="880" loading="lazy" decoding="async">
      <img class="about__img about__img--sub" src="<?= asset(ui('about.img_sub')) ?>" alt="" width="560" height="640" loading="lazy" decoding="async">
      <div class="about__badge" aria-hidden="true">
        <span class="about__badge-ring"><?= e($company['tagline']) ?> &bull; <?= e($company['tagline']) ?> &bull;</span>
        <img src="<?= asset(logo_for('mark')) ?>" alt="" width="48" height="48" loading="lazy">
      </div>
    </div>

    <div class="about__content" data-reveal>
      <?php if (ui('about.tag') !== ''): ?><p class="tag"><?= e(ui('about.tag')) ?></p><?php endif; ?>
      <h2 class="section-title" id="tentang-title"><?= ui_title('about.title') ?></h2>
      <p class="about__text"><?= rich_text($company['about']) ?></p>

      <div class="about__specialty">
        <div>
          <?php if (ui('about.list_title') !== ''): ?><h3 class="about__subtitle"><?= e(ui('about.list_title')) ?></h3><?php endif; ?>
          <ul class="checklist">
            <?php foreach (ui_list('about.checklist') as $item): ?><li><?= icon('check') ?> <?= e(fill((string) $item)) ?></li><?php endforeach; ?>
          </ul>
        </div>
        <img class="about__thumb" src="<?= asset(ui('about.img_thumb')) ?>" alt="" width="360" height="220" loading="lazy" decoding="async">
      </div>

      <div class="about__actions">
        <?php if (ui('about.btn_text') !== ''): ?><a class="btn-pill btn-pill--accent" <?= link_attrs(ui('about.btn_link')) ?>><span><?= e(ui('about.btn_text')) ?></span><span class="btn-pill__icon"><?= icon('arrow-right') ?></span></a><?php endif; ?>
        <a class="call" href="<?= e(wa_link($c['whatsapp_intl'])) ?>" target="_blank" rel="noopener">
          <span class="call__icon"><?= icon('whatsapp') ?></span>
          <span><strong class="call__value"><?= e($c['whatsapp_display']) ?></strong><span class="call__label">Hubungi via WhatsApp</span></span>
        </a>
      </div>
    </div>
  </div>
</section>
