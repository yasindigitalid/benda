<?php /** @var array $articles @var callable $articleUrl */ ?>
<ul class="post-grid">
  <?php foreach ($articles as $row): ?>
    <li class="post-card">
      <div class="post-card__media">
        <?php if ($row['gambar']): ?><img src="<?= e($row['gambar']) ?>" alt="" width="800" height="450" loading="lazy" decoding="async"><?php else: ?><?= icon('newspaper') ?><?php endif; ?>
      </div>
      <div class="post-card__body">
        <p class="post-card__meta"><?= e(date_id($row['published_at'])) ?> · <?= (int) $row['waktu_baca'] ?> menit baca</p>
        <h3 class="post-card__title"><a href="<?= e($articleUrl($row)) ?>"><?= e($row['judul']) ?></a></h3>
        <p class="post-card__text"><?= e($row['ringkasan']) ?></p>
        <span class="post-card__more" aria-hidden="true">Baca selengkapnya <?= icon('arrow-right') ?></span>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
