<?php
/** @var array $company */
if (!ui_on('services.show')) {
    return;
}
$wa       = $company['contact']['whatsapp_intl'];
$limit    = max(0, (int) ui('services.limit'));
$hasMore  = ui_on('services.more_show') && ui('services.more_text') !== '';
// Without the "show all" button, services beyond the limit are left out completely.
$services = $limit && !$hasMore ? array_slice($company['services'], 0, $limit) : $company['services'];
$counts   = array_count_values(array_column($services, 'category'));
$columns  = in_array(ui('services.columns'), ['2', '3', '4'], true) ? ui('services.columns') : '4';
// Card photo: the service's own image, then its category's, then the built-in one for that category.
$photo = static function (array $s): string {
    if (!empty($s['image'])) {
        return $s['image'];
    }
    $file = 'assets/img/site/svc-' . $s['category'] . '.webp';
    return is_file(__DIR__ . '/../../' . $file) ? $file : 'assets/img/site/svc-perdagangan.webp';
};
?>
<section class="section section--flush" id="layanan" aria-labelledby="layanan-title">
  <div class="panel panel--dark">
    <div class="container">
      <header class="section-head section-head--center section-head--light" data-reveal>
        <?php if (ui('services.tag') !== ''): ?><p class="tag tag--accent"><?= e(ui('services.tag')) ?></p><?php endif; ?>
        <h2 class="section-title" id="layanan-title"><?= ui_title('services.title') ?></h2>
        <?php if (ui('services.lead') !== ''): ?><p class="section-lead"><?= e(ui('services.lead')) ?></p><?php endif; ?>
      </header>

      <?php if (ui_on('services.search_show') || ui_on('services.filter_show')): ?>
      <div class="services-toolbar" data-reveal>
        <?php if (ui_on('services.search_show')): ?>
        <div class="search">
          <label class="sr-only" for="service-search">Cari layanan</label>
          <?= icon('search', 'icon search__icon') ?>
          <input class="search__input" id="service-search" type="search" placeholder="Cari layanan, mis. komputer, catering…" autocomplete="off">
        </div>
        <?php endif; ?>
        <?php if (ui_on('services.filter_show')): ?>
        <div class="filters-row" data-slider=".filters">
          <button class="slide-btn" type="button" data-slide="-1" aria-label="Kategori sebelumnya" hidden><?= icon('arrow-left') ?></button>
        <div class="filters" role="group" aria-label="Filter kategori layanan">
          <button class="chip is-active" type="button" data-filter="all" aria-pressed="true">Semua <span class="chip__count"><?= count($services) ?></span></button>
          <?php foreach ($company['service_categories'] as $key => $label): if (empty($counts[$key])) { continue; } ?>
            <button class="chip" type="button" data-filter="<?= e($key) ?>" aria-pressed="false"><?= e($label) ?> <span class="chip__count"><?= (int) $counts[$key] ?></span></button>
          <?php endforeach; ?>
        </div>
          <button class="slide-btn" type="button" data-slide="1" aria-label="Kategori berikutnya" hidden><?= icon('arrow-right') ?></button>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <p class="sr-only" id="services-status" aria-live="polite"></p>

      <div class="services-slide" data-slider="#services-grid">
      <div class="services-slide__stage">
      <ul class="services-grid services-grid--<?= e($columns) ?>" id="services-grid" data-limit="<?= $hasMore ? $limit : 0 ?>">
        <?php foreach ($services as $i => $s): ?>
          <li class="service-card<?= $limit && $i >= $limit ? ' is-hidden' : '' ?>" data-category="<?= e($s['category']) ?>" data-reveal>
            <article class="service-card__inner">
              <img class="service-card__img" src="<?= asset($photo($s)) ?>" alt="" width="640" height="460" loading="lazy" decoding="async">
              <span class="service-card__icon"><?= icon($s['icon']) ?></span>
              <div class="service-card__body">
                <p class="service-card__cat"><?= e($company['service_categories'][$s['category']] ?? '') ?></p>
                <h3 class="service-card__title"><?= e($s['title']) ?></h3>
                <?php if (ui_on('services.text_show') && $s['text'] !== ''): ?><p class="service-card__text"><?= e($s['text']) ?></p><?php endif; ?>
                <?php if (ui('services.btn_text') !== ''): ?>
                <a class="service-card__link" href="<?= e(wa_link($wa, str_replace('{layanan}', $s['title'], ui('services.wa_text')))) ?>" target="_blank" rel="noopener">
                  <span><?= e(ui('services.btn_text')) ?></span><span class="service-card__arrow"><?= icon('arrow-right') ?></span>
                </a>
                <?php endif; ?>
              </div>
            </article>
          </li>
        <?php endforeach; ?>
      </ul>
        <button class="slide-btn" type="button" data-slide="-1" aria-label="Layanan sebelumnya" hidden><?= icon('arrow-left') ?></button>
        <button class="slide-btn" type="button" data-slide="1" aria-label="Layanan berikutnya" hidden><?= icon('arrow-right') ?></button>
      </div>
      <p class="services-slide__hint" aria-hidden="true">Geser <span data-slide-count></span></p>
      </div>

      <p class="services-empty" id="services-empty" hidden>Layanan tidak ditemukan. Coba kata kunci lain atau <a <?= link_attrs('') ?>>hubungi kami</a> untuk kebutuhan khusus.</p>

      <?php if ($hasMore && $limit && count($services) > $limit): ?>
        <button class="btn-pill btn-pill--accent services-more" id="services-more" type="button"><?= e(ui('services.more_text')) ?></button>
      <?php endif; ?>

      <?php if (ui('services.note_text') !== ''): ?>
      <div class="note-pill note-pill--dark" data-reveal>
        <span class="note-pill__icon"><?= icon('sparkles') ?></span>
        <span><?= e(ui('services.note_text')) ?></span>
        <?php if (ui('services.note_link_text') !== ''): ?><a <?= link_attrs(ui('services.note_link')) ?>><?= e(ui('services.note_link_text')) ?> <?= icon('arrow-right') ?></a><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
