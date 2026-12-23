<?php
/**
 * One article in the website design.
 * @var array $article  row from `articles`, 'isi' ready to print (cleaned HTML)
 * @var array $others   other articles (same columns, without 'isi')
 * @var callable $articleUrl  fn (array $row): string
 * @var string $listUrl
 */
?>
<article class="post">
  <header class="post-hero">
    <div class="container post-hero__inner">
      <nav class="crumbs" aria-label="Breadcrumb">
        <a href="#beranda">Beranda</a><span aria-hidden="true">/</span><a href="<?= e($listUrl) ?>">Artikel</a>
      </nav>
      <h1 class="post-hero__title"><?= e($article['judul']) ?></h1>
      <p class="post-hero__meta">
        <span><?= icon('calendar') ?> <time datetime="<?= e(date('c', strtotime($article['published_at']))) ?>"><?= e(date_id($article['published_at'])) ?></time></span>
        <span><?= icon('clock') ?> <?= (int) $article['waktu_baca'] ?> menit baca</span>
      </p>
    </div>
  </header>

  <div class="container post__body">
    <?php if ($article['gambar']): ?><img class="post__cover" src="<?= e($article['gambar']) ?>" alt="" width="1600" height="900" fetchpriority="high"><?php endif; ?>
    <?php if ($article['ringkasan'] !== ''): ?><p class="post__lead"><?= e($article['ringkasan']) ?></p><?php endif; ?>
    <div class="prose"><?= $article['isi'] /* cleaned by HtmlSanitizer when saved */ ?></div>
    <aside class="post-cta">
      <div>
        <h2 class="post-cta__title">Ada kebutuhan barang atau jasa?</h2>
        <p>Ceritakan kebutuhan Anda. Tim <?= e($company['brand']) ?> siap membantu.</p>
      </div>
      <a class="btn-pill btn-pill--accent" <?= link_attrs('') ?>><span>Hubungi Kami</span><span class="btn-pill__icon"><?= icon('arrow-right') ?></span></a>
    </aside>
  </div>
</article>

<?php if ($others): ?>
<section class="section post-more" aria-labelledby="post-more-title">
  <div class="container">
    <h2 class="section-title" id="post-more-title">Artikel lainnya</h2>
    <?php $articles = $others; require __DIR__ . '/article-cards.php'; ?>
  </div>
</section>
<?php endif; ?>
