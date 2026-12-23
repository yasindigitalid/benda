<?php
/** @var array $company */
$steps = array_values($company['steps'] ?? []);
if (!$steps || !ui_on('steps.show')) {
    return;
}
?>
<section class="section" id="cara-kerja" aria-labelledby="cara-kerja-title">
  <div class="container">
    <header class="section-head section-head--center" data-reveal>
      <?php if (ui('steps.tag') !== ''): ?><p class="tag"><?= e(ui('steps.tag')) ?></p><?php endif; ?>
      <h2 class="section-title" id="cara-kerja-title"><?= ui_title('steps.title') ?></h2>
    </header>

    <ol class="steps">
      <?php foreach ($steps as $i => $s): ?>
        <li class="step" data-reveal>
          <span class="step__num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <img class="step__img" src="<?= asset(ui('steps.img' . (($i % 3) + 1))) ?>" alt="" width="320" height="320" loading="lazy" decoding="async">
          <div class="step__body">
            <h3 class="step__title"><?= e($s['title'] ?? '') ?></h3>
            <p class="step__text"><?= e($s['text'] ?? '') ?></p>
          </div>
          <?php if (!empty($s['tag'])): ?><p class="step__tag"><?= icon('check') ?> <?= e($s['tag']) ?></p><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>

    <?php if (ui('steps.note_text') !== ''): ?>
      <p class="note-pill note-pill--button" data-reveal>
        <span><?= e(ui('steps.note_text')) ?></span>
        <?php if (ui('steps.note_link_text') !== ''): ?><a <?= link_attrs(ui('steps.note_link')) ?>><span class="note-pill__icon"><?= icon('whatsapp') ?></span><?= e(ui('steps.note_link_text')) ?></a><?php endif; ?>
      </p>
    <?php endif; ?>
  </div>
</section>
