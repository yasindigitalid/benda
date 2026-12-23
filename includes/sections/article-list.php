<?php /** Article list in the website design. @var array $articles @var callable $articleUrl */ ?>
<header class="post-hero">
  <div class="container post-hero__inner">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="#beranda">Beranda</a><span aria-hidden="true">/</span><span>Artikel</span></nav>
    <h1 class="post-hero__title">Artikel</h1>
    <p class="post-hero__lead">Panduan dan informasi seputar pengadaan barang dan jasa.</p>
  </div>
</header>
<section class="section">
  <div class="container">
    <?php if ($articles): require __DIR__ . '/article-cards.php'; else: ?><p>Belum ada artikel yang terbit.</p><?php endif; ?>
  </div>
</section>
