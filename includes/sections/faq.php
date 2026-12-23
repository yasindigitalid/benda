<?php
/** @var array $company */
$faqs = array_values($company['faqs'] ?? []);
if (!$faqs || !ui_on('faq.show')) {
    return;
}
?>
<section class="section section--flush" id="faq" aria-labelledby="faq-title">
  <div class="container-wide">
    <div class="panel panel--soft">
      <div class="container">
        <header class="section-head section-head--center" data-reveal>
          <?php if (ui('faq.tag') !== ''): ?><p class="tag"><?= e(ui('faq.tag')) ?></p><?php endif; ?>
          <h2 class="section-title" id="faq-title"><?= ui_title('faq.title') ?></h2>
        </header>

        <div class="faq">
          <div class="faq__list" data-reveal>
            <?php foreach ($faqs as $i => $f): ?>
              <details class="faq-item" name="faq"<?= $i === 0 ? ' open' : '' ?>>
                <summary class="faq-item__q"><span><?= e($f['q'] ?? '') ?></span><span class="faq-item__icon" aria-hidden="true"><?= icon('plus') ?></span></summary>
                <p class="faq-item__a"><?= e($f['a'] ?? '') ?></p>
              </details>
            <?php endforeach; ?>
          </div>

          <div class="faq__media" data-reveal>
            <img src="<?= asset(ui('faq.img')) ?>" alt="" width="900" height="760" loading="lazy" decoding="async">
            <span class="faq__bubble" aria-hidden="true">?</span>
            <?php if (ui('faq.card_title') !== ''): ?>
              <div class="faq__card">
                <p class="faq__card-title"><?= e(ui('faq.card_title')) ?></p>
                <?php if (ui('faq.btn_text') !== ''): ?><a class="btn-pill btn-pill--accent" <?= link_attrs(ui('faq.btn_link')) ?>><span><?= e(ui('faq.btn_text')) ?></span><span class="btn-pill__icon"><?= icon('arrow-right') ?></span></a><?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
