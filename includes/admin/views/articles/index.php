<?php
/** @var array $articles @var string $q @var string $status @var int $total @var int $page @var int $pages */
$pageUrl = static fn (int $n): string => admin_url('artikel?' . http_build_query(array_filter(['q' => $q, 'status' => $status, 'page' => $n])));
?>
<div class="toolbar">
  <form method="get" action="<?= e(admin_url('artikel')) ?>" class="filter-form" data-autosubmit>
    <label class="sr-only" for="fq">Cari artikel</label>
    <input id="fq" name="q" type="search" class="form-input" placeholder="Cari artikel…" value="<?= e($q) ?>">
    <label class="sr-only" for="fs">Status</label>
    <select id="fs" name="status" class="form-input">
      <option value="">Semua status</option>
      <?php foreach (ARTICLE_STATUS as $k => $l): ?><option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-outline" type="submit"><?= icon('search') ?> Cari</button>
  </form>
  <a href="<?= e(admin_url('artikel/tampilan')) ?>" target="_blank" class="btn btn-outline ml-auto"><?= icon('eye') ?> Lihat Halaman Artikel</a>
  <a href="<?= e(admin_url('artikel/tulis')) ?>" class="btn btn-primary"><?= icon('plus') ?> Tulis Artikel</a>
</div>

<div class="card card--flush">
  <div class="table-wrap">
    <table class="admin-table">
      <thead><tr><th>Artikel</th><th>Status</th><th>Tanggal Terbit</th><th class="text-right">Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($articles as $a): ?>
          <tr>
            <td>
              <div class="cell-with-icon">
                <?php if ($a['gambar']): ?><img class="mini-thumb" src="<?= e(site_url($a['gambar'])) ?>" alt="" width="56" height="40" loading="lazy"><?php else: ?><span class="mini-icon"><?= icon('newspaper') ?></span><?php endif; ?>
                <span>
                  <a href="<?= e(admin_url('artikel/' . $a['id'] . '/edit')) ?>" class="strong-link"><?= e($a['judul']) ?></a>
                  <span class="block small muted">/artikel/<?= e($a['slug']) ?></span>
                </span>
              </div>
            </td>
            <td><?= article_status_pill($a) ?></td>
            <td class="nowrap"><?= e(fmt_date($a['published_at'])) ?></td>
            <td>
              <div class="row-actions">
                <a href="<?= e(admin_url('artikel/' . $a['id'])) ?>" target="_blank" class="btn btn-outline btn-sm"><?= icon('eye') ?><span class="btn-label">Lihat</span></a>
                <a href="<?= e(admin_url('artikel/' . $a['id'] . '/edit')) ?>" class="btn btn-outline btn-sm"><?= icon('pencil') ?><span class="btn-label">Edit</span></a>
                <form action="<?= e(admin_url('artikel/' . $a['id'] . '/hapus')) ?>" method="post" data-confirm="Hapus artikel &quot;<?= e($a['judul']) ?>&quot;? Artikel tidak bisa dikembalikan.">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-danger btn-sm"><?= icon('trash') ?><span class="btn-label">Hapus</span></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$articles): ?><tr><td colspan="4" class="empty"><?= $q !== '' || $status !== '' ? 'Tidak ada artikel yang cocok.' : 'Belum ada artikel. Tekan “Tulis Artikel” untuk mulai.' ?></td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php if ($pages > 1): ?>
  <nav class="pagination" aria-label="Halaman">
    <?php for ($n = 1; $n <= $pages; $n++): ?><a class="page-btn <?= $n === $page ? 'is-active' : '' ?>" href="<?= e($pageUrl($n)) ?>"><?= $n ?></a><?php endfor; ?>
  </nav>
<?php endif; ?>
<p class="small muted mt-4"><?= $total ?> artikel. Artikel hanya tersimpan di panel admin dan tidak tampil di website.</p>
