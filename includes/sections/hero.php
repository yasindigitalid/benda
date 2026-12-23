<?php
/** @var array $company */
$heroImg = $company['hero_image'];
$heroDefault = $heroImg === HERO_DEFAULT;
?>
<section class="hero" id="beranda" aria-labelledby="hero-title">
  <div class="hero__bg" aria-hidden="true">
    <picture>
      <?php if ($heroDefault): ?><source media="(max-width: 767px)" srcset="<?= asset('assets/img/hero-handshake-sm.webp') ?>" width="900" height="1100"><?php endif; ?>
      <img class="hero__img<?= $heroDefault ? ' hero__img--flip' : '' ?>" src="<?= $heroDefault ? asset($heroImg) : e($heroImg) ?>" alt="" width="1920" height="1080" fetchpriority="high" decoding="async">
    </picture>
  </div>
  <span class="hero__curve" aria-hidden="true"></span>

  <div class="container hero__inner">
    <div class="hero__content">
      <?php if (ui('hero.badge') !== ''): ?><p class="hero__kicker"><?= icon('badge-check') ?> <?= e(ui('hero.badge')) ?></p><?php endif; ?>
      <h1 class="hero__title" id="hero-title">
        <?php if (ui('hero.eyebrow') !== ''): ?><span class="hero__eyebrow"><?= e(ui('hero.eyebrow')) ?></span><?php endif; ?>
        <span class="hero__name"><?= e(ui('hero.title')) ?></span>
      </h1>
    </div>

    <div class="hero__side">
      <div class="hero__intro">
      <span class="hero__spark" aria-hidden="true"><?= icon('sparkles') ?></span>
      <p class="hero__lead"><?= e($company['field']) ?> <strong><?= e($company['tagline']) ?>.</strong></p>
      </div>
      <div class="hero__actions">
        <?php if (ui('hero.btn1_text') !== ''): ?>
          <a class="btn-pill btn-pill--accent" <?= link_attrs(ui('hero.btn1_link')) ?>><span><?= e(ui('hero.btn1_text')) ?></span><span class="btn-pill__icon"><?= icon('arrow-right') ?></span></a>
        <?php endif; ?>
        <?php if (ui('hero.btn2_text') !== ''): ?>
          <a class="btn-pill btn-pill--glass" <?= link_attrs(ui('hero.btn2_link')) ?>><span><?= e(ui('hero.btn2_text')) ?></span></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php if (ui_on('strip.show') && $company['highlights']): ?>
<section class="feature-strip" id="keunggulan" aria-label="Keunggulan <?= e($company['brand']) ?>">
  <div class="container feature-strip__grid">
    <?php foreach ($company['highlights'] as $h): ?>
      <article class="feature" data-reveal>
        <span class="feature__icon"><?= icon($h['icon']) ?></span>
        <div>
          <h2 class="feature__title"><?= e($h['title']) ?></h2>
          <p class="feature__text"><?= e($h['text']) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
